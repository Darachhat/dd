<?php

namespace App\Http\Controllers;

use App\Enums\CategoryEnum;
use App\Models\ContactRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Enum;
use Inertia\Inertia;

class ContactController extends Controller
{
    public function index()
    {
        return Inertia::render('Contact', ['categoryOptions' => CategoryEnum::options(),]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'category' => ['required', new  Enum(CategoryEnum::class)],
            'message' => 'required|string|max:1000',
        ]);

        $contactRequest = ContactRequest::create($validated);

        // Send email to admin
        try {
            Mail::raw(
                "New contact request received:\n\n" .
                "Name: {$validated['name']}\n" .
                "Email: {$validated['email']}\n" .
                "Phone: " . ($validated['phone'] ?: 'Not provided') . "\n" .
                "Category: {$validated['category']}\n" .
                "Message: {$validated['message']}\n\n" .
                "Submitted on: " . now()->format('Y-m-d H:i:s'),
                function ($message) use ($validated) {
                    $message->to(config('mail.from.address'))
                        ->subject('New Contact Request - GST Creative Studio')
                        ->replyTo($validated['email'], $validated['name']);
                }
            );
        } catch (\Exception $e) {
            \Log::error('Failed to send contact email: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Thank you for your message. We will get back to you soon!');
    }
}
