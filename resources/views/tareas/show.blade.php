@extends('layouts.app')

@section('title', 'Detalles de Tarea')
@section('page-title', 'Detalles de la Tarea')

@section('content')
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-file-text me-2 text-primary"></i>
                        {{ $tarea->materia }}
                    </h5>
                    <div>
                    <span class="badge bg-{{ $tarea->estado_color }} fs-6">
                        <i class="bi {{ $tarea->estado_icono }} me-1"></i>
                        {{ ucfirst($tarea->estado) }}
                    </span>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Información principal -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-light p-3 rounded-circle me-3">
                                    <i class="bi bi-book text-primary fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted">Materia</small>
                                    <h5 class="mb-0">{{ $tarea->materia }}</h5>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-light p-3 rounded-circle me-3">
                                    <i class="bi bi-calendar text-primary fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted">Fecha de Entrega</small>
                                    <h5 class="mb-0">{{ $tarea->fecha_entrega->format('d/m/Y') }}</h5>
                                    @if($tarea->dias_restantes > 0)
                                        <small class="text-success">
                                            <i class="bi bi-clock"></i> {{ $tarea->dias_restantes }} días restantes
                                        </small>
                                    @elseif($tarea->dias_restantes == 0)
                                        <small class="text-warning">
                                            <i class="bi bi-clock"></i> ¡Entrega hoy!
                                        </small>
                                    @else
                                        <small class="text-danger">
                                            <i class="bi bi-exclamation-circle"></i> Vencida hace {{ abs($tarea->dias_restantes) }} días
                                        </small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-light p-3 rounded-circle me-3">
                            <i class="bi bi-envelope text-primary fs-4"></i>
                        </div>
                        <div>
                            <small class="text-muted">Email del Estudiante</small>
                            <h5 class="mb-0">{{ $tarea->email_estudiante }}</h5>
                        </div>
                    </div>

                    <!-- Descripción -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="bi bi-text-paragraph me-1"></i>
                            Descripción:
                        </label>
                        <div class="p-3 bg-light rounded">
                            {{ $tarea->descripcion }}
                        </div>
                    </div>

                    <!-- Recordatorio -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center">
                            <div class="bg-light p-3 rounded-circle me-3">
                                <i class="bi {{ $tarea->recordatorio_activo ? 'bi-bell-fill text-success' : 'bi-bell-slash text-secondary' }} fs-4"></i>
                            </div>
                            <div>
                                <small class="text-muted">Recordatorio</small>
                                <h5 class="mb-0">
                                    @if($tarea->recordatorio_activo)
                                        <span class="text-success">Activado</span>
                                    @else
                                        <span class="text-secondary">Desactivado</span>
                                    @endif
                                </h5>
                            </div>
                        </div>
                    </div>

                    <!-- Metadatos -->
                    <div class="row mt-4 pt-3 border-top">
                        <div class="col-md-6">
                            <small class="text-muted d-block">
                                <i class="bi bi-clock-history me-1"></i>
                                Creada: {{ $tarea->created_at->format('d/m/Y H:i') }}
                            </small>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted d-block">
                                <i class="bi bi-pencil me-1"></i>
                                Última actualización: {{ $tarea->updated_at->format('d/m/Y H:i') }}
                            </small>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('tareas.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                        <div>
                            <form action="{{ route('tareas.toggle-recordatorio', $tarea) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-{{ $tarea->recordatorio_activo ? 'warning' : 'outline-secondary' }}">
                                    <i class="bi {{ $tarea->recordatorio_activo ? 'bi-bell-slash' : 'bi-bell' }}"></i>
                                    {{ $tarea->recordatorio_activo ? 'Desactivar' : 'Activar' }} recordatorio
                                </button>
                            </form>

                            @if($tarea->estado != 'completada')
                                <form action="{{ route('tareas.completar', $tarea) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle"></i> Marcar como completada
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('tareas.edit', $tarea) }}" class="btn btn-primary">
                                <i class="bi bi-pencil"></i> Editar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
