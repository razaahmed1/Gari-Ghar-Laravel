<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index()
    {
        return view('feedback');
    }

    public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'message' => 'required|string|max:1000',
        ]);

        $data = $request->only(['name', 'email', 'rating', 'message']);

        // Send Email to Admin Team
        try {
            \Illuminate\Support\Facades\Mail::to('teamgarighar@gmail.com')->send(new \App\Mail\FeedbackMail($data));
            return redirect()->back()->with('success', 'Thank you for your feedback! We appreciate your input.');
        } catch (\Exception $e) {
            \Log::error('Feedback email failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to send feedback. Please try again later.');
        }
    }
}
