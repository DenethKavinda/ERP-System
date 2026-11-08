<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        NewsletterSubscriber::firstOrCreate(
            ['email' => strtolower($validated['email'])],
            ['subscribed_at' => now(), 'source' => 'website_footer']
        );

        return back()->with('success', 'Thank you! You are now subscribed to Nexus ERP feature updates.');
    }
}
