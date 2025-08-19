<?php

namespace App\Http\Controllers;

use App\Data\ContactData;
use App\Enums\CategoryEnum;
use App\Enums\ContactStatusEnum;
use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Enum;
use Inertia\Inertia;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function index()
    {
        return Inertia::render('Contact', [
            'categoryOptions' => CategoryEnum::options(),
            ]);
    }

    public function store(ContactRequest $request)
    {
        // Create DTO from validated request data
        $contactData = ContactData::from([
            ...$request->validated(),
            'status' => ContactStatusEnum::NOT_YET,
        ]);

        // Create contact request using DTO
        $contactRequest = Contact::create($contactData->toModel());

        //Get the created contact request using DTO
        $createdContactData = ContactData::fromModel($contactRequest);

        // Send email to admin
        try {
            Mail::raw(
                "New contact request received:\n\n" .
                "Name: {$createdContactData->name}\n" .
                "Email: {$createdContactData->email}\n" .
                "Phone: " . ($createdContactData->phone ?: 'Not provided') . "\n" .
                "Category: {$createdContactData->category}\n" .
                "Message: {$createdContactData->message}\n\n" .
                "Submitted on: " . now()->format('Y-m-d H:i:s'),
                function ($message) use ($createdContactData) {
                    $message->to(config('mail.from.address'))
                        ->subject('New Contact Request - GST Creative Studio')
                        ->replyTo($createdContactData->email, $createdContactData->name);
                }
            );
        } catch (\Exception $e) {
            Log::error('Failed to send contact email: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Thank you for your message. We will get back to you soon!');
    }
}
