<?php

namespace App\Services\User;

use App\Models\User;
use App\Services\File\FileUploadService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class CreateUserService
{
    protected FileUploadService $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    public $avatar_file;

    public function handle(array $data): User
    {
        try {
            $avatarUrl = null;

            if (!empty($data['avatar_file'])) {
                $avatarUrl = $this->fileUploadService->upload($data['avatar_file'], 'avatars');
            }

            $user = User::create([
                'full_name'         => $data['full_name'],
                'email'             => $data['email'],
                'password'          => Hash::make($data['password']),
                'email_verified_at' => now(),
                'avatar_url'        => $avatarUrl,
            ]);

            return $user;
        } catch (\Throwable $e) {
            Log::error('Gagal menambahkan user: ' . $e->getMessage());
            throw $e;
        }
    }
}
