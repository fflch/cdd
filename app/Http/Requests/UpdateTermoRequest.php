<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTermoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'assunto' => ['required', 'string', 'max:255'],
            'categoria' => ['required', 'in:Autor,Assunto,Coleção'],
            'cdd' => ['nullable', 'array'],
            'cdd.*' => ['nullable', 'string', 'max:50'],
            'remissiva' => ['nullable', 'array'],
            'remissiva.*' => ['nullable', 'string', 'max:255'],
            'observacao' => ['nullable', 'string'],
            'enviado_para_sibi' => ['nullable', 'boolean'],
            'normalizado' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'assunto.required' => 'O campo assunto é obrigatório.',
            'categoria.required' => 'Selecione uma categoria.',
            'categoria.in' => 'A categoria deve ser Autor, Assunto ou Coleção.',
        ];
    }
}
