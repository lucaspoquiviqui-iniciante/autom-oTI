<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FinalizarChamadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'tecnico' => ['nullable', 'string', 'max:120', 'regex:/^[\p{L}\s\-.\'"]+$/u'],
            'solucao' => ['required', 'string', 'max:3000', 'min:10'],
        ];
    }

    public function messages(): array
    {
        return [
            'tecnico.string' => 'O nome do técnico deve ser um texto válido.',
            'tecnico.max' => 'O nome do técnico não pode ter mais de 120 caracteres.',
            'tecnico.regex' => 'O nome do técnico contém caracteres inválidos.',
            'solucao.required' => 'A solução é obrigatória.',
            'solucao.string' => 'A solução deve ser um texto válido.',
            'solucao.max' => 'A solução não pode ter mais de 3000 caracteres.',
            'solucao.min' => 'A solução deve ter no mínimo 10 caracteres.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'tecnico' => $this->input('tecnico') ? trim(strip_tags($this->input('tecnico'))) : null,
            'solucao' => trim($this->input('solucao')),
        ]);
    }
}
