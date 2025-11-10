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
            <span class="text-muted">Bienvenido, {{ Auth::user()->name ?? 'Usuario' }}</span>
        </div>

        <!-- Tarjetas principales -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <i class="bi bi-file-earmark-text text-primary" style="font-size: 2rem;"></i>
                        <h5 class="mt-3 fw-bold">Posts</h5>
                        <p class="text-muted">Gestión de publicaciones con categorías y etiquetas.</p>
                        <a href="{{ route('posts.index') }}" class="btn btn-outline-primary btn-sm">Ir a Posts</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <i class="bi bi-folder-fill text-success" style="font-size: 2rem;"></i>
                        <h5 class="mt-3 fw-bold">Categorías</h5>
                        <p class="text-muted">Crea y organiza categorías para tus posts.</p>
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-success btn-sm">Ir a Categorías</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <i class="bi bi-tags-fill text-warning" style="font-size: 2rem;"></i>
                        <h5 class="mt-3 fw-bold">Tags</h5>
                        <p class="text-muted">Etiquetas para clasificar mejor el contenido.</p>
                        <a href="{{ route('tags.index') }}" class="btn btn-outline-warning btn-sm">Ir a Tags</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección de estadísticas -->
        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-graph-up-arrow me-2"></i> Estadísticas rápidas</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4">
                        <h3 class="fw-bold text-primary">{{ $contadorPosts }}</h3>
                        <p class="text-muted mb-0">Posts publicados</p>
                    </div>

                    <div class="col-md-4">
                        <h3 class="fw-bold text-success">{{ $contadorCategories }}</h3>
                        <p class="text-muted mb-0">Categorías creadas</p>
                    </div>

                    <div class="col-md-4">
                        <h3 class="fw-bold text-warning">{{ $contadorTags }}</h3>
                        <p class="text-muted mb-0">Tags activos</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 📰 Sección de posts recientes -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-newspaper me-2"></i> Últimos Posts</h5>
                <a href="{{ route('posts.index') }}" class="text-decoration-none small text-primary">Ver todos</a>
            </div>

            <div class="card-body">
                @if ($posts->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach ($posts->take(5) as $post)
                            <div class="list-group-item py-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold mb-1">{{ $post->title }}</h6>
                                    <small class="text-muted">
                                        <i class="bi bi-person-circle"></i> {{ $post->user->name ?? 'Anónimo' }} •
                                        <i class="bi bi-folder2"></i> {{ $post->category->name ?? 'Sin categoría' }} •
                                        <i class="bi bi-calendar3"></i> {{ $post->created_at->diffForHumans() }}
                                    </small>
                                </div>
                                   {{-- <a href="{{ route('posts.show', $post->id) }}" class="btn btn-sm btn-outline-secondary"></a> --}}
                                <a href="#" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center mb-0">No hay publicaciones recientes.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
