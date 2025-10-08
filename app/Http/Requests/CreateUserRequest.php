<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules(): array
    {
        return [
            'name'=>'required|max:100|string',
            'email'=>['required', 'unique:users,email', 'max:100', 'string'],
            'password'=>['required', 'min:6', 'max:20', 'string'],
            'password_confirmation'=>['required', 'same:password']
        ];
    }
}
