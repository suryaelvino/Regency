<?php

namespace App\Livewire\Blog;

use App\Http\Middleware\CheckRole;
use Livewire\Component;
use Livewire\WithPagination;
use App\Services\Blog\BlogManagementService;
use Illuminate\Pagination\LengthAwarePaginator;

class BlogManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $limit = 10;

    protected $updatesQueryString = ['search', 'limit'];

    // Nullable agar tidak error saat belum di-mount
    protected ?BlogManagementService $service = null;

    // Listen event dari create/update blog
    protected $listeners = [
        'blogCreated' => 'refreshBlogs',
        'blogUpdated' => 'refreshBlogs'
    ];

    public function mount(BlogManagementService $service)
    {
        $this->service = $service;
    }

    // Reset pagination saat search berubah
    public function updatingSearch()
    {
        $this->resetPage();
    }

    // Reset pagination saat limit berubah
    public function updatingLimit()
    {
        $this->resetPage();
    }

    public function refreshBlogs()
    {
        $this->resetPage(); // Kembali ke halaman 1
    }

    public function delete($id)
    {
        try {
            if ($this->service) {
                // $this->service->delete($id);
                return;
            }
            session()->flash('message', 'Blog berhasil dihapus!');
            $this->resetPage();
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan saat menghapus blog.');
        }
    }

    public function render()
    {
        CheckRole::check(1, 2);
        // $blogsPaginated = $this->service?->list($this->search, $this->limit) ?? collect();

    if ($this->service) {
        $blogsPaginated = $this->service->list($this->search, $this->limit);
    } else {
        // buat paginator kosong
        $blogsPaginated = new LengthAwarePaginator([], 0, $this->limit, 1);
    }

        return view('livewire.blogs.blog-management', [
            'blogs' => $blogsPaginated,
            'pagination' => $blogsPaginated,
        ]);
    }
}
