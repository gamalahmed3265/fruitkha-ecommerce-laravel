<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $userCount = \App\Models\User::count();
        $productCount = \App\Models\Product::count();
        $categoryCount = \App\Models\Category::count();
        $newsCount = \App\Models\News::count();

        return view('admin.dashboard', compact('userCount', 'productCount', 'categoryCount', 'newsCount'));
    }

    public function categories()
    {
        return view('admin.categories.index');
    }

    public function products()
    {
        return view('admin.products.index');
    }

    public function news()
    {
        return view('admin.news.index');
    }

    public function users()
    {
        return view('admin.users.index');
    }
}
