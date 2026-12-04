<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Validator;
use App\Http\Traits\GeneralTrait;
use App\Models\Color;
use App\Models\ProductVariant;
use App\Models\Size;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ProductImage;
use App\Models\Brand;
use App\Models\Category;

class ProductController extends Controller
{
    use GeneralTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with([
            'category.discounts',
            'brand.discounts',
            'images',
        ])->paginate();
        return $this->apiResponse($products->map(function ($product) {
            return [
                'id' => $product->id,
                'sku' => $product->sku,
                'name' => $product->name,
                'discription' => $product->description,
                'brand' => $product->brand->name,
                'category' => $product->category->name,
                'discounts' => [],
                'price' => $product->price,
                'final_price' => $product->getBestDiscount(),
                'images' => $product->images->map(function ($image) {
                    return [
                        'id' => $image->id,
                        'image_path' => $image->image_path,
                        'is_primary' => $image->is_primary,
                    ];
                }),
            ];
        }));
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
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:0',
                'sku' => 'nullable|string|unique:products,sku',
                'category' => 'nullable|string|max:100|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s_-]+$/',
                'description' => 'nullable|string|max:500',
                'brand' => 'nullable|string|max:100|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s_,-]+$/',
                'size' => 'nullable|string|max:50',
                'color' => 'nullable|string|max:50',
                'images' => 'required|array|max:4',
                'images.*' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
            ]);

            if ($validator->fails()) {
                return $validator->errors();
            }
            $brand = Brand::firstOrCreate(['name' => $request->brand], [
                'slug' => $this->generateUniqueSlug($request->brand, Brand::class)
            ]);

            $category = Category::firstOrCreate(['name' => $request->category], [
                'slug' => $this->generateUniqueSlug($request->category, Category::class)
            ]);

            $slug = $this->generateUniqueSlug($request->name, Product::class);

            $product = Product::create([
                'name' => $request->name,
                'slug' => $slug,
                'description' => $request->description,
                'size' => $request->size,
                'color' => $request->color,
                'category_id' => $category->id,
                'brand_id' => $brand->id,
                'price' => $request->price,
                'stock' => $request->stock,
                'sku' => $request->sku,
            ]);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $filename = time() . '_' . $image->getClientOriginalName();
                    $path = $image->storeAs('products_images', $filename, 'public');

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $path,
                        'is_primary' => $index === 0, // mark first image as main
                    ]);
                }
            }

            if ($request->color && $request->size) {
                $color = Color::firstOrCreate(['name' => $request->color]);
                $size = Size::firstOrCreate(['name' => $request->size]);


                ProductVariant::create([
                    'product_id' => $product->id,
                    'size_id' => $size->id,
                    'color_id' => $color->id,
                    'stock' => $request->stock,
                    'price' => $request->price,
                    // 'brand_id' => $brand->id,
                    'category_id' => $category->id,
                ]);
            }

            return $this->successResponse('Product created successfully');
        } catch (\Exception $e) {
            return $this->apiResponse(null, false, $e->getMessage(), 422);
        }
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return $this->apiResponse(null, false, 'Product not found', 404);
        }

        $discount = $product->getBestDiscount();

        $pricing = $product->calculatePrice();

        return [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $pricing['base_price'],
            'discount_id' => $pricing['discount_id'],
            'discount_amount' => $pricing['discount_amount'],
            'final_price' => $pricing['final_price'],
        ];
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
    }

    public function generateUniqueSlug($name, $model)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $count = 1;

        while ($model::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }
}
