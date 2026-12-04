<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Culters Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div id="vue-app" data-page="{{ $page }}" @auth data-user-name="{{ auth()->user()->name }}" data-user-role="{{ auth()->user()->role }}" @endauth @isset($productId) data-product-id="{{ $productId }}" @endisset></div>
</body>
</html>
