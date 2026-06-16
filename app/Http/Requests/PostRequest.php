<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $post = $this->route('post');

        if (! $user || (! $user->isAuthor() && ! $user->isAdmin())) {
            return false;
        }

        return ! $post || $user->isAdmin() || $post->user_id === $user->id;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'body' => ['required', 'string', 'min:50'],
            'image' => ['nullable', 'image', 'max:3072'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'body.min' => 'Give your readers at least 50 characters to sink into.',
            'category_id.required' => 'Choose a category for this post.',
        ];
    }
}
