<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // Get the 8 newest products and their main images
        $products = DB::table('products')
            ->select('products.*')
            ->selectSub(function ($query) {
                $query->from('product_images')
                    ->select('image_path')
                    ->whereColumn('product_images.product_id', 'products.id')
                    ->where('is_main', true)
                    ->limit(1);
            }, 'main_image')
            ->orderByDesc('products.created_at')
            ->orderByDesc('products.id')
            ->limit(8)
            ->get();

        // Get the 10 most recently added categories
        $categories = DB::table('categories')
            ->select('id', 'name', 'image_path')
            ->orderBy('name', 'asc')
            ->limit(10)
            ->get();

        // Get active banners in their assigned display order
        $banners = DB::table('banners')
            ->where('status', 'active')
            ->orderBy('display_order')
            ->orderBy('id')
            ->get();

        return view('home', compact(
            'products',
            'categories',
            'banners'
        ));
    }
}