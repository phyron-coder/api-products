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
    // by name product
    // public function show($name)
    // {
    //     $product = Product::where('name', $name)->first();

    //     return response()->json([
    //         'status' => 200,
    //         'product' => $product
    //     ]);
    // }
    public function show($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json([
                'status' => 404,
                'message' => 'Product not found with ID :' . $id
            ]);
        }
        return response()->json([
            'status' => 200,
            'product' => $product
        ]);
    }

    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        // dd($id);
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'code_product' => 'required|string|max:50',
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
        if (!$product) {
            return response()->json([
                'status' => 404,
                'message' => 'Product not found with ID :' . $id
            ]);
        }

        $product->name = $request->name;
        $product->code_product = $request->code_product;
        $product->description = $request->description;
        $product->category = $request->category;
        $product->price = $request->price;
        if ($request->hasFile('image')) {
            $oldImage = $product->image;
            if ($oldImage) {
                unlink(public_path('productImage/' . $oldImage));
            }
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('productImage/'), $imageName);
            $product->image = $imageName;
        } else {
            $product->image = $product->image;
        }
        $product->save();
        return response()->json([
            'status' => 200,
            'message' => 'Product updated successfully'
        ]);
    }
    public function destroy($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json([
                'status' => 404,
                'message' => 'Product not found with ID :' . $id
            ]);
        }
        $product->delete();
        return response()->json([
            'status' => 200,
            'message' => 'Product deleted successfully'
        ]);
    }
}
