<?php

namespace App\Http\Requests;

use App\Enums\CategoryEnum;
use App\Enums\DesignSubcategoryEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateProjectRequest extends FormRequest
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
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'videos' => 'nullable|array|max:5',
            'videos.*' => 'file|mimes:mp4,avi,mov,wmv,webm|max:51200',
            'remove_images' => 'nullable|array',
            'remove_images.*' => 'integer|exists:media,id',
            'remove_videos' => 'nullable|array',
            'remove_videos.*' => 'integer|exists:media,id',
        ];
    }

    protected function prepareForValidation()
    {
        if ($this->has('is_featured')) {
            $this->merge([
                'is_featured' => filter_var($this->is_featured, FILTER_VALIDATE_BOOLEAN)
            ]);
        }
    }
}
