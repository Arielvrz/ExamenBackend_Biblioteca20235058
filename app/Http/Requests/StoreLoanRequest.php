<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'borrower_name' => ['required', 'string', 'max:255'],
            'book_id'       => ['required', 'integer', 'exists:books,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'borrower_name.required' => 'El nombre del solicitante es obligatorio.',
            'borrower_name.string'   => 'El nombre debe ser texto.',
            'book_id.required'       => 'El libro es obligatorio.',
            'book_id.integer'        => 'El ID del libro debe ser un número.',
            'book_id.exists'         => 'El libro seleccionado no existe.',
        ];
    }
}
