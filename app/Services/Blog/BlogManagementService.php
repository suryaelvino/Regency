<?php

namespace App\Services\Blog;

use App\Models\Blog;

class BlogManagementService
{
    /**
     * Ambil list blog dengan search dan limit
     *
     * @param string $search
     * @param int $limit
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function list(string $search = '', int $limit = 10)
    {
        return Blog::query()
            ->when($search, function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('slug', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate($limit);
    }
}
