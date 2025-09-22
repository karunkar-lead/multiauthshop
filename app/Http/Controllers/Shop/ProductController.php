<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
     public function index(Request $request)
    {
        // $q = $r->get('q');
        // $products = Product::query()
        //     ->when($q, fn($qry)=> $qry->where(fn($q2)=>$q2->where('name','like',"%$q%")
        //         ->orWhere('description','like',"%$q%")
        //         ->orWhere('category','like',"%$q%")))
        //     ->paginate(20)
        //     ->withQueryString();
        // return view('shop.products.index', compact('products','q'));

        $query = Product::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%")
                  ->orWhere('category','like',"%{$request->search}%");
        }

        // Paginate (10 per page)
        $products = $query->latest()->paginate(12);

        return view('shop.products.index', compact('products'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);

        return view('shop.products.viewdetails', compact('product'));
    }
}
