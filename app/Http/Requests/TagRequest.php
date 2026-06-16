<?php
// app/Http/Requests/TagRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TagRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $tagId = $this->route('tag')?->id;

        return [
            'name' => 'required|string|max:255|unique:tags,name,' . $tagId,
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Tag name is required.',
            'name.unique'   => 'This tag already exists.',
        ];
    }
}