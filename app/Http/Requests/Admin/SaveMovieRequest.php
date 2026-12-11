<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SaveMovieRequest extends FormRequest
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
            'category_id' => ['required', 'exists:categories,id'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'synopsis' => ['required', 'string'],
            'director' => ['required', 'string', 'max:255'],
            'cast' => ['nullable', 'string', 'max:255'],
            'release_year' => ['required', 'integer', 'min:1900', 'max:2100'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
            'access_type' => ['required', 'in:free,vip,ticket'],
            'ticket_price' => ['nullable', 'numeric', 'min:0'],
            'video_url' => ['nullable', 'string'],
            'trailer_url' => ['nullable', 'string'],
            'poster_url' => ['nullable', 'string'],
            'banner_url' => ['nullable', 'string'],
            'location_tag' => ['nullable', 'string', 'max:255'],
            'featured' => ['nullable'],
            'video_file' => ['nullable', 'file', 'mimes:mp4,webm,ogg,mkv,mov', 'max:512000'],
            'trailer_file' => ['nullable', 'file', 'mimes:mp4,webm,ogg,mkv,mov', 'max:512000'],
            'poster_file' => ['nullable', 'image', 'max:10240'],
            'banner_file' => ['nullable', 'image', 'max:10240'],
        ];
    }
}
