<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->get(); 
        return view('admin.products.index', compact('products')); 
    }

    public function create()
    { 
        return view('admin.products.create'); 
    }

    public function edit($id)
    { 
        $project = Product::find($id);
        
        $project->imagsrc = $project->image ? asset('storage/' . $project->image) : null;
        $data['product'] = $project;
        $data['success'] = 'Fetched data successfully.';
        return response()->json($data, 200); 
    }

    public function update(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
            'category'=> 'nullable|string|max:150',
        ]);

        $product = Product::updateOrCreate(
            ['id' => $request->productId],
            [
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'stock' => $request->stock,
                'category' => $request->category,
            ]
        );

        if ($request->hasFile('image')) {
            $product->image = $request->file('image')->store('products','public');
            
            $product->update();
        }

        $product = Product::get();

        $data['success'] = $request->productId != null ? 'Product updated Successfully.' : 'Product Created Successfully.';
        $data['products'] = $product;

        return response()->json($data, 200);
    }

    public function destroy($id){
        $product = Product::find($id);
        $product->delete();

        $products = Product::get();

        $data['success'] = 'Product Deleted Successfully.';
        $data['products'] = $products;

        return response()->json($data, 200);
    }
}
