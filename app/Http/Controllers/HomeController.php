<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarea;
use App\Models\Materia;
use Illuminate\Routing\Controller as BaseController;

class HomeController extends BaseController
{
    public function __construct()
    {
        // Verificación manual en lugar de middleware
    }

    public function index()
    {
        $user = auth()->user();

        // Si no hay usuario autenticado, redirigir
        if (!$user) {
            return redirect()->route('login');
        }

        // Estadísticas básicas
        $totalTareas = Tarea::where('email_estudiante', $user->email)->count();
        $tareasPendientes = Tarea::where('email_estudiante', $user->email)->pendientes()->count();
        $tareasCompletadas = Tarea::where('email_estudiante', $user->email)->completadas()->count();
        $tareasVencidas = Tarea::where('email_estudiante', $user->email)->vencidas()->count();
        $tareasProximas = Tarea::where('email_estudiante', $user->email)->proximasAVencer()->count();

        // Materias del usuario
        $materias = Materia::where('user_id', $user->id)
            ->withCount('tareas')
            ->get()
            ->map(function($materia) {
                $materia->progreso = $materia->progreso;
                return $materia;
            });

        // Progreso general
        $progresoGeneral = $totalTareas > 0 ? round(($tareasCompletadas / $totalTareas) * 100) : 0;

        // Tareas por materia (para gráfica)
        $tareasPorMateria = Tarea::where('email_estudiante', $user->email)
            ->selectRaw('materia, count(*) as total')
            ->groupBy('materia')
            ->get();

        // Actividad reciente (últimas 5 acciones)
        $actividadReciente = Tarea::where('email_estudiante', $user->email)
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();

        // Próximas entregas
        $proximasEntregas = Tarea::where('email_estudiante', $user->email)
            ->where('estado', 'pendiente')
            ->orderBy('fecha_entrega', 'asc')
            ->limit(5)
            ->get();

        // Eventos para calendario - CORREGIDO
        $eventosCalendario = Tarea::where('email_estudiante', $user->email)
            ->select('id', 'materia as title', 'fecha_entrega as start', 'estado')
            ->get()
            ->map(function($evento) {
                $colors = [
                    'pendiente' => '#f59e0b',
                    'completada' => '#10b981',
                    'vencida' => '#ef4444'
                ];

                // ✅ CORRECCIÓN: Convertir string a objeto Carbon
                $fecha = \Carbon\Carbon::parse($evento->start);

                return [
                    'id' => $evento->id,
                    'title' => $evento->title,
                    'start' => $fecha->format('Y-m-d'), // Ya es objeto Carbon
                    'color' => $colors[$evento->estado] ?? '#6366f1',
                    'textColor' => 'white'
                ];
            });

        return view('home', compact(
            'totalTareas',
            'tareasPendientes',
            'tareasCompletadas',
            'tareasVencidas',
            'tareasProximas',
            'materias',
            'progresoGeneral',
            'tareasPorMateria',
            'actividadReciente',
            'proximasEntregas',
            'eventosCalendario'
        ));
    }
}
