<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'category_id',
        'brand_id'
    ];
    protected $casts = [
        'name' => 'string',
        'slug' => 'string',
        'description' => 'string',
        'price' => 'float',
        'stock' => 'integer',
        'category_id' => 'string',
        'brand_id' => 'string',
        'user_id' => 'string',
    ];
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function ProductVariant()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
    public function cart_items()
    {
        return $this->hasMany(CartItem::class);
    }
    public function order_items()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function getBestDiscount()
    {
        $discounts = collect();

        // USER DISCOUNT
        if ($this->user) {
            $d = $this->user->discounts()->first();  // ✅ get ONE item
            if ($d) $discounts->push($d);
        }

        // CATEGORY DISCOUNT
        if ($this->category) {
            $d = $this->category->discounts()->first();  // ✅ get ONE item
            if ($d) $discounts->push($d);
        }

        // BRAND DISCOUNT
        if ($this->brand) {
            $d = $this->brand->discounts()->first();  // ✅ get ONE item
            if ($d) $discounts->push($d);
        }

        // GLOBAL DISCOUNT
        $d = Discount::whereNull('brand_id')
            ->whereNull('category_id')
            ->where('is_active', true)
            ->first();  // ✅ get ONE item
        if ($d) $discounts->push($d);

        // If no discounts
        if ($discounts->isEmpty()) {
            return $this->price;
        }

        $price = $this->price;

        // PICK BEST DISCOUNT BY ACTUAL SAVINGS
        $best = $discounts->sortByDesc(function ($discount) use ($price) {
            if ($discount->type === 'percentage') {
                return $price * ($discount->value / 100);
            }

            if ($discount->type === 'fixed') {
                return $discount->value;
            }

            return 0;
        })->first();

        // RETURN FINAL PRICE
        if ($best->type === 'percentage') {
            return $price - ($price * ($best->value / 100));
        }

        if ($best->type === 'fixed') {
            return max(0, $price - $best->value);
        }

        return $price;
    }

    public function discounts()
    {
        return $this->belongsToMany(
            Discount::class,
            'discount_product'
        );
    }

    public function getApplicableDiscounts()
    {
        $now = now();

        $validDiscount = function ($query) use ($now) {
            return $query
                ->where('is_active', true)
                ->where(function ($query) use ($now) {
                    $query->whereNull('starts_at')
                        ->orWhere('starts_at', '<=', $now);
                })
                ->where(function ($query) use ($now) {
                    $query->whereNull('ends_at')
                        ->orWhere('ends_at', '>=', $now);
                });
        };

        $discounts = collect();

        $discounts = $discounts->merge(
            $validDiscount($this->discounts())->get()
        );

        if ($this->category_id) {
            $discounts = $discounts->merge(
                $validDiscount(
                    Discount::where('category_id', $this->category_id)
                )->get()
            );
        }

        if ($this->brand_id) {
            $discounts = $discounts->merge(
                $validDiscount(
                    Discount::where('brand_id', $this->brand_id)
                )->get()
            );
        }

        $discounts = $discounts->merge(
            $validDiscount(
                Discount::whereNull('brand_id')
                    ->whereNull('category_id')
            )->get()
        );

        return $discounts->unique('id');
    }

    public function calculatePrice(?ProductVariant $variant = null): array
    {
        $basePrice = $variant?->price ?? $this->price;

        $priority = [
            'product' => 1,
            'category' => 2,
            'brand' => 3,
            'global' => 4,
        ];

        $discounts = $this->getApplicableDiscounts();

        $bestDiscount = $discounts
            ->map(function (Discount $discount) use ($basePrice, $priority) {
                $discountSource = 'global';

                if ($discount->pivot?->product_id) {
                    $discountSource = 'product';
                } elseif ($discount->category_id === $this->category_id) {
                    $discountSource = 'category';
                } elseif ($discount->brand_id === $this->brand_id) {
                    $discountSource = 'brand';
                }

                $discountAmount = $discount->type === 'percentage'
                    ? $basePrice * ($discount->value / 100)
                    : $discount->value;

                $discountAmount = min($basePrice, max(0, $discountAmount));

                return [
                    'discount' => $discount,
                    'discount_amount' => $discountAmount,
                    'priority' => $priority[$discountSource],
                ];
            })
            ->sort(function (array $first, array $second) {
                return $second['discount_amount'] <=> $first['discount_amount']
                    ?: $first['priority'] <=> $second['priority'];
            })
            ->first();

        $discountAmount = $bestDiscount['discount_amount'] ?? 0;
        $finalPrice = max(0, $basePrice - $discountAmount);

        return [
            'base_price' => round($basePrice, 2),
            'discount_id' => $bestDiscount['discount']->id ?? null,
            'discount_type' => $bestDiscount['discount']->type ?? null,
            'discount_value' => $bestDiscount['discount']->value ?? 0,
            'discount_amount' => round($discountAmount, 2),
            'final_price' => round($finalPrice, 2),
        ];
    }
}
