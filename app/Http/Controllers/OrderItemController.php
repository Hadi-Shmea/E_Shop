<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Http\Requests\StoreOrderItemRequest;
use App\Http\Requests\UpdateOrderItemRequest;
use App\Http\Traits\GeneralTrait;
use App\Models\Cart;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderItemController extends Controller
{
    use GeneralTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orderItems = OrderItem::all();

        return $this->apiResponse($orderItems);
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
    public function store(Request $request)
    {
        $validated = $request->validate([
            'shipping_address' => 'required|string|max:500',
            'payment_method' => 'required|string|max:50',
        ]);

        $cart = Cart::with([
            'cart_items.product',
            'cart_items.product_variant',
        ])
            ->where('user_id', auth()->id())
            ->where('status', 'active')
            ->firstOrFail();

        abort_if($cart->cart_items->isEmpty(), 422, 'Your cart is empty.');

        $order = DB::transaction(function () use ($cart, $validated) {
            $total = $cart->cart_items->sum(function (CartItem $item) {
                $pricing = $item->product->calculatePrice($item->product_variant);

                return $pricing['final_price'] * $item->quantity;
            });

            $order = Order::create([
                'user_id' => auth()->id(),
                'total' => $total,
                'shipping_address' => $validated['shipping_address'],
                'payment_method' => $validated['payment_method'],
            ]);

            foreach ($cart->cart_items as $item) {
                $product = $item->product;
                $variant = $item->product_variant;

                $pricing = $product->calculatePrice($variant);

                $lineDiscount = $pricing['discount_amount'] * $item->quantity;
                $subtotal = $pricing['final_price'] * $item->quantity;

                $order->order_items()->create([
                    'product_id' => $item->product_id,
                    'product_variant_id' => $item->product_variant_id,
                    'quantity' => $item->quantity,
                    'price' => $pricing['base_price'],
                    'discount' => $lineDiscount,
                    'subtotal' => $subtotal,
                ]);
            }

            $cart->update(['status' => 'converted']);

            return $order->load('order_items.product');
        });

        return $this->apiResponse($order, true, 'Order created successfully', 201);

    }

    /**
     * Display the specified resource.
     */ 
    public function show()
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(OrderItem $orderItem)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrderItemRequest $request, OrderItem $orderItem)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OrderItem $orderItem)
    {
        //
    }
}
