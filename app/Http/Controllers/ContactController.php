<?php

namespace App\Http\Controllers;

use App\Data\ContactData;
use App\Enums\ContactStatusEnum; // keep if you still use enum for status (value stored as string)
use App\Http\Requests\ContactRequest;
use App\Models\Category;
use App\Models\Contact;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use Inertia\Response;

class ContactController extends Controller
{
    /**
     * Show the contact form.
     */
    public function index(): Response
    {
        // Dynamic categories from DB (active ones)
        $categoryOptions = Category::active()
            ->orderBy('name')
            ->get()
            ->map(fn($c) => [
                'id'   => $c->id,
                'name' => $c->name,
            ]);

        return Inertia::render('Contact', [
            'categoryOptions' => $categoryOptions,
        ]);
    }

    /**
     * Store a new contact submission.
     */
    public function store(ContactRequest $request)
    {
        $validated = $request->validated();

        // Default status (if DB column is enum with 'Not yet' and 'Done')
        $payload = array_merge($validated, [
            'status' => ContactStatusEnum::NOT_YET->value, // or just 'Not yet'
        ]);

        // Build DTO (ContactData expects category_id + status as string)
        $contactData = ContactData::from($payload);

        $contact = Contact::create($contactData->toModel());

        $created = ContactData::fromModel($contact);

        // Attempt to notify (simple raw email)
        try {
            Mail::raw(
                "New contact request received:\n\n" .
                "Name: {$created->name}\n" .
                "Email: {$created->email}\n" .
                "Phone: " . ($created->phone ?: 'Not provided') . "\n" .
                "Category: " . ($contact->category?->name ?? 'N/A') . "\n" .
                "Message: {$created->message}\n\n" .
                "Submitted on: " . now()->format('Y-m-d H:i:s'),
                function ($message) use ($created) {
                    $message->to(config('mail.from.address'))
                        ->subject('New Contact Request - GST Creative Studio')
                        ->replyTo($created->email, $created->name);
                }
            );
        } catch (\Throwable $e) {
            Log::error('Failed to send contact email: ' . $e->getMessage(), [
                'contact_id' => $contact->id ?? null,
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Thank you for your message. We will get back to you soon!');
    }
}
