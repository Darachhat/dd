<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Subcategory;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'          => ['required','string','max:255'],
            'description'    => ['required','string','max:1000'],
            'category_id'    => ['required','exists:categories,id'],
            'subcategory_id' => [
                'nullable','exists:subcategories,id',
                function ($attr, $value, $fail) {
                    if (!$value) return;
                    $ok = Subcategory::where('id', $value)
                        ->where('category_id', $this->input('category_id'))
                        ->exists();
                    if (! $ok) {
                        $fail('Subcategory does not belong to the selected category.');
                    }
                }
            ],
            'is_featured'    => ['sometimes','boolean'],
            'images'         => ['nullable','array','max:10'],
            'images.*'       => ['image','mimes:jpeg,png,jpg,gif,webp','max:5120'],
            'videos'         => ['nullable','array','max:5'],
            'videos.*'       => ['file','mimes:mp4,avi,mov,wmv,webm','max:51200'],
            'remove_images'  => ['nullable','array'],
            'remove_images.*'=> ['integer','exists:media,id'],
            'remove_videos'  => ['nullable','array'],
            'remove_videos.*'=> ['integer','exists:media,id'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('is_featured')) {
            $this->merge([
                'is_featured' => filter_var($this->is_featured, FILTER_VALIDATE_BOOLEAN),
            ]);
        }
    }
}
