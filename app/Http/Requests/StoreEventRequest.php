<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isOrganizer() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'date_time' => ['required', 'date', 'after:now'],
            'location' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1'],
            'category_id' => ['required', Rule::exists('categories', 'id')],
            'banner' => ['required', 'image', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'O título é obrigatório.',
            'title.min' => 'O título deve ter no mínimo 5 caracteres.',
            'description.required' => 'A descrição é obrigatória.',
            'description.min' => 'A descrição deve ter no mínimo 10 caracteres.',
            'date_time.required' => 'A data e hora são obrigatórias.',
            'date_time.after' => 'A data do evento não pode ser retroativa.',
            'location.required' => 'O local é obrigatório.',
            'capacity.required' => 'Informe o número de vagas.',
            'capacity.min' => 'O evento deve ter pelo menos 1 vaga.',
            'category_id.required' => 'Selecione uma categoria.',
            'category_id.exists' => 'Categoria inválida.',
            'banner.required' => 'O banner de capa é obrigatório.',
            'banner.image' => 'O banner deve ser um arquivo de imagem válido.',
            'banner.max' => 'O banner não pode ultrapassar 2MB.',
        ];
    }
}
