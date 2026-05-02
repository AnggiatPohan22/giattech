<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Display contact form
     */
    public function index(): View
    {
        return view('contact.index');
    }

    /**
     * Store contact form submission
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate input
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        // Add IP address
        $validated['ip_address'] = $request->ip();

        // Save to database
        Contact::create($validated);

        // Return success response
        return redirect()
            ->back()
            ->with('success', 'Thank you for your message! We will get back to you soon.');
    }

    /**
     * Show thank you / confirmation page
     */
    public function confirmation(): View
    {
        return view('contact.confirmation');
    }
}
