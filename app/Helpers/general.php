<?php

if (!function_exists('format_price')) {
    function format_price($price)
    {
        return number_format($price, 2);
    }
}
 
if (!function_exists('apply_discount')) {
    function apply_discount($price, $discount)
    {
        if (!$discount) {
            return round(max(0, $price), 2);
        }

        $discountAmount = $discount->type === 'percentage'
            ? $price * ($discount->value / 100)
            : $discount->value;

        return round(max(0, $price - $discountAmount), 2);
    }
}
