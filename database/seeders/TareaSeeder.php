<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tarea;

class TareaSeeder extends Seeder
{
    public function run(): void
    {
        // Crear 20 tareas de prueba
        Tarea::factory()->count(20)->create();

        // Crear algunas tareas específicas
        Tarea::create([
            'materia' => 'Matemáticas',
            'descripcion' => 'Examen final - Estudiar álgebra y geometría',
            'fecha_entrega' => now()->addDays(2),
            'email_estudiante' => 'estudiante@test.com',
            'estado' => 'pendiente',
            'recordatorio_activo' => true
        ]);

        Tarea::create([
            'materia' => 'Español',
            'descripcion' => 'Entregar ensayo sobre literatura contemporánea',
            'fecha_entrega' => now()->addDays(5),
            'email_estudiante' => 'estudiante@test.com',
            'estado' => 'pendiente',
            'recordatorio_activo' => false
        ]);
    }
}
