<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SaveTrackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'artist' => ['required', 'string', 'max:255'],
            'album' => ['nullable', 'string', 'max:255'],
            'genre' => ['nullable', 'string', 'max:255'],
            'release_year' => ['required', 'integer', 'min:1900', 'max:2100'],
            'duration_seconds' => ['required', 'integer', 'min:1', 'max:7200'],
            'access_type' => ['required', 'in:free,vip'],
            'audio_url' => ['required', 'string'],
            'cover_url' => ['required', 'string'],
            'lyrics' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'featured' => ['nullable'],
        ];
    }
}
