<?php

namespace App\Livewire\Blog;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Services\Blog\CreateBlogService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class CreateBlogComponent extends Component
{
    use WithFileUploads;

    public $showModalBlogCreate = false;

    public $title;
    public $content;
    public $thumbnail;

    protected $rules = [
        'title'     => 'required|string|max:255',
        'content'   => 'required|string',
        'thumbnail' => 'nullable|image|max:2048', // 2MB
    ];

    // Listener untuk membuka modal dari luar
    protected $listeners = ['openCreateBlogModal' => 'openModal'];

    public function openModal()
    {
        Log::info('[CreateBlogComponent] openModal triggered');
        $this->resetValidation();
        $this->reset(['title','content','thumbnail']);
        $this->showModalBlogCreate = true;
    }

    public function closeModal()
    {
        Log::info('[CreateBlogComponent] closeModal triggered');
        $this->showModalBlogCreate = false;
    }

    public function save(CreateBlogService $createBlogService)
    {
        Log::info('[CreateBlogComponent] save triggered', [
            'title' => $this->title,
            'content' => $this->content,
            'has_thumbnail' => $this->thumbnail ? true : false,
        ]);

        try {
            $this->validate();

            $data = [
                'title'   => $this->title,
                'content' => $this->content,
                'user_id'  => Auth::id(),
            ];

            $thumbnail = $this->thumbnail instanceof UploadedFile ? $this->thumbnail : null;

            $blog = $createBlogService->handle($data, $thumbnail);

            Log::info('[CreateBlogComponent] Blog created', ['id' => $blog->id]);

            session()->flash('success', 'Blog berhasil dibuat!');
            $this->closeModal();
            $this->emit('blogCreated'); // event untuk refresh list blog

            $this->reset(['title','content','thumbnail']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('[CreateBlogComponent] Validation failed', [
                'errors' => $e->errors(),
            ]);
            throw $e; // tetap lempar agar Livewire bisa tampilkan error
        } catch (\Throwable $e) {
            Log::error('[CreateBlogComponent] Error saving blog', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            session()->flash('error', 'Terjadi kesalahan saat menyimpan blog.');
        }
    }

    public function render()
    {
        return view('livewire.blogs.create-blog');
    }
}
