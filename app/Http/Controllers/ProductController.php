<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttachSupplierRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Http\Resources\SupplierResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //
//
    public function index(){
        $products = Product::with('suppliers')->get();
        return ProductResource::collection($products);
    }

    public function store(StoreProductRequest $request){
        $validatedData = $request->validated();
        $product = Product::create($validatedData);
        return (new ProductResource($product))->response()->setStatusCode(201);
    }

    public function update(UpdateProductRequest $request, Product $product){
        $validatedData = $request->validated();
        $product->update($validatedData);
        return new ProductResource($product);
    }

    public function getSupplier(Product $product){
        $suppliers = $product->suppliers()->get();
        return SupplierResource::collection($suppliers);
    }

    public function AttachSupplier(AttachSupplierRequest $request, $id){
        $validatedData = $request->validated();
        $supplierId = $validatedData['supplier_id'];
        $product = Product::findorFail($id);
        $product->suppliers()->syncWithoutDetaching($supplierId);
        return response()->json(['message' => 'Supplier attached successfully'], 200);
    }
}
