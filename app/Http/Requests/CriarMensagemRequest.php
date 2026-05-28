<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CriarMensagemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'autor_nome' => ['required', 'string', 'max:120', 'regex:/^[\p{L}\s\-.\'"]+$/u'],
            'mensagem' => ['required', 'string', 'max:3000', 'min:5'],
        ];
    }

    public function messages(): array
    {
        return [
            'autor_nome.required' => 'O nome do autor é obrigatório.',
            'autor_nome.string' => 'O nome do autor deve ser um texto válido.',
            'autor_nome.max' => 'O nome do autor não pode ter mais de 120 caracteres.',
            'autor_nome.regex' => 'O nome do autor contém caracteres inválidos.',
            'mensagem.required' => 'A mensagem é obrigatória.',
            'mensagem.string' => 'A mensagem deve ser um texto válido.',
            'mensagem.max' => 'A mensagem não pode ter mais de 3000 caracteres.',
            'mensagem.min' => 'A mensagem deve ter no mínimo 5 caracteres.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'autor_nome' => trim(strip_tags($this->input('autor_nome'))),
            'mensagem' => trim($this->input('mensagem')),
        ]);
    }
}
