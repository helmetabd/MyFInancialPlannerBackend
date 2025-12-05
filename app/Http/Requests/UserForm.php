<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserForm extends FormRequest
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
            'nickname' => 'sometimes',
            'phone' => 'required',
            'email' => 'required',
            'password' => 'required',
            'role' => 'required'
        ];
    }
}
