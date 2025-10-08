<?php

namespace App\Http\Requests;
use Illuminate\Validation\Rule;


use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {      
        return [
            'name'=>'sometimes|max:100|string',
            'email' => [
            'sometimes', Rule::unique('users', 'email')->ignore($this->route('user')),
            'max:100',
            'string',
            ],

            'password'=>['sometimes', 'min:6', 'max:20', 'string'],
            'password_confirmation'=>['required_with:password', 'same:password']
            //'required_with:password' significa que caso o user passe senha a confirmação deve vir junto
        ];
    }
}
