<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $post = $this->route('post');

        return [
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'published' => ['nullable', 'boolean'],
            'body' => ['required', 'string'],
            'slug' => [
                'required',
                Rule::unique('posts', 'slug')->ignore($post->id),
            ],
            'new_tags' => ['nullable', 'string', 'max:1000'],
        ];
    }

    // Prepare the data for validation before the validation rules are applied. 
    // This method is called before the validation rules are checked,
    // allowing you to modify the request data as needed.
    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => str()->slug($this->input('title')),
        ]);
    }
}
