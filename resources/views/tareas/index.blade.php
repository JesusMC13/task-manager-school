@extends('layouts.dashboard')

@section('title', 'Mis Tareas')
@section('page-title', 'Gestión de Tareas')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-list-task me-2 text-primary"></i>
                        Listado de Tareas
                    </h5>
                    <a href="{{ route('tareas.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Nueva Tarea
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
                                    <th>Recordatorio</th>
                                    <th>Acciones</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($tareas as $tarea)
                                    <tr>
                                        <td>
                                            <span class="fw-bold">{{ $tarea->materia }}</span>
                                        </td>
                                        <td>{{ Str::limit($tarea->descripcion, 50) }}</td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                {{ $tarea->fecha_entrega->format('d/m/Y') }}
                                            </span>
                                            @if($tarea->esta_vencida)
                                                <span class="badge bg-danger ms-1">Vencida</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $tarea->estado_color }}">
                                                {{ ucfirst($tarea->estado) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($tarea->recordatorio_activo)
                                                <span class="badge bg-success">
                                                    <i class="bi bi-bell-fill"></i> Activo
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    <i class="bi bi-bell"></i> Inactivo
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('tareas.show', $tarea) }}"
                                                   class="btn btn-sm btn-outline-primary" title="Ver">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('tareas.edit', $tarea) }}"
                                                   class="btn btn-sm btn-outline-warning" title="Editar">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('tareas.destroy', $tarea) }}"
                                                      method="POST" class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                            title="Eliminar"
                                                            onclick="return confirm('¿Eliminar esta tarea?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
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
                                <i class="bi bi-plus-circle me-2"></i>Crear Tarea
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas rápidas -->
    <div class="row">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50">Total</h6>
                            <h3 class="text-white mb-0">{{ $tareas->total() }}</h3>
                        </div>
                        <i class="bi bi-journal-check fs-1 text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50">Pendientes</h6>
                            <h3 class="text-white mb-0">{{ $tareas->where('estado', 'pendiente')->count() }}</h3>
                        </div>
                        <i class="bi bi-hourglass-split fs-1 text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50">Completadas</h6>
                            <h3 class="text-white mb-0">{{ $tareas->where('estado', 'completada')->count() }}</h3>
                        </div>
                        <i class="bi bi-check-circle fs-1 text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50">Vencidas</h6>
                            <h3 class="text-white mb-0">{{ $tareas->where('estado', 'vencida')->count() }}</h3>
                        </div>
                        <i class="bi bi-exclamation-triangle fs-1 text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
