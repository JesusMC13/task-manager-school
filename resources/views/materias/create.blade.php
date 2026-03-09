@extends('layouts.dashboard')

@section('title', 'Mis Materias')
@section('page-title', 'Gestión de Materias')

@section('content')
    <!-- Header con estadísticas rápidas -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white h-100">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-book fs-1 me-3"></i>
                    <div>
                        <h2 class="mb-0">{{ $materias->count() }}</h2>
                        <small>Total Materias</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-award fs-1 me-3"></i>
                    <div>
                        <h2 class="mb-0">{{ $materias->sum('creditos') }}</h2>
                        <small>Créditos Totales</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white h-100">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-people fs-1 me-3"></i>
                    <div>
                        <h2 class="mb-0">{{ $materias->whereNotNull('profesor')->count() }}</h2>
                        <small>Con Profesor</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white h-100">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-graph-up fs-1 me-3"></i>
                    <div>
                        <h2 class="mb-0">{{ round($materias->avg('creditos'), 1) }}</h2>
                        <small>Prom. Créditos</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Botón crear materia -->
    <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-up">
        <h4 class="mb-0">Mis Materias</h4>
        <a href="{{ route('materias.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nueva Materia
        </a>
    </div>

    <!-- Grid de materias -->
    <div class="row g-4">
        @forelse($materias as $materia)
            <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                <div class="card h-100 materia-card" style="border-top: 4px solid {{ $materia->color }}">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="materia-icon" style="background: {{ $materia->color }}20; color: {{ $materia->color }}">
                                <i class="bi {{ $materia->icono }} fs-3"></i>
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-link text-dark p-0" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('materias.edit', $materia) }}">
                                            <i class="bi bi-pencil me-2"></i>Editar
                                        </a>
                                    </li>
                                    <li>
                                        <form action="{{ route('materias.destroy', $materia) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger" onclick="return confirm('¿Eliminar materia?')">
                                                <i class="bi bi-trash me-2"></i>Eliminar
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <h5 class="card-title mb-1">{{ $materia->nombre }}</h5>
                        @if($materia->codigo)
                            <small class="text-muted">{{ $materia->codigo }}</small>
                        @endif

                        @if($materia->descripcion)
                            <p class="card-text small text-muted mt-2">{{ Str::limit($materia->descripcion, 60) }}</p>
                        @endif

                        <div class="mt-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span><i class="bi bi-tasks"></i> Progreso</span>
                                <span class="fw-bold">{{ $materia->progreso }}%</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar" style="width: {{ $materia->progreso }}%; background: {{ $materia->color }}"></div>
                            </div>
                        </div>

                        <div class="mt-3 pt-3 border-top d-flex justify-content-between text-muted small">
                            <span><i class="bi bi-journal"></i> {{ $materia->tareas->count() }} tareas</span>
                            @if($materia->creditos > 0)
                                <span><i class="bi bi-star"></i> {{ $materia->creditos }} créditos</span>
                            @endif
                        </div>

                        @if($materia->profesor)
                            <div class="mt-2 small text-muted">
                                <i class="bi bi-person"></i> {{ $materia->profesor }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card text-center py-5" data-aos="fade-up">
                    <div class="card-body">
                        <i class="bi bi-book display-1 text-muted mb-3"></i>
                        <h3>No hay materias registradas</h3>
                        <p class="text-muted mb-4">Comienza organizando tus materias académicas</p>
                        <a href="{{ route('materias.create') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-plus-circle"></i> Crear Primera Materia
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Calendario de materias -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card" data-aos="fade-up">
                <div class="card-header">
                    <i class="bi bi-calendar-week"></i>
                    Horario de Clases
                </div>
                <div class="card-body">
                    <div id="materias-calendario"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .materia-card {
            transition: all 0.3s;
        }
        .materia-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 30px -10px rgba(0,0,0,0.2);
        }
        .materia-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('materias-calendario');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'timeGridWeek',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'timeGridWeek,timeGridDay'
                },
                locale: 'es',
                slotMinTime: '07:00',
                slotMaxTime: '22:00',
                allDaySlot: false,
                events: [
                    @foreach($materias as $materia)
                        @if($materia->horario)
                        {!! json_encode([
                            'title' => $materia->nombre,
                            'daysOfWeek' => [explode(',', $materia->horario)[0] ?? 1],
                            'startTime' => explode('-', $materia->horario)[1] ?? '08:00',
                            'endTime' => explode('-', $materia->horario)[2] ?? '10:00',
                            'color' => $materia->color,
                            'textColor' => 'white'
                        ]) !!},
                    @endif
                    @endforeach
                ]
            });
            calendar.render();
        });
    </script>
@endpush
