<div class="container py-4">
    <h4 class="mb-3">Gestión de Posts</h4>

    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <form wire:submit.prevent="store" class="bg-light p-4 rounded shadow-sm mb-4">
        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" wire:model="title" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Categoría</label>
            <select wire:model="category_id" class="form-select">
                <option value="">Seleccionar...</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Etiquetas (Tags)</label>
            @foreach($tags as $tag)
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" wire:model="selectedTags" value="{{ $tag->id }}">
                    <label class="form-check-label">{{ $tag->name }}</label>
                </div>
            @endforeach
        </div>

        <div class="mb-3">
            <label class="form-label">Contenido</label>
            <textarea wire:model="content" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Imagen</label>
            <input type="file" wire:model="image" class="form-control">
        </div>

        <button class="btn btn-primary">Guardar</button>
    </form>

    <div class="row">
        @foreach ($posts as $post)
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm h-100">
                    @if ($post->image)
                        <img src="{{ Storage::url($post->image) }}" class="card-img-top" alt="Imagen del post">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $post->title }}</h5>
                        <p class="text-muted mb-1">Categoría: {{ $post->category->name }}</p>
                        <p>{{ Str::limit($post->content, 100) }}</p>
                        <button wire:click="delete({{ $post->id }})" class="btn btn-danger btn-sm">Eliminar</button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
