<?php

namespace App\Http\Requests;

use App\Enums\CategoryEnum;
use App\Enums\DesignSubcategoryEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Add proper authorization logic if needed
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'category' => ['required', new Enum(CategoryEnum::class)],
            'subcategory' => ['nullable', new Enum(DesignSubcategoryEnum::class)],
            'is_featured' => 'boolean',
            'images' => 'nullable|array|max:10', // Max 10 images
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120', // Max 5MB per image
            'videos' => 'nullable|array|max:5', // Max 5 videos
            'videos.*' => 'file|mimes:mp4,avi,mov,wmv,webm|max:51200', // Max 50MB per video
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Project title is required.',
            'description.required' => 'Project description is required.',
            'category.required' => 'Please select a category.',
            'images.max' => 'You can upload maximum 10 images.',
            'images.*.image' => 'All uploaded files must be valid images.',
            'images.*.max' => 'Each image must not exceed 5MB.',
            'videos.max' => 'You can upload maximum 5 videos.',
            'videos.*.max' => 'Each video must not exceed 50MB.',
        ];
    }

    protected function prepareForValidation()
    {
        // Convert is_featured to boolean if it's a string
        if ($this->has('is_featured')) {
            $this->merge([
                'is_featured' => filter_var($this->is_featured, FILTER_VALIDATE_BOOLEAN)
            ]);
        }
    }
}
