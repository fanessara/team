<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index() {

        $sliders = Product::where('is_active', true)
                      ->where('is_featured', true) 
                      ->latest()
                      ->take(3)
                      ->get();

        $bestSellers = Product::where('is_active', true)
                          ->where('is_best_seller', true)
                          ->take(4)
                          ->get();

        $products = Product::where('is_active', true)
                            ->latest()
                            ->take(8)
                            ->get();

        return view('frontend.home', compact('products', 'bestSellers', 'sliders'));
    }

    public function shop(Request $request) {
        $query = Product::where('is_active', true);

        if ($request->has('category')) {
            $slug = $request->get('category');
            $category = Category::where('slug', $slug)->first();
            
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        $products = $query->latest()->paginate(12);

        $categories = Category::all();

        return view('frontEnd.shop', compact('products', 'categories'));
    }

    public function productSingle($slug) {
        $product = Product::where('slug', $slug)->firstOrFail();

        $related_products = Product::where('category_id', $product->category_id)
                                    ->where('id', '!=', $product->id)
                                    ->take(4)
                                    ->get();

        return view('frontend.product-single', compact('product', 'related_products'));
    }

    public function cart() {
        return view('frontEnd.cart');
    }
    public function wishlist() {
        return view('frontEnd.wishlist');
    }

    public function about() {
        return view('frontEnd.about');
    }

    public function contact() {
        return view('frontEnd.contact');
    }

    public function blog() {
        return view('frontEnd.blog');
    }
}
