@extends('layouts.app')

@section('title', 'Mis Tareas')
@section('page-title', 'Gestión de Tareas')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-list-task me-2 text-primary"></i>
                        Listado de Tareas
                    </h5>
                    <a href="{{ route('tareas.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Nueva Tarea
                    </a>
                </div>
                <div class="card-body">
                    @if($tareas->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th>Materia</th>
                                    <th>Descripción</th>
                                    <th>Fecha Entrega</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($tareas as $tarea)
                                    <tr>
                                        <td>{{ $tarea->materia }}</td>
                                        <td>{{ Str::limit($tarea->descripcion, 50) }}</td>
                                        <td>{{ $tarea->fecha_entrega->format('d/m/Y') }}</td>
                                        <td>
                                            <span class="badge bg-{{ $tarea->estado == 'pendiente' ? 'warning' : ($tarea->estado == 'completada' ? 'success' : 'danger') }}">
                                                {{ ucfirst($tarea->estado) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('tareas.show', $tarea) }}" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('tareas.edit', $tarea) }}" class="btn btn-sm btn-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('tareas.destroy', $tarea) }}" method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-center mt-4">
                            {{ $tareas->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-inbox fs-1 text-muted"></i>
                            <h5 class="mt-3">No hay tareas registradas</h5>
                            <p class="text-muted">Comienza creando tu primera tarea</p>
                            <a href="{{ route('tareas.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Crear Tarea
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
