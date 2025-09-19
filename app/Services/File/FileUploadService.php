<?php

namespace App\Services\File;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class FileUploadService
{
    /**
     * Upload file ke storage/public/{directory}
     *
     * @param UploadedFile $file
     * @param string $directory
     * @return string|null  Path relative, contoh: /storage/avatars/xxxx.jpg
     */
    public function upload(UploadedFile $file, string $directory = 'uploads'): ?string
    {
        // UUID + epoch timestamp untuk unique filename
        $filename = (string) Str::uuid() . '-' . now()->timestamp . '.' . $file->getClientOriginalExtension();

        // Simpan file
        $path = $file->storeAs($directory, $filename, 'public');

        $finalPath = $path ? "/storage/" . $path : null;

        // Logging
        if ($finalPath) {
            Log::info("FileUploadService: file berhasil diupload", [
                'original_name' => $file->getClientOriginalName(),
                'stored_as'     => $filename,
                'directory'     => $directory,
                'disk'          => 'public',
                'full_path'     => $finalPath,
            ]);
        } else {
            Log::warning("FileUploadService: gagal upload file", [
                'original_name' => $file->getClientOriginalName(),
                'directory'     => $directory,
                'disk'          => 'public',
            ]);
        }

        return $finalPath;
    }
}
