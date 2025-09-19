<?php

namespace App\Services\Blog;

use App\Models\Blog;
use App\Services\File\FileUploadService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class CreateBlogService
{
    protected FileUploadService $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    /**
     * Handle create blog
     *
     * @param array $data ['title' => string, 'content' => string]
     * @param UploadedFile|null $thumbnail
     * @return Blog
     */
    public function handle(array $data, ?UploadedFile $thumbnail = null): Blog
    {
        // Upload thumbnail jika ada
        if ($thumbnail) {
            $data['thumbnail_url'] = $this->fileUploadService->upload($thumbnail, 'thumbnails');
        } else {
            $data['thumbnail_url'] = null;
        }

        // Generate slug
        $data['slug'] = Str::slug($data['title']);

        // Buat blog
        $blog = Blog::create([
            'user_id'       => $data['user_id'],
            'title'         => $data['title'],
            'slug'          => $data['slug'],
            'content'       => $data['content'],
            'thumbnail_url' => $data['thumbnail_url'],
        ]);

        return $blog;
    }
}
