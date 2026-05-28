<?php

namespace App\Http\Requests;

use App\Models\Chamado;
use Illuminate\Foundation\Http\FormRequest;

class TransferirChamadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'departamento' => ['required', 'in:' . implode(',', Chamado::DEPARTAMENTOS)],
            'tecnico' => ['nullable', 'string', 'max:120', 'regex:/^[\p{L}\s\-.\'"]+$/u'],
            'motivo' => ['nullable', 'string', 'max:180'],
        ];
    }

    public function messages(): array
    {
        return [
            'departamento.required' => 'O departamento é obrigatório.',
            'departamento.in' => 'O departamento selecionado é inválido.',
            'tecnico.string' => 'O nome do técnico deve ser um texto válido.',
            'tecnico.max' => 'O nome do técnico não pode ter mais de 120 caracteres.',
            'tecnico.regex' => 'O nome do técnico contém caracteres inválidos.',
            'motivo.max' => 'O motivo não pode ter mais de 180 caracteres.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'tecnico' => $this->input('tecnico') ? trim(strip_tags($this->input('tecnico'))) : null,
            'motivo' => $this->input('motivo') ? trim($this->input('motivo')) : null,
        ]);
    }
}
