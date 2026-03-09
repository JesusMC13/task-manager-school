<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use Illuminate\Http\Request;

class RecordatorioController extends Controller
{
    /**
     * Mostrar la interfaz de configuración de recordatorios
     */
    public function index()
    {
        // Obtener estadísticas para el dashboard de recordatorios
        $totalRecordatoriosActivos = Tarea::where('recordatorio_activo', true)->count();
        $tareasConRecordatorio = Tarea::where('recordatorio_activo', true)
            ->orderBy('fecha_entrega')
            ->get();

        $estadisticas = [
            'activos' => $totalRecordatoriosActivos,
            'por_materia' => Tarea::where('recordatorio_activo', true)
                ->selectRaw('materia, count(*) as total')
                ->groupBy('materia')
                ->get(),
            'proximos' => Tarea::where('recordatorio_activo', true)
                ->where('fecha_entrega', '>=', now())
                ->where('fecha_entrega', '<=', now()->addDays(3))
                ->count(),
            'vencidos' => Tarea::where('recordatorio_activo', true)
                ->where('fecha_entrega', '<', now())
                ->where('estado', '!=', 'completada')
                ->count()
        ];

        return view('recordatorios.index', compact('tareasConRecordatorio', 'estadisticas'));
    }

    /**
     * Guardar configuración de recordatorios (solo interfaz)
     */
    public function update(Request $request)
    {
        // Validar los datos (simulado)
        $request->validate([
            'tiempo_antelacion' => 'required|in:1,2,3,5,7',
            'notificacion_email' => 'boolean',
            'notificacion_push' => 'boolean',
            'hora_recordatorio' => 'date_format:H:i',
            'dias_semana' => 'array',
            'dias_semana.*' => 'in:L,M,X,J,V,S,D'
        ]);

        // Simular guardado exitoso
        return redirect()
            ->route('recordatorios.index')
            ->with('success', '✅ Configuración de recordatorios guardada correctamente (modo simulación)');
    }

    /**
     * Activar recordatorios para múltiples tareas (simulado)
     */
    public function activarMasivo(Request $request)
    {
        $request->validate([
            'tareas' => 'required|array',
            'tareas.*' => 'exists:tareas,id'
        ]);

        // Simular activación
        return redirect()
            ->route('recordatorios.index')
            ->with('success', '✅ Recordatorios activados para ' . count($request->tareas) . ' tareas');
    }

    /**
     * Programar recordatorio rápido (simulado)
     */
    public function programarRapido(Request $request)
    {
        $request->validate([
            'tarea_id' => 'required|exists:tareas,id',
            'fecha_recordatorio' => 'required|date|after_or_equal:today'
        ]);

        return redirect()
            ->route('recordatorios.index')
            ->with('success', '✅ Recordatorio programado para el ' . $request->fecha_recordatorio);
    }
}
