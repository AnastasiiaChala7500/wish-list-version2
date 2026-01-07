<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class WishRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title'    => ['required', 'string', 'max:255'],
            'price'    => ['nullable', 'numeric'],
            'currency' => ['nullable', 'string', 'size:3'],
            'photo'    => ['nullable', 'url'],
            'comment'  => ['nullable', 'string'],
        ];
    }
}
