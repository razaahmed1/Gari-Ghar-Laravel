<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ad;

class AdController extends Controller
{
    // Home page
    public function index(Request $request)
    {
        $query = Ad::query();

        $this->applyFilters($query, $request);

        // If no filters applied, show only recent ads (last 24 hours) for home page logic
        // Note: applyFilters checks for specific filter keys. 
        // We can check if any relevant input is present to decide on the "recent only" logic.
        
        $hasFilters = $request->filled('brand') || $request->filled('location') || 
                     $request->filled('model') || $request->filled('year') || 
                     $request->filled('min_price') || $request->filled('max_price') ||
                     $request->filled('body_type') || $request->filled('mileage');
        
        if (!$hasFilters) {
            $query->where('created_at', '>=', now()->subDay());
        }

        $ads = $query->latest()->get();
        return view('index', compact('ads'));
    }

    // Browse all ads with flexible search
    public function list(Request $request)
    {
        $query = Ad::query();

        $this->applyFilters($query, $request);

        $ads = $query->latest()->get();
        return view('ads', compact('ads'));
    }

    /**
     * Apply common filters to the ad query.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param \Illuminate\Http\Request $request
     * @return void
     */
    private function applyFilters($query, $request)
    {
        // Filter by Brand (Handle "Other")
        if ($request->filled('brand') && $request->brand !== '') {
            if ($request->brand === 'Other' && $request->filled('brand_other')) {
                $query->where('brand', 'like', '%' . $request->brand_other . '%');
            } else {
                $query->where('brand', $request->brand);
            }
        }

        // Filter by City/Location (Handle "Other")
        if ($request->filled('location') && $request->location !== '') {
            if ($request->location === 'Other' && $request->filled('location_other')) {
                $query->where('city', 'like', '%' . $request->location_other . '%');
            } else {
                $query->where('city', $request->location);
            }
        }

        // Filter by Model (partial match, case insensitive)
        if ($request->filled('model') && trim($request->model) !== '') {
            $model = trim($request->model);
            $query->where('model', 'like', '%' . $model . '%');
        }

        // Filter by Year
        if ($request->filled('year') && $request->year !== '') {
            $year = $request->year;
            // If it's a 4-digit year, match exactly or as string
            if (strlen($year) == 4 && is_numeric($year)) {
                $query->where('year', $year);
            } else {
                // Partial match for flexibility
                $query->where('year', 'like', '%' . $year . '%');
            }
        }

        // Filter by Price Range
        if ($request->filled('min_price') && $request->min_price !== '') {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price') && $request->max_price !== '') {
            $query->where('price', '<=', $request->max_price);
        }

        // Filter by Body Type
        if ($request->filled('body_type') && $request->body_type !== '') {
            $query->where('body_type', $request->body_type);
        }

        // Filter by Mileage
        if ($request->filled('mileage') && $request->mileage !== '') {
            $query->where('mileage', '<=', $request->mileage);
        }
    }

    // Show ad detail
    public function show($id)
    {
        $ad = Ad::findOrFail($id);
        return view('ads_detail', compact('ad'));
    }

    // Show post ad form
    public function create()
    {
        return view('post_ad');
    }

    // Handle post ad form submission
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'price' => 'required|numeric',
            'city' => 'required',
            'phone' => 'required',
            'images' => 'required',
            'description' => 'required'
        ]);

        $data = $request->except('images');
        
        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                // Store in public/storage/ads directory
                $path = $image->store('ads', 'public'); 
                $imagePaths[] = $path;
            }
        }
        $data['images'] = $imagePaths;
        
        // Ensure seller_name is saved (mapped from form input 'seller_name')
        if ($request->has('seller_name')) {
            $data['seller_name'] = $request->input('seller_name');
        }

        // Associate with User
        $data['user_id'] = Auth::id();

        Ad::create($data);
        return redirect()->route('ads.index')->with('success', 'Ad posted successfully! Your car is now live.');
    }

    // Delete post (Owner only)
    public function destroy($id)
    {
        $ad = Ad::findOrFail($id);

        // Authorization Check
        if (Auth::id() !== $ad->user_id) {
            abort(403, 'Unauthorized action. You do not own this ad.');
        }

        // Delete images from storage (optional but recommended)
        // Storage::disk('public')->delete($ad->images); // Requires dealing with array casting

        $ad->delete();
        return redirect()->route('profile')->with('success', 'Ad deleted successfully.');
    }
}