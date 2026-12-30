<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        $post = $this->route('post');

        return ! $post || $this->user()->can('update', $post);
    }

    public function rules(): array
    {
        $need = $this->isMethod('patch') ? 'sometimes' : 'bail';

        return [
            'title' => [$need, 'required', 'string', 'max:200'],
            'category_id' => [$need, 'required', 'exists:categories,id'],
            'body' => [$need, 'required', 'string', 'min:10'],
            'status' => [$need, 'required', 'in:draft,published'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}