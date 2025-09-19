<?php

namespace App\Services\Blog;

use App\Models\Blog;
use App\Services\File\FileUploadService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class UpdateBlogService
{
    protected FileUploadService $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    /**
     * Handle update blog
     *
     * @param Blog $blog
     * @param array $data ['title' => string, 'content' => string, 'user_id' => int]
     * @param UploadedFile|null $thumbnail
     * @return Blog
     */
    public function handle(Blog $blog, array $data, ?UploadedFile $thumbnail = null): Blog
    {
        // Upload thumbnail jika ada
        if ($thumbnail) {
            $data['thumbnail_url'] = $this->fileUploadService->upload($thumbnail, 'thumbnails');
        }

        // Update slug jika title diubah
        if (isset($data['title'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        // Update blog dengan field eksplisit
        $blog->update([
            'user_id'       => $data['user_id'] ?? $blog->user_id,
            'title'         => $data['title'] ?? $blog->title,
            'slug'          => $data['slug'] ?? $blog->slug,
            'content'       => $data['content'] ?? $blog->content,
            'thumbnail_url' => $data['thumbnail_url'] ?? $blog->thumbnail_url,
        ]);

        return $blog;
    }
}
