@extends('layouts.app')

@section('title', 'Recordatorios')
@section('page-title', 'Centro de Recordatorios')

@section('content')
    <!-- Estadísticas de Recordatorios -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50">Recordatorios Activos</h6>
                            <h3 class="text-white mb-0">{{ $estadisticas['activos'] }}</h3>
                        </div>
                        <i class="bi bi-bell-fill fs-1 text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50">Próximos (3 días)</h6>
                            <h3 class="text-white mb-0">{{ $estadisticas['proximos'] }}</h3>
                        </div>
                        <i class="bi bi-alarm fs-1 text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50">Por Materia</h6>
                            <h3 class="text-white mb-0">{{ $estadisticas['por_materia']->count() }}</h3>
                        </div>
                        <i class="bi bi-book fs-1 text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50">Vencidos</h6>
                            <h3 class="text-white mb-0">{{ $estadisticas['vencidos'] }}</h3>
                        </div>
                        <i class="bi bi-exclamation-triangle fs-1 text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Configuración General -->
        <div class="col-md-5">
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-gear me-2 text-primary"></i>
                        Configuración General
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('recordatorios.update') }}" method="POST">
                        @csrf

                        <!-- Tiempo de antelación -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">⏰ Recordar con:</label>
                            <div class="row g-2">
                                <div class="col-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="tiempo_antelacion" id="ant1" value="1" checked>
                                        <label class="form-check-label" for="ant1">1 día</label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="tiempo_antelacion" id="ant2" value="2">
                                        <label class="form-check-label" for="ant2">2 días</label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="tiempo_antelacion" id="ant3" value="3">
                                        <label class="form-check-label" for="ant3">3 días</label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="tiempo_antelacion" id="ant5" value="5">
                                        <label class="form-check-label" for="ant5">5 días</label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="tiempo_antelacion" id="ant7" value="7">
                                        <label class="form-check-label" for="ant7">1 semana</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Hora del recordatorio -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">🕐 Hora del recordatorio:</label>
                            <input type="time" class="form-control" name="hora_recordatorio" value="09:00">
                            <small class="text-muted">Hora a la que recibirás las notificaciones</small>
                        </div>

                        <!-- Días de la semana -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">📅 Días para recordatorios:</label>
                            <div class="d-flex gap-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="dias_semana[]" value="L" id="diaL" checked>
                                    <label class="form-check-label" for="diaL">L</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="dias_semana[]" value="M" id="diaM" checked>
                                    <label class="form-check-label" for="diaM">M</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="dias_semana[]" value="X" id="diaX" checked>
                                    <label class="form-check-label" for="diaX">X</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="dias_semana[]" value="J" id="diaJ" checked>
                                    <label class="form-check-label" for="diaJ">J</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="dias_semana[]" value="V" id="diaV" checked>
                                    <label class="form-check-label" for="diaV">V</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="dias_semana[]" value="S" id="diaS">
                                    <label class="form-check-label" for="diaS">S</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="dias_semana[]" value="D" id="diaD">
                                    <label class="form-check-label" for="diaD">D</label>
                                </div>
                            </div>
                        </div>

                        <!-- Métodos de notificación -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">📱 Métodos de notificación:</label>
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" id="notificacion_email" name="notificacion_email" checked>
                                <label class="form-check-label" for="notificacion_email">
                                    <i class="bi bi-envelope me-1"></i> Notificaciones por Email
                                </label>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="notificacion_push" name="notificacion_push">
                                <label class="form-check-label" for="notificacion_push">
                                    <i class="bi bi-phone me-1"></i> Notificaciones Push (próximamente)
                                </label>
                            </div>
                        </div>

                        <!-- Frecuencia de resumen -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">📧 Resumen semanal:</label>
                            <select class="form-select" name="resumen_semanal">
                                <option value="diario">Diario</option>
                                <option value="lunes" selected>Cada lunes</option>
                                <option value="viernes">Cada viernes</option>
                                <option value="nunca">No enviar resumen</option>
                            </select>
                        </div>

                        <!-- Botón guardar (simulado) -->
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-circle"></i> Guardar Configuración (Simulado)
                        </button>
                    </form>
                </div>
            </div>

            <!-- Recordatorio Rápido -->
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-lightning-charge me-2 text-warning"></i>
                        Recordatorio Rápido
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('recordatorios.programar-rapido') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Seleccionar tarea:</label>
                            <select class="form-select" name="tarea_id" required>
                                <option value="">Elige una tarea...</option>
                                @foreach($tareasConRecordatorio as $tarea)
                                    <option value="{{ $tarea->id }}">
                                        {{ $tarea->materia }} - {{ $tarea->fecha_entrega->format('d/m/Y') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Fecha del recordatorio:</label>
                            <input type="date" class="form-control" name="fecha_recordatorio"
                                   min="{{ now()->format('Y-m-d') }}"
                                   value="{{ now()->addDays(1)->format('Y-m-d') }}" required>
                        </div>
                        <button type="submit" class="btn btn-warning w-100">
                            <i class="bi bi-alarm"></i> Programar Recordatorio Rápido
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Lista de Recordatorios Activos -->
        <div class="col-md-7">
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-bell-fill me-2 text-primary"></i>
                        Recordatorios Activos
                    </h5>
                    <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#activarMasivo">
                        <i class="bi bi-plus-circle"></i> Activación masiva
                    </button>
                </div>

                <!-- Activación masiva (colapsable) -->
                <div class="collapse" id="activarMasivo">
                    <div class="card-body bg-light">
                        <form action="{{ route('recordatorios.activar-masivo') }}" method="POST">
                            @csrf
                            <h6 class="mb-3">Selecciona las tareas para activar recordatorios:</h6>
                            <div class="row g-3">
                                @foreach(\App\Models\Tarea::where('recordatorio_activo', false)->limit(5)->get() as $tarea)
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="tareas[]" value="{{ $tarea->id }}" id="tarea{{ $tarea->id }}">
                                            <label class="form-check-label" for="tarea{{ $tarea->id }}">
                                                {{ $tarea->materia }} - {{ $tarea->fecha_entrega->format('d/m') }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">
                                <i class="bi bi-bell"></i> Activar seleccionados
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card-body p-0">
                    @if($tareasConRecordatorio->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                <tr>
                                    <th>Materia</th>
                                    <th>Fecha Entrega</th>
                                    <th>Estado</th>
                                    <th>Días Restantes</th>
                                    <th>Acciones</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($tareasConRecordatorio as $tarea)
                                    <tr>
                                        <td>
                                            <strong>{{ $tarea->materia }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                <i class="bi bi-calendar3 me-1"></i>
                                                {{ $tarea->fecha_entrega->format('d/m/Y') }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $tarea->estado_color }}">
                                                <i class="bi {{ $tarea->estado_icono }} me-1"></i>
                                                {{ ucfirst($tarea->estado) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($tarea->dias_restantes > 0)
                                                <span class="badge bg-success">
                                                    <i class="bi bi-clock"></i> {{ $tarea->dias_restantes }} días
                                                </span>
                                            @elseif($tarea->dias_restantes == 0)
                                                <span class="badge bg-warning">
                                                    <i class="bi bi-alarm"></i> ¡Hoy!
                                                </span>
                                            @else
                                                <span class="badge bg-danger">
                                                    <i class="bi bi-exclamation-circle"></i> Vencida
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('tareas.toggle-recordatorio', $tarea) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        data-bs-toggle="tooltip" title="Desactivar recordatorio">
                                                    <i class="bi bi-bell-slash"></i>
                                                </button>
                                            </form>
                                            <a href="{{ route('tareas.show', $tarea) }}" class="btn btn-sm btn-outline-info">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-bell-slash fs-1 text-muted"></i>
                            <h5 class="mt-3">No hay recordatorios activos</h5>
                            <p class="text-muted">Activa recordatorios para tus tareas importantes</p>
                            <a href="{{ route('tareas.index') }}" class="btn btn-primary">
                                <i class="bi bi-list-task"></i> Ver tareas
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Historial de notificaciones (simulado) -->
            <div class="card mt-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history me-2 text-info"></i>
                        Últimas Notificaciones Enviadas (Simulación)
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="bi bi-envelope-check text-success me-2"></i>
                                <strong>Matemáticas</strong> - Examen final
                            </div>
                            <small class="text-muted">Hace 2 horas</small>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="bi bi-envelope-check text-success me-2"></i>
                                <strong>Español</strong> - Entrega de ensayo
                            </div>
                            <small class="text-muted">Ayer</small>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center bg-light">
                            <div>
                                <i class="bi bi-envelope-exclamation text-warning me-2"></i>
                                <strong>Ciencias</strong> - Recordatorio para mañana
                            </div>
                            <small class="text-muted">Programado</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal informativo (opcional) -->
    <div class="modal fade" id="infoModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-info-circle me-2"></i>
                        Modo Simulación
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Esta es una <strong>interfaz de simulación</strong> para la configuración de recordatorios.</p>
                    <p>Las funcionalidades que verás aquí son solo visuales y no envían correos reales ni guardan configuraciones en la base de datos.</p>
                    <p class="mb-0">En una versión futura se implementará:</p>
                    <ul class="mt-2">
                        <li>✅ Envío real de correos electrónicos</li>
                        <li>✅ Colas (Queues) para procesamiento</li>
                        <li>✅ Integración con AWS SES</li>
                        <li>✅ Recordatorios push en tiempo real</li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Entendido</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Botón flotante de información -->
    <button class="btn btn-primary rounded-circle position-fixed bottom-0 end-0 m-4 shadow"
            data-bs-toggle="modal" data-bs-target="#infoModal"
            style="width: 60px; height: 60px;">
        <i class="bi bi-question-lg fs-3"></i>
    </button>
@endsection

@push('scripts')
    <script>
        // Mostrar modal informativo automáticamente la primera vez
        if (!localStorage.getItem('recordatoriosVisto')) {
            var infoModal = new bootstrap.Modal(document.getElementById('infoModal'));
            infoModal.show();
            localStorage.setItem('recordatoriosVisto', 'true');
        }

        // Simular guardado con animación
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const btn = this.querySelector('button[type="submit"]');
                if (btn && !btn.disabled) {
                    btn.disabled = true;
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Procesando...';

                    // Re-habilitar después de 2 segundos (simulación)
                    setTimeout(() => {
                        btn.disabled = false;
                        btn.innerHTML = btn.dataset.originalText || btn.innerHTML;
                    }, 2000);
                }
            });
        });

        // Tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        // Vista previa de configuración
        document.querySelectorAll('input, select').forEach(input => {
            input.addEventListener('change', function() {
                console.log('Configuración cambiada (simulación):', this.name, this.value);
            });
        });
    </script>
@endpush
