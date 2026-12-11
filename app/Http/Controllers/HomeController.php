<?php

// app/Http/Controllers/HomeController.php
namespace App\Http\Controllers;

use App\Models\Homestay;
use App\Models\Tag;

class HomeController extends Controller
{
   public function index()
{
    $featured = Homestay::with(['images', 'tags', 'reviews'])
        ->where('status', 'active')
        ->where('is_featured', true)
        ->orderBy('rating_average', 'desc')
        ->limit(6)
        ->get();

    $cities = Homestay::select('city')
        ->where('status', 'active')
        ->whereNotNull('city')
        ->where('city', '!=', '')
        ->distinct()
        ->pluck('city')
        ->map(function($city) {
            return ucwords(strtolower(trim($city)));
        })
        ->unique()
        ->filter()
        ->sort()
        ->values();

    return view('home', compact('featured', 'cities'));
}
}