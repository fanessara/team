<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index() {
        return view('frontEnd.home');
    }

    public function shop() {
        return view('frontEnd.shop');
    }

    public function productSingle() { // Nanti ini perlu ID produk, tapi statis dulu oke
        return view('frontEnd.product-single');
    }

    public function cart() {
        return view('frontEnd.cart');
    }

    public function checkout() {
        return view('frontEnd.checkout');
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
