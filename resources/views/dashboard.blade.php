<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Livewire + Bootstrap</title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold"><i class="bi bi-speedometer2 me-2"></i> Panel de Control</h2>
            <span class="text-muted">Bienvenido, Usuario</span>
        </div>

        <!-- Tarjetas principales -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <i class="bi bi-file-earmark-text text-primary" style="font-size: 2rem;"></i>
                        <h5 class="mt-3 fw-bold">Posts</h5>
                        <p class="text-muted">Gestión de publicaciones con categorías y etiquetas.</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">Ir a Posts</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <i class="bi bi-folder-fill text-success" style="font-size: 2rem;"></i>
                        <h5 class="mt-3 fw-bold">Categorías</h5>
                        <p class="text-muted">Crea y organiza categorías para tus posts.</p>
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-success btn-sm">Crear Categorías</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <i class="bi bi-tags-fill text-warning" style="font-size: 2rem;"></i>
                        <h5 class="mt-3 fw-bold">Tags</h5>
                        <p class="text-muted">Etiquetas para clasificar mejor el contenido.</p>
                        <a href="#" class="btn btn-outline-warning btn-sm">Ir a Tags</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección de estadísticas -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-graph-up-arrow me-2"></i> Estadísticas rápidas</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4">
                        <h3 class="fw-bold text-primary">12</h3>
                        <p class="text-muted mb-0">Posts publicados</p>
                    </div>
                    <div class="col-md-4">
                        <h3 class="fw-bold text-success">5</h3>
                        <p class="text-muted mb-0">Categorías creadas</p>
                    </div>
                    <div class="col-md-4">
                        <h3 class="fw-bold text-warning">8</h3>
                        <p class="text-muted mb-0">Tags activos</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (para componentes interactivos como modales o dropdowns) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
