<?php

namespace App\Livewire\Blog;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Services\Blog\UpdateBlogService;
use App\Models\Blog;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;

class UpdateBlogComponent extends Component
{
    use WithFileUploads;

    public $showModalBlogUpdate = false;
    public $blogId;
    public $title;
    public $content;
    public $thumbnail;
    public $currentThumbnail; // <-- tambahkan ini

    protected $listeners = ['openEditBlogModal' => 'openModal'];

    public function openModal($id)
    {
        $this->resetValidation();
        $this->blogId = $id;

        $blog = Blog::findOrFail($id);
        $this->title = $blog->title;
        $this->content = $blog->content;
        $this->currentThumbnail = $blog->thumbnail_url; // <-- set di sini

        $this->showModalBlogUpdate = true;
    }

    public function closeModal()
    {
        $this->showModalBlogUpdate = false;
    }

    public function update(UpdateBlogService $updateBlogService)
    {
        $this->validate([
            'title'     => 'required|string|max:255',
            'content'   => 'required|string',
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        $blog = Blog::findOrFail($this->blogId);

        $thumbnail = $this->thumbnail instanceof UploadedFile ? $this->thumbnail : null;

        $updateBlogService->handle($blog, [
            'title'   => $this->title,
            'content' => $this->content,
            'user_id' => Auth::id(),
        ], $thumbnail);

        session()->flash('success', 'Blog berhasil diupdate!');
        $this->closeModal();
        $this->dispatch('blogUpdated');
    }

    public function render()
    {
        return view('livewire.blogs.update-blog');
    }
}
