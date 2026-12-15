<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TareaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => ['bail', 'required', 'string', 'min:3', 'max:100'],
            'descripcion' => ['bail', 'nullable', 'string', 'max:500'],
            'prioridad' => ['bail', 'required', 'string', 'in:baja,media,alta'],
            'fecha_limite' => ['bail', 'nullable', 'string', 'date_format:Y-m-d', 'after_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'titulo' => 'El título es obligatorio y debe tener entre 3 y 100 caracteres.',
            'descripcion' => 'La descripción no puede superar los 500 caracteres.',
            'prioridad' => 'La prioridad debe ser baja, media o alta.',
            'fecha_limite' => 'La fecha límite debe ser hoy o una fecha futura.',
        ];
    }
}
