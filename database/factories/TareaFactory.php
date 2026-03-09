<?php

namespace Database\Factories;

use App\Models\Tarea;
use Illuminate\Database\Eloquent\Factories\Factory;

class TareaFactory extends Factory
{
    protected $model = Tarea::class;

    public function definition(): array
    {
        $materias = ['Matemáticas', 'Español', 'Ciencias', 'Historia', 'Inglés', 'Arte', 'Física', 'Química'];
        $estados = ['pendiente', 'completada', 'vencida'];

        return [
            'materia' => $this->faker->randomElement($materias),
            'descripcion' => $this->faker->sentence(10),
            'fecha_entrega' => $this->faker->dateTimeBetween('-1 week', '+2 weeks'),
            'email_estudiante' => $this->faker->email(),
            'estado' => $this->faker->randomElement($estados),
            'recordatorio_activo' => $this->faker->boolean(30),
        ];
    }
}
