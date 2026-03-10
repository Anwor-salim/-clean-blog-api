<?php

namespace App\Http\Requests\Post;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // يمكن ربطها بـ Policy لاحقًا
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes','string','max:255'],
            'slug'  => ['sometimes','nullable','string','unique:posts,slug,' . $this->route('post')],
            'body'  => ['sometimes','string'],
            'status' => ['sometimes','in:draft,published'],
            'category_id' => ['sometimes','exists:categories,id'],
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