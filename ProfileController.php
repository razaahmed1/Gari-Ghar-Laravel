<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Ad;

class ProfileController extends Controller
{
    /**
     * Show the user profile page
     */
    public function index()
    {
        $user = Auth::user();
        $ads = Ad::where('user_id', $user->id)->latest()->get();
        
        // Get phone from latest ad if available
        $phone = $ads->first()->phone ?? 'Not provided';
        
        return view('profile', compact('user', 'ads', 'phone'));
    }
}

