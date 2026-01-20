<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'age' => ['sometimes', 'integer', 'min:18', 'max:100'],
            'role' => ['sometimes', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.string' => 'O nome deve ser um texto.',
            'age.integer' => 'A idade deve ser um número inteiro.',
            'age.min' => 'A idade mínima é 18 anos.',
            'age.max' => 'A idade máxima é 100 anos.',
            'role.string' => 'O cargo deve ser um texto.',
        ];
    }
}
