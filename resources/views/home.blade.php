@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Panel de Control')

@section('content')
    <!-- Bienvenida personalizada -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-primary text-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="mb-2">¡Hola, {{ Auth::user()->name }}! 👋</h2>
                            <p class="mb-0 opacity-75">{{ now()->format('l, d F Y') }}</p>
                        </div>
                        <div class="text-end">
                            <h4 class="mb-2">Progreso General</h4>
                            <div class="d-flex align-items-center">
                                <div class="progress bg-white bg-opacity-25" style="width: 200px; height: 10px;">
                                    <div class="progress-bar bg-white" style="width: {{ $progresoGeneral ?? 0 }}%"></div>
                                </div>
                                <span class="ms-3 fw-bold">{{ $progresoGeneral ?? 0 }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECCIÓN DE MATERIAS -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">
                    <i class="bi bi-book text-primary me-2"></i>
                    Mis Materias
                </h4>
                <a href="{{ route('materias.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle"></i> Nueva Materia
                </a>
            </div>

            <div class="row g-3">
                @forelse($materias ?? [] as $materia)
                    <div class="col-md-3">
                        <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid {{ $materia->color }}">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="rounded-circle p-2 me-2" style="background: {{ $materia->color }}20;">
                                        <i class="bi {{ $materia->icono }}" style="color: {{ $materia->color }}"></i>
                                    </div>
                                    <h6 class="mb-0">{{ $materia->nombre }}</h6>
                                </div>

                                @if($materia->profesor)
                                    <p class="small text-muted mb-2">
                                        <i class="bi bi-person"></i> {{ $materia->profesor }}
                                    </p>
                                @endif

                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="bi bi-journal"></i>
                                        {{ $materia->tareas->count() }} tareas
                                    </small>
                                    <span class="badge" style="background: {{ $materia->color }}20; color: {{ $materia->color }}">
                                    {{ $materia->progreso }}%
                                </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card bg-light border-0">
                            <div class="card-body text-center py-4">
                                <i class="bi bi-book fs-1 text-muted mb-3"></i>
                                <h5>Aún no tienes materias</h5>
                                <p class="text-muted mb-3">Crea tu primera materia para comenzar</p>
                                <a href="{{ route('materias.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i> Crear Materia
                                </a>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- TARJETAS DE ESTADÍSTICAS -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-white-50 mb-1">Total Tareas</p>
                            <h3 class="text-white mb-0">{{ $totalTareas ?? 0 }}</h3>
                        </div>
                        <i class="bi bi-journal-check fs-1 text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-white-50 mb-1">Pendientes</p>
                            <h3 class="text-white mb-0">{{ $tareasPendientes ?? 0 }}</h3>
                        </div>
                        <i class="bi bi-hourglass-split fs-1 text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-white-50 mb-1">Próximas a vencer</p>
                            <h3 class="text-white mb-0">{{ $tareasProximas ?? 0 }}</h3>
                        </div>
                        <i class="bi bi-alarm fs-1 text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-white-50 mb-1">Completadas</p>
                            <h3 class="text-white mb-0">{{ $tareasCompletadas ?? 0 }}</h3>
                        </div>
                        <i class="bi bi-check-circle fs-1 text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECCIÓN DE TAREAS -->
    <div class="row g-4">
        <!-- Tareas Recientes -->
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-clock-history me-2 text-primary"></i>
                            Tareas Recientes
                        </h5>
                        <a href="{{ route('tareas.index') }}" class="btn btn-sm btn-primary">
                            Ver todas
                        </a>
                    </div>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($actividadReciente ?? [] as $tarea)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">{{ $tarea->materia }}</h6>
                                    <p class="small text-muted mb-0">{{ Str::limit($tarea->descripcion, 50) }}</p>
                                </div>
                                <span class="badge bg-{{ $tarea->estado == 'pendiente' ? 'warning' : ($tarea->estado == 'completada' ? 'success' : 'danger') }}">
                                {{ ucfirst($tarea->estado) }}
                            </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="bi bi-inbox fs-2 text-muted"></i>
                            <p class="text-muted mb-0">No hay tareas recientes</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Próximas Entregas -->
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-calendar-check me-2 text-primary"></i>
                            Próximas Entregas
                        </h5>
                        @if(($proximasEntregas ?? collect())->count() > 0)
                            <span class="badge bg-danger">{{ $proximasEntregas->count() }} urgentes</span>
                        @endif
                    </div>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($proximasEntregas ?? [] as $tarea)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between mb-2">
                                <h6 class="mb-1">{{ $tarea->materia }}</h6>
                                @php
                                    $diasRestantes = now()->diffInDays($tarea->fecha_entrega, false);
                                @endphp
                                <span class="badge bg-{{ $diasRestantes <= 2 ? 'danger' : 'warning' }}">
                                {{ $diasRestantes }} días
                            </span>
                            </div>
                            <p class="small text-muted mb-2">{{ Str::limit($tarea->descripcion, 50) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="bi bi-calendar"></i> {{ $tarea->fecha_entrega->format('d/m/Y') }}
                                </small>
                                <form action="{{ route('tareas.completar', $tarea) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="bi bi-check-lg"></i> Completar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="bi bi-calendar-x fs-2 text-muted"></i>
                            <p class="text-muted mb-0">No hay entregas próximas</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- CALENDARIO -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-calendar-week me-2 text-primary"></i>
                        Calendario de Tareas
                    </h5>
                </div>
                <div class="card-body">
                    <div id="calendario"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .list-group-item {
            transition: all 0.3s;
        }

        .list-group-item:hover {
            background: #f8f9fa;
            transform: translateX(5px);
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializar calendario
            var calendarEl = document.getElementById('calendario');
            if (calendarEl) {
                var calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    locale: 'es',
                    events: {!! json_encode($eventosCalendario ?? []) !!},
                    eventClick: function(info) {
                        window.location.href = '/tareas/' + info.event.id;
                    },
                    height: 400
                });
                calendar.render();
            }
        });
    </script>
    <!-- DEBUG: Verificar datos -->
    <div class="card mt-4 bg-light">
        <div class="card-body">
            <h6>Debug Info:</h6>
            <pre>
Total Tareas: {{ $totalTareas ?? 0 }}
Pendientes: {{ $tareasPendientes ?? 0 }}
Completadas: {{ $tareasCompletadas ?? 0 }}
Materias: {{ ($materias ?? collect())->count() }}
Tareas Recientes: {{ ($actividadReciente ?? collect())->count() }}
Próximas Entregas: {{ ($proximasEntregas ?? collect())->count() }}
        </pre>
        </div>
    </div>
@endpush
