<?php

namespace App\Http\Requests;

use App\Models\Chamado;
use Illuminate\Foundation\Http\FormRequest;

class AssuirChamadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'tecnico' => ['required', 'string', 'max:120', 'regex:/^[\p{L}\s\-.\'"]+$/u'],
        ];
    }

    public function messages(): array
    {
        return [
            'tecnico.required' => 'O nome do técnico é obrigatório.',
            'tecnico.string' => 'O nome do técnico deve ser um texto válido.',
            'tecnico.max' => 'O nome do técnico não pode ter mais de 120 caracteres.',
            'tecnico.regex' => 'O nome do técnico contém caracteres inválidos.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'tecnico' => trim(strip_tags($this->input('tecnico'))),
        ]);
    }
}
