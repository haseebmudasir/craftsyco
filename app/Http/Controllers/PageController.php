<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class PageController extends Controller
{
    public function home()
    {
        // Get latest 5 products from gifts category
        $giftsProducts = Product::where('category', 'gifts')
            ->latest()
            ->take(5)
            ->get();
        
        // Get latest 5 products from customized category
        $customizedProducts = Product::where('category', 'customized')
            ->latest()
            ->take(5)
            ->get();
        
        // Combine both collections
        $products = $giftsProducts->merge($customizedProducts);
        
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        
        return view('pages.home', compact('products', 'categories'));
    }

    public function products()
    {
        $products = Product::where('category', 'general')->get();
        return view('pages.products', compact('products'));
    }

    public function gifts()
    {
        $products = Product::where('category', 'gifts')
            ->latest()
            ->get();
        return view('pages.gifts', compact('products'));
    }

    public function customized()
    {
        $products = Product::where('category', 'customized')
            ->latest()
            ->get();
        return view('pages.customized', compact('products'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $products = Product::whereHas('category', function($query) use ($category) {
            $query->where('id', $category->id);
        })->orWhere('category', $category->name)->latest()->get();
        
        return view('pages.category', compact('category', 'products'));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function productDetail($id)
    {
        $product = Product::with('reviews')->findOrFail($id);
        return view('pages.product-detail', compact('product'));
    }
}
