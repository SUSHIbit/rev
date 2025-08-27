<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Search for cafes
     */
    public function searchCafes(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json(['cafes' => []]);
        }

        $cafes = Cafe::where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('city', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->orderBy('overall_rating', 'desc')
            ->orderBy('name')
            ->limit(10)
            ->get()
            ->map(function ($cafe) {
                return [
                    'id' => $cafe->id,
                    'name' => $cafe->name,
                    'slug' => $cafe->slug,
                    'full_address' => $cafe->full_address,
                    'overall_rating' => $cafe->overall_rating,
                    'total_reviews' => $cafe->total_reviews,
                ];
            });

        return response()->json(['cafes' => $cafes]);
    }
}