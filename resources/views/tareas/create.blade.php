@extends('layouts.dashboard')

@section('title', 'Nueva Tarea')
@section('page-title', 'Crear Nueva Tarea')

@section('content')
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-plus-circle me-2 text-primary"></i>
                        Crear Nueva Tarea
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('tareas.store') }}" method="POST" id="formTarea">
                        @csrf

                        <div class="row g-4">
                            <!-- Materia -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-book me-2 text-primary"></i>Materia <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('materia_id') is-invalid @enderror"
                                        name="materia_id" id="materiaSelect" required>
                                    <option value="">Seleccionar materia</option>
                                    @foreach($materias as $materia)
                                        <option value="{{ $materia->id }}"
                                                data-color="{{ $materia->color }}"
                                            {{ old('materia_id') == $materia->id ? 'selected' : '' }}>
                                            {{ $materia->nombre }}
                                            @if($materia->codigo) ({{ $materia->codigo }}) @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('materia_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <!-- Preview de materia seleccionada -->
                                <div id="materiaPreview" class="mt-2" style="display: none;">
                                <span class="badge bg-primary bg-opacity-10 text-primary p-2">
                                    <i class="bi bi-book me-1"></i>
                                    <span id="previewNombre"></span>
                                </span>
                                </div>
                            </div>

                            <!-- Fecha de Entrega -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-calendar me-2 text-primary"></i>Fecha de Entrega <span class="text-danger">*</span>
                                </label>
                                <input type="date"
                                       class="form-control @error('fecha_entrega') is-invalid @enderror"
                                       name="fecha_entrega"
                                       value="{{ old('fecha_entrega', now()->addDays(7)->format('Y-m-d')) }}"
                                       min="{{ now()->format('Y-m-d') }}"
                                       required>
                                @error('fecha_entrega')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Recordatorio -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-bell me-2 text-primary"></i>Recordatorio
                                </label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox"
                                           name="recordatorio_activo" id="recordatorio" value="1"
                                        {{ old('recordatorio_activo') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="recordatorio">
                                        Activar notificación
                                    </label>
                                </div>
                            </div>

                            <!-- Descripción -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-text-paragraph me-2 text-primary"></i>Descripción <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control @error('descripcion') is-invalid @enderror"
                                          name="descripcion"
                                          rows="5"
                                          placeholder="Describe los detalles de la tarea..."
                                          required>{{ old('descripcion') }}</textarea>
                                @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="d-flex justify-content-between mt-2">
                                    <small class="text-muted">Máximo 500 caracteres</small>
                                    <small class="text-muted" id="charCount">0/500</small>
                                </div>
                                <div class="progress" style="height: 3px;">
                                    <div class="progress-bar" id="descripcionProgress" style="width: 0%"></div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Botones -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('tareas.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary" id="btnGuardar">
                                <i class="bi bi-check-circle me-2"></i>Guardar Tarea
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
        // Preview de materia seleccionada
        document.getElementById('materiaSelect').addEventListener('change', function() {
            const preview = document.getElementById('materiaPreview');
            const previewNombre = document.getElementById('previewNombre');

            if (this.value) {
                const option = this.options[this.selectedIndex];
                previewNombre.textContent = option.text.split('(')[0].trim();
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
            }
        });

        // Contador de caracteres
        const descripcion = document.getElementById('descripcion');
        const charCount = document.getElementById('charCount');
        const progressBar = document.getElementById('descripcionProgress');

        descripcion.addEventListener('input', function() {
            const length = this.value.length;
            const percentage = (length / 500) * 100;

            charCount.textContent = `${length}/500`;
            progressBar.style.width = percentage + '%';

            if (percentage > 90) {
                progressBar.classList.add('bg-danger');
            } else {
                progressBar.classList.remove('bg-danger');
            }
        });

        // Fecha mínima hoy
        const today = new Date().toISOString().split('T')[0];
        document.querySelector('[name="fecha_entrega"]').setAttribute('min', today);
    </script>
@endpush
