<?php

use Livewire\Component;
use App\Models\Post;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;

new class extends Component
{
    use WithFileUpLoads;

    public Post $post;

    #[Validate('nullable|image|max:2048')]
    public $image;
    #[Validate('required')]
    public $title;
    #[Validate('required')]
    public $content;

    public function mount($id) {
        $this->post = Post::findOrFail($id);
        $this->title = $this->post->title;
        $this->content = $this->post->content;
    }
    
    public function update() {
        $this->validate();
        if ($this->image) {
            Storage::disk('public')->delete('posts/' .$this->post->image);
            $this->image->storeAS('posts', $this->image->hashName(), 'public');
            $imageName = $this->image->hashName();
        } else {
            $imageName = $this->post->image;
        }

        $this->post->update([
            'image' => $imageName,
            'title' => $this->title,
            'content' => $this->content,
        ]);

        session()->flash('image', 'Data Berhasil Diupdate');
        return redirect()->route('posts.index');
    }

    public function render() {
        return $this->view()->layout('layouts::app')->title('Edit Post');
    }

};
?>

<div class="container" mt-5 mb-5>
    <div class="row">
        <div class="col-md-12">
            <div class="card-border-0 rounded shadow-sm">
                <div class="card-body">
                    <form wire:submit.prevent="update" enctype="multipart/form-data">
                        <div class="mb-3 text-center">
                            <label class="form-label">image</label>
                            <br>
                            <img src="{{ asset('/storage/posts/'.$post->image)}}" alt="" class="rounded mb-3" width="500px">
                            <input type="file" class="form-control" wire:model="image">
                            @error('image')
                               <div class="alert alert-danger mt-2">
                                    {{ $message }}
                              </div>
                            @enderror
                        </div>

                        <div class="mb-3 text-center">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" wire:model="title">
                            @error('title')
                               <div class="alert alert-danger mt-2">
                                    {{ $message }}
                              </div>
                            @enderror
                        </div>

                        <div class="mb-3 text-center">
                            <label class="form-label">Content</label> 
                            <textarea class="form-control" wire:model="content" rows="5"></textarea>
                            @error('content')
                               <div class="alert alert-danger mt-2">
                                    {{ $message }}
                              </div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-md btn-primary">UPDATE</button>
                        <a href="/" wire:navigate class="btn btn-md btn-warning">KEMBALI</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>