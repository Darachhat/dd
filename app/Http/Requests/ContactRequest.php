<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email'       => ['required','email','max:255'],
            'name'        => ['required','string','max:255'],
            'phone'       => ['nullable','string','max:20'],
            'category_id' => ['required','exists:categories,id'],
            'message'     => ['required','string','max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required'    => 'Email address is required.',
            'email.email'       => 'Please provide a valid email address.',
            'name.required'     => 'Your name is required.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists'   => 'Selected category is invalid.',
            'message.required'  => 'Please provide a message describing your project.',
        ];
    }
}
