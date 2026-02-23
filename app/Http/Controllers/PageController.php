<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\News;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index() {
        $products = Product::where('is_featured', true)->take(3)->get();
        $news = News::latest()->take(3)->get();
        return view('pages.index', compact('products', 'news'));
    }

    public function index2() {
        return view('pages.index_2');
    }

    public function about() {
        return view('pages.about');
    }

    public function shop() {
        $products = Product::latest()->paginate(6);
        $categories = Category::all();
        return view('pages.shop', compact('products', 'categories'));
    }

    public function singleProduct($slug) {
        $product = Product::where('slug', $slug)->firstOrFail();
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(3)
            ->get();
        return view('pages.single-product', compact('product', 'relatedProducts'));
    }

    public function cart() {
        return view('pages.cart');
    }

    public function checkout() {
        return view('pages.checkout');
    }

    public function news() {
        $news = News::latest()->paginate(6);
        return view('pages.news', compact('news'));
    }

    public function singleNews($slug) {
        $newsItem = News::where('slug', $slug)->firstOrFail();
        $latestNews = News::latest()->where('id', '!=', $newsItem->id)->take(3)->get();
        return view('pages.single-news', compact('newsItem', 'latestNews'));
    }

    public function contact() {
        return view('pages.contact');
    }

    public function error404() {
        return view('errors.404');
    }
}