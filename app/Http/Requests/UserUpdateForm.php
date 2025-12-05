<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserUpdateForm extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => 'sometimes',
            'name' => 'required',
            'email' => 'required',
            'nickname' => 'sometimes',
            'phone' => 'required',
            'role' => 'required'
        ];
    }
}
