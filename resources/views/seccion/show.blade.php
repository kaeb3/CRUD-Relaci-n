@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Sección: {{ $seccion->seccion }} | Aula: {{ $seccion->aula }}</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <h4>Alumnos inscritos:</h4>
    <ul>
        @forelse($seccion->alumnos as $alumno)
            <li>{{ $alumno->nombre }}</li>
        @empty
            <li>No hay alumnos inscritos aún.</li>
        @endforelse
    </ul>

    <h4 class="mt-4">Inscribir nuevo alumno:</h4>
    <form action="{{ route('secciones.inscribir', $seccion->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="alumno_id" class="form-label">Selecciona un Alumno</label>
            <select name="alumno_id" id="alumno_id" class="form-control @error('alumno_id') is-invalid @enderror">
                <option value="">-- Selecciona un alumno --</option>
                @foreach(\App\Models\Alumno::all() as $alumno)
                    <option value="{{ $alumno->id }}">{{ $alumno->nombre }}</option>
                @endforeach
            </select>
            @error('alumno_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-coquette">Inscribir Alumno</button>
    </form>
</div>
@endsection
