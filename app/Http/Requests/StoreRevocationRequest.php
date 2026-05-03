<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRevocationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasPermissionTo('revoke_allocation');
    }

    public function rules(): array
    {
        return [
            'reason' => ['required', 'min:10', 'max:1000'],
        ];
    }
}
