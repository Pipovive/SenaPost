<?php


namespace App\Livewire;


use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;

class Posts extends Component
{
    use WithFileUploads;

    public $title, $content, $image, $category_id, $selectedTags = [], $post_id;
    public $updateMode = false;

    public function render()
    {
        return view('livewire.posts', [
            'posts' => Post::with('category', 'tags', 'user')->latest()->get(),
            'categories' => Category::all(),
            'tags' => Tag::all(),
        ]);
    }

    public function store()
    {
        $this->validate([
            'title' => 'required',
            'content' => 'required',
            'category_id' => 'required',
            'image' => 'nullable|image|max:2048'
        ]);

        $path = $this->image ? $this->image->store('posts', 'public') : null;

        $post = Post::create([
            'title' => $this->title,
            'slug' => str()->slug($this->title),
            'content' => $this->content,
            'category_id' => $this->category_id,
            'user_id' => auth()->id(),
            'image' => $path,
        ]);

        $post->tags()->attach($this->selectedTags);
        session()->flash('message', 'Post creado correctamente.');
        $this->reset();
    }

    public function delete($id)
    {
        Post::find($id)->delete();
        session()->flash('message', 'Post eliminado correctamente.');
    }
}
