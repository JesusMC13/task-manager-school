@extends('layouts.app')

@section('title', 'Editar Tarea')
@section('page-title', 'Editar Tarea')

@section('content')
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-pencil-square me-2 text-primary"></i>
                        Editando: {{ $tarea->materia }}
                    </h5>
                    <span class="badge bg-{{ $tarea->estado_color }}">
                    <i class="bi {{ $tarea->estado_icono }} me-1"></i>
                    {{ ucfirst($tarea->estado) }}
                </span>
                </div>
                <div class="card-body">
                    <form action="{{ route('tareas.update', $tarea) }}" method="POST" id="formTarea">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            <!-- Materia -->
                            <div class="col-md-6">
                                <label for="materia" class="form-label">
                                    <i class="bi bi-book me-1"></i> Materia <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('materia') is-invalid @enderror"
                                        id="materia" name="materia" required>
                                    <option value="">Seleccionar materia</option>
                                    <option value="Matemáticas" {{ old('materia', $tarea->materia) == 'Matemáticas' ? 'selected' : '' }}>Matemáticas</option>
                                    <option value="Español" {{ old('materia', $tarea->materia) == 'Español' ? 'selected' : '' }}>Español</option>
                                    <option value="Ciencias" {{ old('materia', $tarea->materia) == 'Ciencias' ? 'selected' : '' }}>Ciencias</option>
                                    <option value="Historia" {{ old('materia', $tarea->materia) == 'Historia' ? 'selected' : '' }}>Historia</option>
                                    <option value="Inglés" {{ old('materia', $tarea->materia) == 'Inglés' ? 'selected' : '' }}>Inglés</option>
                                    <option value="Arte" {{ old('materia', $tarea->materia) == 'Arte' ? 'selected' : '' }}>Arte</option>
                                    <option value="Física" {{ old('materia', $tarea->materia) == 'Física' ? 'selected' : '' }}>Física</option>
                                    <option value="Química" {{ old('materia', $tarea->materia) == 'Química' ? 'selected' : '' }}>Química</option>
                                </select>
                                @error('materia')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Fecha de Entrega -->
                            <div class="col-md-6">
                                <label for="fecha_entrega" class="form-label">
                                    <i class="bi bi-calendar me-1"></i> Fecha de Entrega <span class="text-danger">*</span>
                                </label>
                                <input type="date"
                                       class="form-control @error('fecha_entrega') is-invalid @enderror"
                                       id="fecha_entrega"
                                       name="fecha_entrega"
                                       value="{{ old('fecha_entrega', $tarea->fecha_entrega->format('Y-m-d')) }}"
                                       required>
                                @error('fecha_entrega')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email Estudiante -->
                            <div class="col-md-12">
                                <label for="email_estudiante" class="form-label">
                                    <i class="bi bi-envelope me-1"></i> Email del Estudiante <span class="text-danger">*</span>
                                </label>
                                <input type="email"
                                       class="form-control @error('email_estudiante') is-invalid @enderror"
                                       id="email_estudiante"
                                       name="email_estudiante"
                                       value="{{ old('email_estudiante', $tarea->email_estudiante) }}"
                                       placeholder="ejemplo@correo.com"
                                       required>
                                @error('email_estudiante')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Descripción -->
                            <div class="col-md-12">
                                <label for="descripcion" class="form-label">
                                    <i class="bi bi-text-paragraph me-1"></i> Descripción <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control @error('descripcion') is-invalid @enderror"
                                          id="descripcion"
                                          name="descripcion"
                                          rows="4"
                                          placeholder="Describe los detalles de la tarea..."
                                          required>{{ old('descripcion', $tarea->descripcion) }}</textarea>
                                @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Máximo 500 caracteres</small>
                                <div class="progress mt-2" style="height: 3px;">
                                    <div class="progress-bar" id="descripcionProgress" style="width: {{ (strlen($tarea->descripcion) / 500) * 100 }}%"></div>
                                </div>
                            </div>

                            <!-- Estado -->
                            <div class="col-md-6">
                                <label for="estado" class="form-label">
                                    <i class="bi bi-flag me-1"></i> Estado
                                </label>
                                <select class="form-select @error('estado') is-invalid @enderror"
                                        id="estado" name="estado">
                                    <option value="pendiente" {{ old('estado', $tarea->estado) == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                    <option value="completada" {{ old('estado', $tarea->estado) == 'completada' ? 'selected' : '' }}>Completada</option>
                                    <option value="vencida" {{ old('estado', $tarea->estado) == 'vencida' ? 'selected' : '' }}>Vencida</option>
                                </select>
                                @error('estado')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Recordatorio -->
                            <div class="col-md-6">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox"
                                           id="recordatorio_activo"
                                           name="recordatorio_activo"
                                           value="1"
                                        {{ old('recordatorio_activo', $tarea->recordatorio_activo) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="recordatorio_activo">
                                        <i class="bi bi-bell me-1"></i> Recordatorio activo
                                    </label>
                                </div>
                            </div>

                            <!-- Información adicional -->
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-info-circle-fill me-2 fs-4"></i>
                                        <div>
                                            <strong>Información de la tarea:</strong><br>
                                            <small>
                                                Creada: {{ $tarea->created_at->format('d/m/Y H:i') }} |
                                                Última actualización: {{ $tarea->updated_at->format('d/m/Y H:i') }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Botones -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('tareas.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary" id="btnGuardar">
                                <i class="bi bi-check-circle"></i> Actualizar Tarea
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Contador de caracteres para descripción
        document.getElementById('descripcion').addEventListener('input', function() {
            const maxLength = 500;
            const currentLength = this.value.length;
            const percentage = (currentLength / maxLength) * 100;

            document.getElementById('descripcionProgress').style.width = percentage + '%';

            if (percentage > 90) {
                document.getElementById('descripcionProgress').classList.add('bg-danger');
            } else {
                document.getElementById('descripcionProgress').classList.remove('bg-danger');
            }
        });

        // Validación del formulario
        document.getElementById('formTarea').addEventListener('submit', function(e) {
            const btn = document.getElementById('btnGuardar');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Actualizando...';
        });
    </script>
@endpush
