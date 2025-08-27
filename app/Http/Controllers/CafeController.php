<?php

namespace App\Http\Controllers;

use App\Models\Cafe;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CafeController extends Controller
{
    /**
     * Display a listing of cafes
     */
    public function index(Request $request)
    {
        $query = Cafe::with(['creator', 'reviews'])
            ->withCount('reviews')
            ->orderBy('overall_rating', 'desc')
            ->orderBy('created_at', 'desc');

        // Apply search filter if provided
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Apply location filter if provided
        if ($request->has('city')) {
            $query->where('city', 'like', '%' . $request->get('city') . '%');
        }

        $cafes = $query->paginate(12);

        return view('cafes.index', compact('cafes'));
    }

    /**
     * Show the form for creating a new cafe
     */
    public function create(Request $request)
    {
        $prefillName = $request->get('name', '');
        
        return view('cafes.create', compact('prefillName'));
    }

    /**
     * Store a newly created cafe
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'website' => ['nullable', 'url', 'max:255'],
        ]);

        // Check for potential duplicates
        $existingCafe = $this->checkForDuplicates($validated['name'], $validated['city']);
        if ($existingCafe) {
            return redirect()
                ->route('cafes.show', $existingCafe->slug)
                ->with('info', 'We found a similar cafe that might be what you\'re looking for.');
        }

        // Create the cafe
        $cafe = Cafe::create([
            ...$validated,
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('cafes.show', $cafe->slug)
            ->with('success', 'Cafe created successfully! You can now add a review.');
    }

    /**
     * Display the specified cafe
     */
    public function show(Cafe $cafe)
    {
        $cafe->load([
            'creator',
            'reviews' => function ($query) {
                $query->with(['user', 'images', 'likes', 'comments.user'])
                      ->withCount(['likes', 'comments'])
                      ->orderBy('created_at', 'desc');
            }
        ]);

        return view('cafes.show', compact('cafe'));
    }

    /**
     * Check for potential duplicate cafes
     */
    private function checkForDuplicates(string $name, string $city)
    {
        // Simple duplicate detection based on similar names and same city
        return Cafe::where('city', $city)
            ->where(function ($query) use ($name) {
                $query->where('name', 'like', "%{$name}%")
                      ->orWhere('name', 'sounds like', $name);
            })
            ->first();
    }
}