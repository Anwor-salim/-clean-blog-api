<?php

namespace App\Http\Requests\Post;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required','string','max:255'],
            'slug' => ['nullable','string','unique:posts,slug'],
            'body' => ['required','string'],
            'status' => ['required','in:draft,published'],
            'category_id' => ['required','exists:categories,id'],
            'featured_image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'tags' => ['nullable','array'],
            'tags.*' => ['exists:tags,id']
        ];
    }

    protected function prepareForValidation()
    {
        if ($this->tags && is_string($this->tags)) {
            $this->merge([
                'tags' => json_decode($this->tags, true)
            ]);
        }
    }
}