<?php

use Livewire\Component;
use App\Models\Post;
use Livewire\WithFileUploads;
use Livewire\Attribute\Validate;



new class extends Component
{
    use WithFileUploads;

    
    public $image;
    public $title;
    public $content;

    protected function rules() {
        return [
            'image' => 'required|image|max:2048',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ];
    }

    public function store() {
        $this->validate();

        $this->image->storeAS('posts',$this->image->hashName(),'public');

        $imageName = $this->image->hashName();

        post::create([
            "image" => $imageName,
            "title" => $this->title,
            "content" => $this->content,
            
        ]);

        session()->flash('message', 'Post created successfully.');
        return redirect()->route('posts.index');

    }

    public function render() {
        return $this->view()
            ->layout('layouts::app')
            ->title('Create Post');
    }
};
?>

<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 rounded shadow-sm">
                <div class="card-body">
                    <form wire:submit.prevent="store" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" class="form-control"wire:model="image">
                            @error('image')
                                <div class="alert alert-danger mt-2">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                             <label class="form-label">Title</label>
                            <input type="text" class="form-control"wire:model="title">
                            @error('title')
                                <div class="alert alert-danger mt-2">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                             <label class="form-label">Content</label>
                            <textarea class="form-control" wire:model="content" rows="5"></textarea>
                            @error('content')
                                <div class="alert alert-danger mt-2">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-md btn-primary">SIMPAN</button>
                        <a href="/" wire:navigate class="btn btn-md btn-secondary">KEMBALI</a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>