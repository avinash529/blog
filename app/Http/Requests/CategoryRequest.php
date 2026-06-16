<?php
// app/Http/Requests/CategoryRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        // Get category id for update (null for store)
        $categoryId = $this->route('category')?->id;

        return [
            'name'        => 'required|string|max:255|unique:categories,name,' . $categoryId,
            'description' => 'nullable|string|max:500',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Category name is required.',
            'name.unique'   => 'This category already exists.',
            'name.max'      => 'Category name cannot exceed 255 characters.',
        ];
    }
}