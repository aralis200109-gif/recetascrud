@extends('layout')

@section('title', 'Nuevo Tipo')

@section('content')

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="card-title mb-4">➕ Nuevo Tipo</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('tipos.store') }}">
            @csrf

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre del tipo</label>
                <input id="nombre" type="text" name="nombre" value="{{ old('nombre') }}" class="form-control @error('nombre') is-invalid @enderror" required>
                @error('nombre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-success">Guardar</button>
            <a href="{{ route('tipos.index') }}" class="btn btn-secondary ms-2">Volver</a>
        </form>
    </div>
</div>

@endsection
