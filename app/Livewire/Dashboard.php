<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Livewire\Component;

class Dashboard extends Component
{
    public $contadorTags;
    public $contadorCategories;
    public $contadorPosts;


    // 🟡 Se ejecuta al iniciar el componente
    public function mount()
    {
        $this->actualizarContadores();
    }

    // 🔁 Método que puedes reutilizar para refrescar los valores
    public function actualizarContadores()
    {
        $this->contadorTags = Tag::count();
        $this->contadorCategories = Category::count();
        $this->contadorPosts = Post::count();
    }

    public function render()
    {
         return view('livewire.dashboard', [
        'contadorPosts' => Post::count(),
        'contadorCategories' => Category::count(),
        'contadorTags' => Tag::count(),
        'posts' => Post::with('user', 'category')->latest()->get(),
    ]);
    }
}
