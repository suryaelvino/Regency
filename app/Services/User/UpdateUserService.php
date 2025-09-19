<?php

namespace App\Services\User;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Services\File\FileUploadService;

class UpdateUserService
{
    protected FileUploadService $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    /**
     * Handle update user.
     *
     * @param array $data
     * @return \App\Models\User
     */
    public function handle(array $data)
    {
        try {
            Log::info('UpdateUserService: mulai update user', $data);

            $user = User::findOrFail($data['id']);
            Log::info("UpdateUserService: user ditemukan dengan ID {$user->id}");

            $user->full_name = $data['full_name'];
            $user->email     = $data['email'];

            // update password kalau diisi
            if (!empty($data['password'])) {
                $user->password = Hash::make($data['password']);
                Log::info("UpdateUserService: password diupdate untuk user ID {$user->id}");
            }

            // update avatar kalau ada file baru
            if (!empty($data['avatar_file'])) {
                Log::info("UpdateUserService: ada file avatar baru untuk user ID {$user->id}");

                // hapus avatar lama kalau ada
                if ($user->avatar_url) {
                    $oldPath = str_replace('/storage/', '', $user->avatar_url);
                    if (Storage::disk('public')->exists($oldPath)) {
                        Storage::disk('public')->delete($oldPath);
                        Log::info("UpdateUserService: avatar lama dihapus untuk user ID {$user->id}");
                    }
                }

                // pakai FileUploadService
                $newPath = $this->fileUploadService->upload($data['avatar_file'], 'avatars');
                $user->avatar_url = $newPath;
                Log::info("UpdateUserService: avatar baru disimpan di {$newPath}");
            }

            $user->save();

            Log::info("UpdateUserService: user berhasil diupdate dengan ID {$user->id}");

            return $user;
        } catch (\Throwable $e) {
            Log::error('UpdateUserService error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }
}
