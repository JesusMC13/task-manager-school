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
            'materia_id' => 'required|exists:materias,id',
            'descripcion' => 'required|string|max:500',
            'fecha_entrega' => 'required|date|after_or_equal:today',
            'recordatorio_activo' => 'sometimes|boolean'
        ];
    }

    public function messages(): array
    {
        return [
            'materia_id.required' => 'Debes seleccionar una materia',
            'materia_id.exists' => 'La materia seleccionada no existe',
            'descripcion.required' => 'La descripción es obligatoria',
            'descripcion.max' => 'La descripción no puede tener más de 500 caracteres',
            'fecha_entrega.required' => 'La fecha de entrega es obligatoria',
            'fecha_entrega.after_or_equal' => 'La fecha debe ser hoy o posterior'
        ];
    }
}
