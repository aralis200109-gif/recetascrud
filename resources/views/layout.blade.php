<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistema de Recetas')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            color-scheme: dark;
            --bg: #f5f0e4;
            --surface: #ffffff;
            --surface-dark: #e2d5c8;
            --border: #000000;
            --primary: #ff4f5a;
            --secondary: #3d85c6;
            --success: #16a34a;
            --danger: #b91c1c;
            --info: #0f766e;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--bg);
            color: #111;
            font-family: Inter, system-ui, sans-serif;
        }

        .navbar,
        .card,
        .table,
        .form-control,
        .form-select,
        .btn,
        .list-group-item,
        .alert {
            border: 3px solid var(--border) !important;
            border-radius: 0 !important;
        }

        .navbar {
            background: #111111 !important;
        }

        .navbar-brand,
        .nav-link {
            color: #f8f7f3 !important;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .nav-link.active,
        .nav-link:hover {
            color: var(--primary) !important;
        }

        .container {
            max-width: 1120px;
        }

        .card,
        .card-body,
        .table-responsive {
            background: var(--surface);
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

        .btn-secondary,
        .btn-outline-secondary {
            background: #d8d2c1;
            color: #111 !important;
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
            gap: .4rem;
            padding: .45rem .75rem;
            border: 3px solid var(--border);
            border-radius: 0;
            background: #e7e0d6;
            font-weight: 700;
        }

        .filter-label {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            margin-right: 1rem;
            margin-bottom: .75rem;
            padding: .65rem 1rem;
            background: #fff;
            border: 3px solid var(--border);
            cursor: pointer;
            user-select: none;
        }

        .filter-label input {
            margin: 0;
            accent-color: var(--primary);
        }

        .alert-with-progress {
            position: relative;
            overflow: hidden;
        }

        .alert-with-progress .progress {
            height: 4px;
            margin: 0;
            background: rgba(0, 0, 0, .08);
        }

        .alert-with-progress .progress-bar {
            width: 100%;
            animation: progressLifetime linear forwards;
        }

        @keyframes progressLifetime {
            from { width: 100%; }
            to { width: 0%; }
        }
    </style>
</head>

<body class="bg-light">

<div class="card shadow-sm mb-4">
    <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
        <div>
            <span class="fs-5 fw-bold">🍽 Sistema Recetas</span>
        </div>
        <div class="btn-group" role="group" aria-label="Navegación principal">
            <a class="btn btn-primary btn-sm {{ request()->routeIs('recetas.*') ? 'active' : '' }}" href="{{ route('recetas.index') }}">Recetas</a>
            <a class="btn btn-secondary btn-sm {{ request()->routeIs('tipos.*') ? 'active' : '' }}" href="{{ route('tipos.index') }}">Tipos</a>
        </div>
    </div>
</div>

<div class="container py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show alert-with-progress" role="alert" data-lifetime="7000">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            <div class="progress mt-3">
                <div class="progress-bar bg-white" role="progressbar"></div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show alert-with-progress" role="alert" data-lifetime="7000">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            <div class="progress mt-3">
                <div class="progress-bar bg-white" role="progressbar"></div>
            </div>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(formOrId, itemName = 'este elemento') {
        var form = typeof formOrId === 'string' ? document.getElementById(formOrId) : formOrId;
        if (!form || form.tagName !== 'FORM') {
            console.warn('No se encontró el formulario de eliminación', formOrId);
            return false;
        }

        Swal.fire({
            title: '¿Eliminar?',
            text: '¿Estás seguro de que deseas eliminar ' + itemName + '? Esta acción no se puede deshacer.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b91c1c',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            customClass: {
                popup: 'swal-neobrutalism',
                confirmButton: 'swal-btn-confirm',
                cancelButton: 'swal-btn-cancel'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
        return false;
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Alertas con barra de progreso
        document.querySelectorAll('.alert-with-progress').forEach(function (alert) {
            var lifetime = Number(alert.dataset.lifetime || 6000);
            var bar = alert.querySelector('.progress-bar');
            if (bar) {
                bar.style.animationDuration = lifetime + 'ms';
            }
            setTimeout(function () {
                alert.classList.add('fade');
                setTimeout(function () {
                    alert.remove();
                }, 300);
            }, lifetime);
        });
    });
</script>
<style>
    .swal-neobrutalism {
        border: 3px solid #000 !important;
        border-radius: 0 !important;
        box-shadow: 8px 8px 0 rgba(0,0,0,0.15) !important;
    }

    .swal-neobrutalism .swal2-title {
        font-weight: 700 !important;
        color: #111 !important;
    }

    .swal-neobrutalism .swal2-html-container {
        color: #333 !important;
    }

    .swal-btn-confirm,
    .swal-btn-cancel {
        border: 3px solid #000 !important;
        border-radius: 0 !important;
        font-weight: 700 !important;
        padding: 10px 20px !important;
    }

    .swal-btn-confirm {
        background: #b91c1c !important;
        color: #fff !important;
    }

    .swal-btn-cancel {
        background: #d8d2c1 !important;
        color: #111 !important;
    }
</style>
</body>
</html>
