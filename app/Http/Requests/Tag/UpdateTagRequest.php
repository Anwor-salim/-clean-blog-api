<?php

namespace App\Http\Requests\Tag;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTagRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        $tagId = $this->route('tag');

        return [
            'name' => ['sometimes', 'string', 'max:255', 'unique:tags,name,' . $tagId],
            'slug' => ['sometimes', 'string', 'max:255', 'unique:tags,slug,' . $tagId],
        ];
    }
}