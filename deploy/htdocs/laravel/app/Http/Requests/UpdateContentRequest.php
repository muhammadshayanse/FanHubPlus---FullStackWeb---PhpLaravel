<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('content'));
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'body'        => ['required', 'string'],
            'status'      => ['required', Rule::in($this->user()?->isAdmin() ? ['draft', 'published'] : ['draft'])],
            'genre'       => ['nullable', 'string', 'max:100'],
            'year'        => ['nullable', 'integer', 'min:1900', 'max:' . (date('Y') + 2)],
            'type'        => ['nullable', 'in:movie,series,anime,game,art,other'],
            'thumbnail'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'trailer_url' => ['nullable', 'url', 'max:2048'],
            'release_date' => ['nullable', 'date'],
        ];
    }
}
