@extends('layouts.dashboard')

@section('title', 'Editar Materia')
@section('page-title', 'Editar Materia: ' . $materia->nombre)

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card" data-aos="fade-up">
                <div class="card-header">
                    <i class="bi bi-pencil"></i>
                    Editar Materia
                </div>
                <div class="card-body">
                    <form action="{{ route('materias.update', $materia) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label">Nombre de la materia *</label>
                                <input type="text" name="nombre" class="form-control" value="{{ $materia->nombre }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Código</label>
                                <input type="text" name="codigo" class="form-control" value="{{ $materia->codigo }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Profesor</label>
                                <input type="text" name="profesor" class="form-control" value="{{ $materia->profesor }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Créditos</label>
                                <input type="number" name="creditos" class="form-control" value="{{ $materia->creditos }}" min="0" max="20">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Color</label>
                                <select name="color" class="form-select">
                                    @foreach($colores as $codigo => $nombre)
                                        <option value="{{ $codigo }}" {{ $materia->color == $codigo ? 'selected' : '' }} style="background: {{ $codigo }}20;">{{ $nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Icono</label>
                                <select name="icono" class="form-select">
                                    @foreach($iconos as $codigo => $nombre)
                                        <option value="{{ $codigo }}" {{ $materia->icono == $codigo ? 'selected' : '' }}>{{ $nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Aula</label>
                                <input type="text" name="aula" class="form-control" value="{{ $materia->aula }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Horario</label>
                                <input type="text" name="horario" class="form-control" value="{{ $materia->horario }}" placeholder="L,08:00-10:00">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Descripción</label>
                                <textarea name="descripcion" rows="3" class="form-control">{{ $materia->descripcion }}</textarea>
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-end gap-2">
                            <a href="{{ route('materias.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Actualizar Materia
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
