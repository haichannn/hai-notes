<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class LoginUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => 'required|string|email:rfc,dns|exists:users,email',
            'password' => 'required|string|min:8',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                "errors" => $validator->errors(),
            ])
        );
    }


    public function messages(): array
    {
        return [
            'email.email' => 'Format email harus benar',
            'email.required' => 'Kolom email wajib di isi',
            'email.string' => 'Kolom email harus berupa huruf alfabet',
            'email.unique' => 'Email sudah terdaftar',

            'password.required' => 'Kolom password wajib di isi',
            'password.min' => 'Password minimal 8 karakter',

        ];
    }
}
