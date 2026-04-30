<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Control</title>

  
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: bold;
            color: #1a1a1a;
        }
        .nav-link.active {
            font-weight: 600;
            color: #0d6efd !important;
        }
        .card-stats {
            transition: transform 0.2s ease;
        }
        .card-stats:hover {
            transform: scale(1.02);
        }
    </style>
</head>
<body>

 
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4">
        <a class="navbar-brand" href="#">Burguezza</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a href="{{ route('categoria.index') }}" class="nav-link {{ request()->routeIs('categoria.index') ? 'active' : '' }}">
                        Categoría
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('ingrediente.index') }}" class="nav-link {{ request()->routeIs('ingrediente.index') ? 'active' : '' }}">
                        Ingrediente
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('menu.index') }}" class="nav-link {{ request()->routeIs('menu.index') ? 'active' : '' }}">
                        Menú
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        Usuario
                    </a>
                </li>
            </ul>

          
            <div class="dropdown">
                <button class="btn btn-outline-dark dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    {{ Auth::user()->name }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Perfil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item text-danger" type="submit">Cerrar sesión</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

 
    <div class="container py-5">

     
        <div class="text-center mb-5">
            <h2 class="fw-bold">Bienvenido, {{ Auth::user()->name }}</h2>
            <p class="text-muted">Este es tu panel principal para gestionar el sistema.</p>
        </div>

      
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card card-stats text-white bg-primary shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title">Categorías</h5>
                                <h3 class="fw-bold">12</h3> {{-- Puedes pasar datos reales desde el controlador --}}
                            </div>
                            <i class="bi bi-folder-fill display-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-stats text-white bg-success shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title">Ingredientes</h5>
                                <h3 class="fw-bold">34</h3>
                            </div>
                            <i class="bi bi-egg-fried display-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-stats text-white bg-warning shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title">Platillos</h5>
                                <h3 class="fw-bold">20</h3>
                            </div>
                            <i class="bi bi-basket-fill display-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
