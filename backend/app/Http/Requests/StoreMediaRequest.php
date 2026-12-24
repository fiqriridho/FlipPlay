<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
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
        $mediaId = $this->route('medium') ?? $this->route('media');

        return [
            'title' => $this->isMethod('PATCH')
                ? "sometimes|string|max:255|unique:media,title,{$mediaId}"
                : 'required|string|max:255|unique:media,title',
            'type' => $this->isMethod('PATCH')
                ? 'sometimes|in:film,anime'
                : 'required|in:film,anime',
            'genre' => $this->isMethod('PATCH')
                ? 'sometimes|string|max:100'
                : 'required|string|max:100',
            'duration' => 'required_if:type,film|nullable|integer|min:1',
            'episodes' => 'required_if:type,anime|nullable|integer|min:1',
            'file_path' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ];
    }
}
