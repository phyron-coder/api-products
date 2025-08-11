<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return response()->json([
            'status' => 200,
            'products' => $products
        ]);
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'code_product' => 'required|string|max:50|unique:products,code_product',
            'description' => 'nullable|string',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()
            ]);
        }
        if ($validator->passes()) {
            $dataProduct = new Product();
            $dataProduct->name = $request->name;
            $dataProduct->code_product = $request->code_product;
            $dataProduct->description = $request->description;
            $dataProduct->category = $request->category;
            $dataProduct->price = $request->price;

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('productImage'), $imageName);
                $dataProduct->image = $imageName;
            }
            $dataProduct->save();
        }

        return response()->json([
            'status' => 200,
            'message' => 'Product created successfully'
        ]);
    }
    public function show(Product $product)
    {
        $product = Product::where('name', $product->name)->first();

        return response()->json([
            'status' => 200,
            'product' => $product
        ]);
    }
}
