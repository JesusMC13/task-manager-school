@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Panel de Control')

@section('content')
    <!-- Tarjetas de Estadísticas -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card primary animate-slide-in" style="animation-delay: 0.1s">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white-50 mb-1">Total Tareas</p>
                        <h3 class="text-white mb-0">{{ $totalTareas }}</h3>
                        <small class="text-white-50">
                            <i class="bi bi-arrow-up"></i> +12% vs mes anterior
                        </small>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-journal-check"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-white" style="width: 75%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card warning animate-slide-in" style="animation-delay: 0.2s">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white-50 mb-1">Pendientes</p>
                        <h3 class="text-white mb-0">{{ $tareasPendientes }}</h3>
                        <small class="text-white-50">
                            <i class="bi bi-exclamation-circle"></i> Requieren atención
                        </small>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-white" style="width: {{ $tareasPendientes > 0 ? ($tareasPendientes / $totalTareas * 100) : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card success animate-slide-in" style="animation-delay: 0.3s">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white-50 mb-1">Próximas a vencer</p>
                        <h3 class="text-white mb-0">{{ $tareasProximas }}</h3>
                        <small class="text-white-50">
                            <i class="bi bi-clock"></i> Próximos 3 días
                        </small>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-alarm"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-white" style="width: {{ $tareasProximas > 0 ? ($tareasProximas / $totalTareas * 100) : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card danger animate-slide-in" style="animation-delay: 0.4s">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white-50 mb-1">Completadas</p>
                        <h3 class="text-white mb-0">{{ $tareasCompletadas }}</h3>
                        <small class="text-white-50">
                            <i class="bi bi-check-circle"></i> Buen trabajo!
                        </small>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-white" style="width: {{ $tareasCompletadas > 0 ? ($tareasCompletadas / $totalTareas * 100) : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficas -->
    <div class="row g-4 mb-4">
        <div class="col-xl-6">
            <div class="card animate-slide-in" style="animation-delay: 0.5s">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-pie-chart me-2 text-primary"></i>
                        Tareas por Materia
                    </h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-download"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#" onclick="exportChart('materias', 'png')">PNG</a></li>
                            <li><a class="dropdown-item" href="#" onclick="exportChart('materias', 'jpg')">JPG</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="chartMaterias" height="300"></canvas>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card animate-slide-in" style="animation-delay: 0.6s">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-bar-chart me-2 text-primary"></i>
                        Estado de Tareas
                    </h5>
                    <span class="badge bg-primary">{{ $tareasPendientes + $tareasCompletadas + $tareasVencidas }} total</span>
                </div>
                <div class="card-body">
                    <canvas id="chartEstado" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Tareas Recientes y Próximas Entregas -->
    <div class="row g-4 mb-4">
        <div class="col-xl-6">
            <div class="card animate-slide-in" style="animation-delay: 0.7s">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history me-2 text-primary"></i>
                        Tareas Recientes
                    </h5>
                    <a href="{{ route('tareas.index') }}" class="btn btn-sm btn-primary">
                        Ver todas <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($tareasRecientes as $tarea)
                            <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                    <span class="badge bg-{{ $tarea->estado_color }} p-2">
                                        <i class="bi {{ $tarea->estado_icono }}"></i>
                                    </span>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">{{ $tarea->materia }}</h6>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            {{ $tarea->fecha_entrega_formateada }}
                                        </small>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center">
                                    @if($tarea->esta_vencida)
                                        <span class="badge bg-danger me-2">Vencida</span>
                                    @endif
                                    <a href="{{ route('tareas.show', $tarea) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <p class="text-muted mt-2">No hay tareas recientes</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card animate-slide-in" style="animation-delay: 0.8s">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-calendar-check me-2 text-primary"></i>
                        Próximas Entregas
                    </h5>
                    @if($proximasEntregas->count() > 0)
                        <span class="badge bg-danger pulse">{{ $proximasEntregas->count() }} urgentes</span>
                    @endif
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($proximasEntregas as $tarea)
                            <div class="list-group-item p-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <div>
                                        <h6 class="mb-1">{{ $tarea->materia }}</h6>
                                        <small class="text-muted">{{ Str::limit($tarea->descripcion, 50) }}</small>
                                    </div>
                                    <div class="text-end">
                                    <span class="badge bg-{{ $tarea->dias_restantes <= 2 ? 'danger' : 'warning' }}">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ $tarea->dias_restantes }} días
                                    </span>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="bi bi-envelope me-1"></i>
                                        {{ $tarea->email_estudiante }}
                                    </small>
                                    <div class="progress flex-grow-1 mx-3" style="height: 8px;">
                                        @php
                                            $totalDias = 7; // Asumimos semana típica
                                            $diasRestantes = $tarea->dias_restantes;
                                            $porcentaje = max(0, min(100, ($diasRestantes / $totalDias) * 100));
                                        @endphp
                                        <div class="progress-bar bg-{{ $diasRestante <= 2 ? 'danger' : 'warning' }}"
                                             style="width: {{ 100 - $porcentaje }}%"></div>
                                    </div>
                                    <a href="{{ route('tareas.completar', $tarea) }}"
                                       class="btn btn-sm btn-success"
                                       onclick="event.preventDefault(); document.getElementById('completar-{{ $tarea->id }}').submit();">
                                        <i class="bi bi-check-lg"></i>
                                    </a>
                                    <form id="completar-{{ $tarea->id }}"
                                          action="{{ route('tareas.completar', $tarea) }}"
                                          method="POST"
                                          style="display: none;">
                                        @csrf
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="bi bi-calendar-x fs-1 text-muted"></i>
                                <p class="text-muted mt-2">No hay entregas próximas</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendario y Recordatorios Rápidos -->
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card animate-slide-in" style="animation-delay: 0.9s">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-calendar-week me-2 text-primary"></i>
                        Calendario de Tareas
                    </h5>
                    <div class="btn-group">
                        <button class="btn btn-sm btn-outline-primary" onclick="cambiarVistaCalendario('dayGridMonth')">Mes</button>
                        <button class="btn btn-sm btn-outline-primary" onclick="cambiarVistaCalendario('timeGridWeek')">Semana</button>
                        <button class="btn btn-sm btn-outline-primary" onclick="cambiarVistaCalendario('timeGridDay')">Día</button>
                    </div>
                </div>
                <div class="card-body">
                    <div id="calendario"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card animate-slide-in" style="animation-delay: 1s">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-bell me-2 text-primary"></i>
                        Recordatorios Activos
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $recordatoriosActivos = $tareasRecientes->where('recordatorio_activo', true)->take(5);
                    @endphp

                    @forelse($recordatoriosActivos as $tarea)
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0">
                            <span class="badge bg-success p-2">
                                <i class="bi bi-bell-fill"></i>
                            </span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0">{{ $tarea->materia }}</h6>
                                <small class="text-muted">{{ $tarea->fecha_entrega_formateada }}</small>
                            </div>
                            <form action="{{ route('tareas.toggle-recordatorio', $tarea) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-bell-slash"></i>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="bi bi-bell-slash fs-1 text-muted"></i>
                            <p class="text-muted mt-2">No hay recordatorios activos</p>
                            <a href="{{ route('recordatorios.index') }}" class="btn btn-sm btn-primary">
                                Configurar recordatorios
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .fc-event {
            cursor: pointer;
            transition: transform 0.2s;
        }

        .fc-event:hover {
            transform: scale(1.02);
        }

        .fc-day-today {
            background: rgba(67, 97, 238, 0.05) !important;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Gráfica de Tareas por Materia
            const ctxMaterias = document.getElementById('chartMaterias').getContext('2d');
            window.chartMaterias = new Chart(ctxMaterias, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($tareasPorMateria->pluck('materia')) !!},
                    datasets: [{
                        data: {!! json_encode($tareasPorMateria->pluck('total')) !!},
                        backgroundColor: [
                            '#4361ee',
                            '#f72585',
                            '#4cc9f0',
                            '#f8961e',
                            '#52b788',
                            '#9d4edd',
                            '#4895ef',
                            '#f15bb5'
                        ],
                        borderWidth: 0,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 20
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.label || '';
                                    let value = context.raw || 0;
                                    let total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    let percentage = Math.round((value / total) * 100);
                                    return `${label}: ${value} tareas (${percentage}%)`;
                                }
                            }
                        }
                    },
                    cutout: '70%'
                }
            });

            // Gráfica de Estado de Tareas
            const ctxEstado = document.getElementById('chartEstado').getContext('2d');
            window.chartEstado = new Chart(ctxEstado, {
                type: 'bar',
                data: {
                    labels: ['Pendientes', 'Completadas', 'Vencidas'],
                    datasets: [{
                        data: [
                            {{ $tareasPorEstado['Pendientes'] }},
                            {{ $tareasPorEstado['Completadas'] }},
                            {{ $tareasPorEstado['Vencidas'] }}
                        ],
                        backgroundColor: [
                            '#f8961e',
                            '#52b788',
                            '#f72585'
                        ],
                        borderRadius: 8,
                        barPercentage: 0.6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `${context.raw} tareas`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                display: true,
                                color: 'rgba(0,0,0,0.05)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // Inicializar Calendario
            var calendarEl = document.getElementById('calendario');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                locale: 'es',
                buttonText: {
                    today: 'Hoy',
                    month: 'Mes',
                    week: 'Semana',
                    day: 'Día'
                },
                events: {!! json_encode($eventosCalendario) !!},
                eventClick: function(info) {
                    window.location.href = '/tareas/' + info.event.id;
                },
                eventDidMount: function(info) {
                    $(info.el).tooltip({
                        title: info.event.title,
                        placement: 'top',
                        trigger: 'hover',
                        container: 'body'
                    });
                },
                dayMaxEvents: true,
                weekends: true,
                height: 450
            });

            calendar.render();
            window.calendario = calendar;

            // Animaciones para las tarjetas al hacer scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = 1;
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.animate-slide-in').forEach(el => {
                el.style.opacity = 0;
                el.style.transform = 'translateY(20px)';
                observer.observe(el);
            });
        });

        // Función para cambiar vista del calendario
        function cambiarVistaCalendario(vista) {
            window.calendario.changeView(vista);
        }

        // Función para exportar gráficas
        function exportChart(tipo, formato) {
            const chart = tipo === 'materias' ? window.chartMaterias : window.chartEstado;
            const link = document.createElement('a');
            link.download = `grafica-${tipo}.${formato}`;
            link.href = chart.toBase64Image();
            link.click();
        }

        // Actualizar datos en tiempo real (simulado)
        setInterval(function() {
            // Aquí podrías hacer peticiones AJAX para actualizar datos
            console.log('Actualizando datos...');
        }, 30000); // Cada 30 segundos
    </script>
@endpush
