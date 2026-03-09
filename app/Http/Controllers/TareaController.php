<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use App\Models\Materia;
use App\Http\Requests\TareaRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TareaController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $tareas = Tarea::where('email_estudiante', $user->email)
            ->orderBy('fecha_entrega', 'asc')
            ->paginate(10);

        return view('tareas.index', compact('tareas'));
    }

    // 🔥 CALENDARIO DE TAREAS
    public function calendario()
    {
        $user = auth()->user();

        $eventosCalendario = Tarea::where('email_estudiante', $user->email)
            ->select('id', 'materia as title', 'fecha_entrega', 'estado')
            ->get()
            ->map(function ($evento) {

                $colors = [
                    'pendiente' => '#f59e0b',
                    'completada' => '#10b981',
                    'vencida' => '#ef4444'
                ];

                return [
                    'id' => $evento->id,
                    'title' => $evento->title,
                    'start' => Carbon::parse($evento->fecha_entrega)->format('Y-m-d'),
                    'color' => $colors[$evento->estado] ?? '#6366f1',
                    'textColor' => 'white'
                ];
            });

        return view('tareas.calendario', compact('eventosCalendario'));
    }

    public function create()
    {
        $user = auth()->user();
        $materias = Materia::where('user_id', $user->id)->get();

        return view('tareas.create', compact('materias'));
    }

    public function store(TareaRequest $request)
    {
        $user = auth()->user();

        $materia = Materia::find($request->materia_id);

        $tarea = Tarea::create([
            'materia' => $materia->nombre,
            'materia_id' => $materia->id,
            'descripcion' => $request->descripcion,
            'fecha_entrega' => $request->fecha_entrega,
            'email_estudiante' => $user->email,
            'estado' => 'pendiente',
            'recordatorio_activo' => $request->has('recordatorio_activo')
        ]);

        return redirect()
            ->route('tareas.index')
            ->with('success', '✅ Tarea creada exitosamente');
    }

    public function show(Tarea $tarea)
    {
        $this->autorizarTarea($tarea);
        return view('tareas.show', compact('tarea'));
    }

    public function edit(Tarea $tarea)
    {
        $this->autorizarTarea($tarea);

        $user = auth()->user();
        $materias = Materia::where('user_id', $user->id)->get();

        return view('tareas.edit', compact('tarea', 'materias'));
    }

    public function update(TareaRequest $request, Tarea $tarea)
    {
        $this->autorizarTarea($tarea);

        $materia = Materia::find($request->materia_id);

        $tarea->update([
            'materia' => $materia->nombre,
            'materia_id' => $materia->id,
            'descripcion' => $request->descripcion,
            'fecha_entrega' => $request->fecha_entrega,
            'recordatorio_activo' => $request->has('recordatorio_activo')
        ]);

        return redirect()
            ->route('tareas.index')
            ->with('success', '✅ Tarea actualizada exitosamente');
    }

    public function destroy(Tarea $tarea)
    {
        $this->autorizarTarea($tarea);
        $tarea->delete();

        return redirect()
            ->route('tareas.index')
            ->with('success', '✅ Tarea eliminada exitosamente');
    }

    public function completar(Tarea $tarea)
    {
        $this->autorizarTarea($tarea);
        $tarea->marcarComoCompletada();

        return redirect()
            ->back()
            ->with('success', '✅ Tarea marcada como completada');
    }

    public function toggleRecordatorio(Tarea $tarea)
    {
        $this->autorizarTarea($tarea);

        if ($tarea->recordatorio_activo) {
            $tarea->desactivarRecordatorio();
            $mensaje = '🔕 Recordatorio desactivado';
        } else {
            $tarea->activarRecordatorio();
            $mensaje = '🔔 Recordatorio activado';
        }

        return redirect()
            ->back()
            ->with('success', $mensaje);
    }

    public function buscar(Request $request)
    {
        $user = auth()->user();
        $query = Tarea::where('email_estudiante', $user->email);

        if ($request->has('q') && $request->q) {
            $query->where(function ($q) use ($request) {
                $q->where('materia', 'like', '%' . $request->q . '%')
                    ->orWhere('descripcion', 'like', '%' . $request->q . '%');
            });
        }

        if ($request->has('materia_id') && $request->materia_id) {
            $query->where('materia_id', $request->materia_id);
        }

        if ($request->has('estado') && $request->estado != 'todos') {
            $query->where('estado', $request->estado);
        }

        $tareas = $query->orderBy('fecha_entrega')->paginate(10);

        return view('tareas.index', compact('tareas'));
    }

    private function autorizarTarea(Tarea $tarea)
    {
        $user = auth()->user();

        if ($tarea->email_estudiante !== $user->email) {
            abort(403, 'No tienes permiso para acceder a esta tarea');
        }
    }
}
