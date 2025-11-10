<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Tag;

class Tags extends Component
{
    public $contadorTags, $name, $slug, $tag_id, $updateMode = false;


    protected $rules=[
        'name' => 'required|min:3',
        'slug' => 'required|unique:tags,slug'
    ];

    public function contador () {
        $this->contadorTags = Tag::count();

    }

    public function resetInputFields() {
        $this->name = '';
        $this->slug = '';
    }

    public function render()
    {
        return view('livewire.tags', [
            'tags' => Tag::paginate(10)
        ]);
    }

    public function store() {
        $this->validate();
        Tag::create([
            'name' => $this->name,
            'slug' => $this->slug
        ]);
        $this->reset();
        session()->flash('message', 'Tag creado correctamente');
    }

    public function edit($id) {
        $this->validate();
        $tag = Tag::findOrFail($id);
        $this->tag_id = $id;
        $this->name = $tag->name;
        $this->slug = $tag->slug;
        $this->updateMode = true;
    }

    public function update() {
        $this->validate([
            'slug' => 'required|unique:tags,slug'. $this->tag_id
        ]);

        Tag::find($this->tag_id)->update([
            'name' => $this->name,
            'slug' => $this->slug
        ]);

        $this->reset();
        $this->updateMode = false;

        session()->flash('message', 'Tag actualizado correctamente');
    }

    public function delete($id) {
        Tag::find($id)->delete();
        session()->flash('message', 'Tag eliminado correctamente');
    }
}
