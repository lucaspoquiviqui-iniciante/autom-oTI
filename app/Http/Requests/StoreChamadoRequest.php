<?php

namespace App\Http\Requests;

use App\Models\Chamado;
use Illuminate\Foundation\Http\FormRequest;

class StoreChamadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:120', 'regex:/^[\p{L}\s\-.\'"]+$/u'],
            'telefone' => ['nullable', 'string', 'max:30', 'regex:/^[\d\s\-\(\)]+$/'],
            'setor_usuario' => ['required', 'string', 'max:120', 'regex:/^[\p{L}\s\-]+$/u'],
            'departamento' => ['required', 'in:' . implode(',', Chamado::DEPARTAMENTOS)],
            'descricao' => ['nullable', 'string', 'max:3000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome é obrigatório.',
            'nome.string' => 'O nome deve ser um texto válido.',
            'nome.max' => 'O nome não pode ter mais de 120 caracteres.',
            'nome.regex' => 'O nome contém caracteres inválidos.',
            'telefone.regex' => 'O telefone contém caracteres inválidos.',
            'setor_usuario.required' => 'O setor do usuário é obrigatório.',
            'setor_usuario.regex' => 'O setor contém caracteres inválidos.',
            'departamento.required' => 'O departamento é obrigatório.',
            'departamento.in' => 'O departamento selecionado é inválido.',
            'descricao.max' => 'A descrição não pode ter mais de 3000 caracteres.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nome' => trim(strip_tags($this->input('nome'))),
            'telefone' => trim(strip_tags($this->input('telefone', ''))),
            'setor_usuario' => trim(strip_tags($this->input('setor_usuario'))),
            'descricao' => trim($this->input('descricao', '')),
        ]);
    }
}
