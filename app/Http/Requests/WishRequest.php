<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WishRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'source_url' => ['nullable', 'url', 'max:2048'],

            'title' => ['required_without:url', 'nullable', 'string', 'max:255'],

            'price' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'max:10'],
            'comment' => ['nullable', 'string'],
            'photo' => ['nullable', 'string', 'max:2048'],
        ];
    }
}
