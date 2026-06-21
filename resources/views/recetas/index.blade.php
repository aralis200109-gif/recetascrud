@extends('layout')

@section('title', 'Lista de Recetas')

@section('content')

<style>
    .neobrutal-card,
    .table,
    .form-control,
    .form-select,
    .btn,
    .badge-type,
    .alert {
        border: 3px solid var(--border) !important;
        border-radius: 0 !important;
    }

    .neobrutal-card {
        background: var(--surface);
        box-shadow: 8px 8px 0 var(--border);
    }

    .btn {
        background: var(--surface-dark);
        color: #111 !important;
        box-shadow: 6px 6px 0 var(--border);
    }

    .btn-primary {
        background: var(--primary);
        color: #fff !important;
    }

    .btn-success {
        background: var(--success);
        color: #fff !important;
    }

    .btn-danger {
        background: var(--danger);
        color: #fff !important;
    }

    .btn-warning {
        background: #f59e0b;
        color: #111 !important;
    }

    .btn-outline-secondary,
    .btn-outline-secondary:hover {
        background: #fff;
        color: #111 !important;
        border-color: var(--border) !important;
    }

    .form-control,
    .form-select {
        background: #fff;
        border-color: var(--border);
        box-shadow: none;
    }

    .badge-type {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.4rem 0.75rem;
        background: #e7e0d6;
        font-weight: 700;
        color: #111;
        border: 3px solid var(--border);
    }

    .filter-label {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.65rem 1rem;
        background: #fff;
        margin-right: 0.75rem;
        margin-bottom: 0.75rem;
        cursor: pointer;
        border: 3px solid var(--border);
        user-select: none;
    }

    .filter-label input {
        accent-color: var(--primary);
    }

    @media (max-width: 767px) {
        .filter-label {
            width: 100%;
            justify-content: space-between;
            margin-right: 0;
        }

        .filter-label input {
            flex-shrink: 0;
        }

        .neobrutal-card .row > .col-md-6 {
            width: 100%;
        }

        .d-flex.flex-column .btn {
            width: 100%;
        }
    }
</style>

<div class="mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h2>🍲 Lista de Recetas</h2>
            <p class="mb-0 text-muted">Busca, filtra y administra recetas con estilo neobrutalista.</p>
        </div>
        <a href="{{ route('recetas.create') }}" class="btn btn-success">➕ Nueva Receta</a>
    </div>

    <div class="neobrutal-card p-4 mb-4">
        <form id="filterForm" method="GET" action="{{ route('recetas.index') }}">
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label for="searchInput" class="form-label">Buscar receta</label>
                    <input id="searchInput" type="text" name="search" class="form-control" placeholder="Por nombre o descripción..." value="{{ $search ?? '' }}">
                </div>
                <div class="col-md-3">
                    <label for="createdDate" class="form-label">Fecha de creación</label>
                    <input id="createdDate" type="date" name="created_date" class="form-control" value="{{ $createdDate ?? now()->format('Y-m-d') }}">
                </div>
                <div class="col-md-2 d-flex flex-column flex-sm-row align-items-stretch align-items-sm-end gap-2">
                    <a href="{{ route('recetas.index') }}" class="btn btn-outline-secondary w-100">Limpiar</a>
                </div>
            </div>

            <div>
                <h3 class="h5 mb-3">Filtro combinado por tipos</h3>
                <div class="d-flex flex-wrap align-items-center">
                    @foreach($tipos as $tipo)
                        @php
                            $emoji = match($tipo->nombre) {
                                'Postres' => '🧁',
                                'Comida rápida' => '🍔',
                                'Ensaladas' => '🥗',
                                'Sopas' => '🥘',
                                'Bebidas' => '🥤',
                                'Carnes' => '🍗',
                                'Pastas' => '🍝',
                                'Desayunos' => '🍳',
                                'Vegetarianas' => '🥬',
                                'Aperitivos' => '🍟',
                                'Panadería' => '🥖',
                                'Comida saludable' => '🥑',
                                default => '🍴',
                            };
                        @endphp
                        <label class="filter-label">
                            <input type="checkbox" name="tipos[]" value="{{ $tipo->id }}" {{ in_array($tipo->id, $selectedTipos ?? []) ? 'checked' : '' }}>
                            {{ $emoji }} {{ $tipo->nombre }}
                        </label>
                    @endforeach
                </div>
                <div class="mt-2">
                    <a href="{{ route('recetas.index') }}" class="btn btn-outline-secondary btn-sm ms-2">Limpiar</a>
                </div>
            </div>
        </form>
    </div>

    <div class="neobrutal-card p-3">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Tipo</th>
                    <th width="220">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @forelse($recetas as $receta)
                    <tr>
                        <td>{{ $receta->id }}</td>
                        <td>{{ $receta->nombre }}</td>
                        <td>{{ $receta->descripcion }}</td>
                        <td>
                            {{ $receta->tipo->nombre ?? 'Sin tipo' }}
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('recetas.edit', $receta->id) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                                <form id="delete-form-{{ $receta->id }}" action="{{ route('recetas.destroy', $receta->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete('delete-form-{{ $receta->id }}', '{{ addslashes($receta->nombre) }}')">🗑️ Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No hay recetas registradas 😢</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var searchInput = document.getElementById('searchInput');
        var filterForm = document.getElementById('filterForm');
        var timeout = null;

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                clearTimeout(timeout);
                timeout = setTimeout(function () {
                    filterForm.submit();
                }, 500);
            });
        }

        var createdDateInput = document.getElementById('createdDate');

        if (createdDateInput) {
            createdDateInput.addEventListener('change', function () {
                filterForm.submit();
            });
        }

        document.querySelectorAll('.filter-label input[type="checkbox"]').forEach(function (checkbox) {
            checkbox.addEventListener('change', function () {
                filterForm.submit();
            });
        });
    });

</script>

@endsection
