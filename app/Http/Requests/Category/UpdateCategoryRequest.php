<?php

namespace App\Http\Requests\Category;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        $categoryId = $this->route('category');

        return [
            'name' => ['sometimes', 'string', 'max:255', 'unique:categories,name,' . $categoryId],
            'slug' => ['sometimes', 'string', 'max:255', 'unique:categories,slug,' . $categoryId],
        ];
    }
}