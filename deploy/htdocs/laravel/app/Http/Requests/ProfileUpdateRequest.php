<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Rules\StrictEmailAddress;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name'   => ['required', 'string', 'max:255'],
            'email'  => [
                'required', 'string', 'lowercase', new StrictEmailAddress, 'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'phone'  => ['nullable', 'string', 'max:25'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
