<?php

namespace App\Http\Controllers;

use App\Models\Homestay;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomestayController extends Controller
{
    public function index(Request $request)
    {
        $query = Homestay::with(['images', 'tags', 'rooms'])
            ->where('status', 'active');

        if ($request->filled('city')) {
            $cityInput = urldecode(trim($request->city));
            
            $query->whereRaw('LOWER(TRIM(city)) = LOWER(?)', [$cityInput]);
        }

        if ($request->filled('tags')) {
            $query->whereHas('tags', function($q) use ($request) {
                $q->whereIn('tags.id', $request->tags);
            });
        }

        if ($request->filled('guests') && $request->guests > 0) {
            $guests = (int) $request->guests;
            
            $query->whereHas('rooms', function($q) use ($guests) {
                $q->where('status', 'available')
                  ->where('max_guests', '>=', $guests);
            });
        }

        switch ($request->sort) {
            case 'rating':
                $query->orderBy('rating_average', 'desc');
                break;
            case 'reviews':
                $query->orderBy('total_reviews', 'desc');
                break;
            case 'featured':
                $query->orderBy('is_featured', 'desc')
                      ->orderBy('rating_average', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $homestays = $query->paginate(12);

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

        // Get all tags
        $tags = Tag::all();

        return view('homestays.index', compact('homestays', 'cities', 'tags'));
    }

    public function show($id)
    {
        $homestay = Homestay::with([
            'images' => function($query) {
                $query->orderBy('is_primary', 'desc');
            },
            'tags',
            'rooms.roomType',
            'rooms' => function($query) {
                $query->where('status', 'available');
            }
        ])->findOrFail($id);

        $rooms = $homestay->rooms;

        $reviews = $homestay->reviews()
            ->with('user')
            ->latest()
            ->paginate(10);

        return view('homestays.show', compact('homestay', 'rooms', 'reviews'));
    }

    public function reviews($id)
    {
        $homestay = Homestay::findOrFail($id);
        
        $reviews = $homestay->reviews()
            ->with('user')
            ->latest()
            ->paginate(20);

        return view('homestays.reviews', compact('homestay', 'reviews'));
    }
}