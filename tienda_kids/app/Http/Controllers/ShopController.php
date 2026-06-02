<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $featured = Product::where('is_active', true)->where('is_featured', true)->with(['primaryImage', 'variants'])->limit(12)->get();
        $newProducts = Product::where('is_active', true)->where('is_new', true)->with(['primaryImage', 'variants'])->limit(8)->get();

        return view('shop.home', compact('categories', 'featured', 'newProducts'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = Product::where('category_id', $category->id)
            ->where('is_active', true)
            ->with(['primaryImage', 'variants'])
            ->orderBy('sort_order')
            ->paginate(16);

        return view('shop.category', compact('category', 'products'));
    }

    public function product($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with(['category', 'images', 'modelPhotos', 'customizations', 'variants'])
            ->firstOrFail();

        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->with(['primaryImage', 'variants'])
            ->limit(4)
            ->get();

        return view('shop.product', compact('product', 'related'));
    }
}
