<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class SocialAuthRequest extends FormRequest
{
    public function authorize(): bool
    {
        abort_unless(in_array((string) $this->route('provider'), ['google'], true), 404);

        return true;
    }

    public function rules(): array
    {
        return [
            'provider' => ['required', 'string', 'in:google'],
        ];
    }

    public function validationData(): array
    {
        return array_merge(parent::validationData(), [
            'provider' => $this->route('provider'),
        ]);
    }
}
