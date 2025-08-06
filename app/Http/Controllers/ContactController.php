<?php

namespace App\Http\Controllers;

use App\Enums\CategoryEnum;
use App\Http\Requests\ContactRequest;
use App\Models\Contact;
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

    public function store(ContactRequest $request)
    {
        // Get validated data from the request
        $validated = $request->validated();

        // Create contact request
        $contactRequest = Contact::create($validated);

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
