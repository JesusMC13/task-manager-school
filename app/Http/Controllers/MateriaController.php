<?php

namespace App\Http\Controllers;

use App\Models\Materia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MateriaController extends Controller
{
    // ❌ ELIMINA EL CONSTRUCTOR CON MIDDLEWARE
    // ✅ Mejor maneja la autenticación en las rutas o manualmente

    public function index()
    {
        // Verificación manual de autenticación
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $materias = Materia::where('user_id', Auth::id())->get();
        return view('materias.index', compact('materias'));
    }

    public function create()
    {
        // Verificación manual de autenticación
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $colores = [
            '#6366f1' => 'Azul',
            '#8b5cf6' => 'Morado',
            '#10b981' => 'Verde',
            '#f59e0b' => 'Naranja',
            '#ef4444' => 'Rojo',
            '#ec4899' => 'Rosa',
            '#14b8a6' => 'Turquesa',
            '#f97316' => 'Naranja oscuro'
        ];

        $iconos = [
            'bi-book' => 'Libro',
            'bi-calculator' => 'Calculadora',
            'bi-flask' => 'Ciencia',
            'bi-globe' => 'Geografía',
            'bi-music-note' => 'Música',
            'bi-palette' => 'Arte',
            'bi-code-slash' => 'Programación',
            'bi-translate' => 'Idiomas',
            'bi-heart-pulse' => 'Salud',
            'bi-graph-up' => 'Matemáticas'
        ];

        return view('materias.create', compact('colores', 'iconos'));
    }

    public function store(Request $request)
    {
        // Verificación manual de autenticación
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:50',
            'profesor' => 'nullable|string|max:255',
            'color' => 'required|string',
            'icono' => 'required|string',
            'descripcion' => 'nullable|string',
            'creditos' => 'nullable|integer|min:0|max:20',
            'aula' => 'nullable|string|max:50',
            'horario' => 'nullable|string|max:255'
        ]);

        Materia::create([
            'nombre' => $request->nombre,
            'codigo' => $request->codigo,
            'profesor' => $request->profesor,
            'color' => $request->color,
            'icono' => $request->icono,
            'descripcion' => $request->descripcion,
            'creditos' => $request->creditos ?? 0,
            'aula' => $request->aula,
            'horario' => $request->horario,
            'user_id' => Auth::id()
        ]);

        return redirect()->route('materias.index')
            ->with('success', '✅ Materia creada exitosamente');
    }

    public function show(Materia $materia)
    {
        // Verificación manual de autenticación
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Verificar que la materia pertenece al usuario
        if ($materia->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para ver esta materia');
        }

        return view('materias.show', compact('materia'));
    }

    public function edit(Materia $materia)
    {
        // Verificación manual de autenticación
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Verificar que la materia pertenece al usuario
        if ($materia->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para editar esta materia');
        }

        $colores = [
            '#6366f1' => 'Azul',
            '#8b5cf6' => 'Morado',
            '#10b981' => 'Verde',
            '#f59e0b' => 'Naranja',
            '#ef4444' => 'Rojo',
            '#ec4899' => 'Rosa',
            '#14b8a6' => 'Turquesa',
            '#f97316' => 'Naranja oscuro'
        ];

        $iconos = [
            'bi-book' => 'Libro',
            'bi-calculator' => 'Calculadora',
            'bi-flask' => 'Ciencia',
            'bi-globe' => 'Geografía',
            'bi-music-note' => 'Música',
            'bi-palette' => 'Arte',
            'bi-code-slash' => 'Programación',
            'bi-translate' => 'Idiomas',
            'bi-heart-pulse' => 'Salud',
            'bi-graph-up' => 'Matemáticas'
        ];

        return view('materias.edit', compact('materia', 'colores', 'iconos'));
    }

    public function update(Request $request, Materia $materia)
    {
        // Verificación manual de autenticación
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Verificar que la materia pertenece al usuario
        if ($materia->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para actualizar esta materia');
        }

        $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:50',
            'profesor' => 'nullable|string|max:255',
            'color' => 'required|string',
            'icono' => 'required|string',
            'descripcion' => 'nullable|string',
            'creditos' => 'nullable|integer|min:0|max:20',
            'aula' => 'nullable|string|max:50',
            'horario' => 'nullable|string|max:255'
        ]);

        $materia->update($request->all());

        return redirect()->route('materias.index')
            ->with('success', '✅ Materia actualizada exitosamente');
    }

    public function destroy(Materia $materia)
    {
        // Verificación manual de autenticación
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Verificar que la materia pertenece al usuario
        if ($materia->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para eliminar esta materia');
        }

        $materia->delete();

        return redirect()->route('materias.index')
            ->with('success', '✅ Materia eliminada exitosamente');
    }

    public function estadisticas()
    {
        // Verificación manual de autenticación
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $materias = Materia::where('user_id', Auth::id())->with('tareas')->get();

        $data = [
            'total_materias' => $materias->count(),
            'total_creditos' => $materias->sum('creditos'),
            'materias_con_tareas' => $materias->filter(fn($m) => $m->tareas->count() > 0)->count(),
            'progreso_promedio' => $materias->avg->progreso,
            'materias_por_color' => $materias->groupBy('color')->map->count()
        ];

        return response()->json($data);
    }
}
