<?php

namespace App\Http\Controllers;

use App\Http\Traits\GeneralTrait;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\ProductVariant;

class CartItemController extends Controller
{
    use GeneralTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cart = Cart::with('cart_items.product.images')
            ->where('user_id', auth()->id())
            ->where('status', 'active')
            ->first();

        return $this->apiResponse($cart ?: ['cart_items' => []]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(request $request)
    {
        try {
            // ✅ Validation
            $validator = Validator::make($request->all(), [
                'product_id' => [
                    Rule::requiredIf(fn() => !$request->has('product_variant_id')),
                    'integer',
                    'exists:products,id'
                ],
                'product_variant_id' => [
                    Rule::requiredIf(fn() => !$request->has('product_id')),
                    'integer',
                    'exists:product_variants,id'
                ],
                'quantity' => 'required|integer|min:1',
            ]);


            if ($validator->fails()) {
                return $validator->errors();
            }

            // ✅ Create cart
            $cart = Cart::firstOrCreate([
                'user_id' => auth()->id(),
                'status'  => 'active',
            ]);
            // $productStock = null;
            if ($request->product_id) {
                $productStock = Product::where('id', $request->product_id)->first();
                $productStock = $productStock->stock;
            }

            if ($request->product_variant_id) {
                $variantModel = ProductVariant::with('product')->find($request->product_variant_id);

                if ($request->product_id && $variantModel->product_id != $request->product_id) {
                    return $this->apiResponse(null, false, 'Variant does not belong to the product', 400);
                }

                $variantStock = $variantModel->stock;
                $productStock = $variantModel->product->stock; // parent product stock
            }

            // ✅ Check stock for product (if product has no variants)
            if ($productStock !== null && $productStock < $request->quantity) {
                return $this->apiResponse(null, false, 'Product stock is not enough', 400);
            }

            // ✅ Check variant stock (if variant selected)
            if ($variantStock !== null && $variantStock < $request->quantity) {
                return $this->apiResponse(null, false, 'Product variant stock is not enough', 400);
            }

            DB::transaction(function () use ($cart, $request, $productStock, $variantStock, $variantModel) {

                $cartItem = CartItem::where('cart_id', $cart->id)
                    ->where('product_id', $request->product_id)
                    ->where('product_variant_id', $request->product_variant_id)
                    ->first();



                $cartItem ? cartItem::where('id', $cartItem->id)->update(['quantity' => DB::raw('quantity +' . $request->quantity)]) : CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $request->product_id,
                    'product_variant_id' => $request->product_variant_id,
                    'quantity' => $request->quantity,
                ]);;
                if ($request->product_variant_id && !$request->product_id || $request->product_variant_id && $request->product_id) {
                    $variantModel->decrement('stock', $request->quantity);
                    Product::where('id', $variantModel->product->id)->update(['stock' => DB::raw('stock -' . $request->quantity)]);
                } else {
                    Product::where('id', $request->product_id)->decrement('stock', $request->quantity);
                }
            });

            return $this->successResponse('Item added successfully');
        } catch (\Exception $e) {
            return $this->apiResponse(null, false, $e->getMessage(), 500);
        }
    }

    public function update(Request $request, CartItem $cartItem)
    {
        abort_unless($cartItem->cart->user_id === auth()->id(), 403);

        $validated = $request->validate(['quantity' => 'required|integer|min:1']);
        $cartItem->update(['quantity' => $validated['quantity']]);

        return $this->successResponse('Cart updated successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(CartItem $cartItem)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CartItem $cartItem)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CartItem $cartItem)
    {
        abort_unless($cartItem->cart->user_id === auth()->id(), 403);
        $cartItem->delete();

        return $this->successResponse('Item removed successfully');
    }
}
