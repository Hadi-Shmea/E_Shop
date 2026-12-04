<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Http\Requests\StoreBrandRequest;
use App\Http\Requests\UpdateBrandRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\ProductController;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Brand::orderBy('name', 'asc')->get();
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
            $validator = Validator::make($request->all(),[
                'name' => 'required|ْstring|max:55',
            ]);
            if($validator->fails()){
                return $this->requiredField($validator->errors(), 422);
            }
            $slug = new ProductController();
            $brand_slug= $slug->generateUniqueSlug($request->name, Brand::class);
            $brand = Brand::create([
                'name' => $request->name,
                'slug' => $brand_slug,
            ]);
            return $this->successResponse('Brand created successfully')->with('id',$brand->id);
        } catch (\Exception $e) {
            return $this->apiResponse(null, false, $e->getMessage(), 422);
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(request $brand)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(request $brand)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(request $request, Brand $brand)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(request $brand)
    {
        //
    }
}
