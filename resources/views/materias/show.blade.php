@extends('layouts.dashboard')

@section('title', $materia->nombre)
@section('page-title', $materia->nombre)

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card" data-aos="fade-up">
                <div class="card-header">
                    <i class="bi bi-info-circle"></i>
                    Detalles de la Materia
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Código:</strong> {{ $materia->codigo ?? 'N/A' }}</p>
                            <p><strong>Profesor:</strong> {{ $materia->profesor ?? 'N/A' }}</p>
                            <p><strong>Créditos:</strong> {{ $materia->creditos }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Aula:</strong> {{ $materia->aula ?? 'N/A' }}</p>
                            <p><strong>Horario:</strong> {{ $materia->horario ?? 'N/A' }}</p>
                            <p><strong>Descripción:</strong> {{ $materia->descripcion ?? 'Sin descripción' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card" data-aos="fade-up" data-aos-delay="100">
                <div class="card-header">
                    <i class="bi bi-bar-chart"></i>
                    Estadísticas
                </div>
                <div class="card-body text-center">
                    <div class="display-1 fw-bold" style="color: {{ $materia->color }}">{{ $materia->progreso }}%</div>
                    <p>Progreso general</p>

                    <hr>

                    <div class="d-flex justify-content-around mt-3">
                        <div>
                            <h5>{{ $materia->tareas->count() }}</h5>
                            <small class="text-muted">Total tareas</small>
                        </div>
                        <div>
                            <h5>{{ $materia->tareas->where('estado', 'completada')->count() }}</h5>
                            <small class="text-muted">Completadas</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
