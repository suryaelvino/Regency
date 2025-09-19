<?php

namespace App\Livewire\User;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\User;
use App\Services\User\UpdateUserService;
use Illuminate\Support\Facades\Log;

class EditUserComponent extends Component
{
    use WithFileUploads;

    public $showModalEdit = false;

    public $userId;
    public $full_name;
    public $email;
    public $password;
    public $avatar_file;
    public $avatar_url;

    protected $listeners = ['openEditUserModal' => 'openModalEdit'];

    public function openModalEdit($id)
    {
        Log::info('openModalEdit dipanggil dengan ID: ' . $id);

        $this->resetValidation();

        try {
            $user = User::findOrFail($id);
            Log::info('User ditemukan:', $user->toArray());

            $this->userId     = $user->id;
            $this->full_name  = $user->full_name;
            $this->email      = $user->email;
            $this->password   = null;
            $this->avatar_file = null;
            $this->avatar_url  = $user->avatar_url;

            $this->showModalEdit = true;
            Log::info('showModalEdit diset TRUE');
        } catch (\Throwable $e) {
            Log::error('Gagal load user untuk edit: ' . $e->getMessage());
        }
    }

    public function closeModalEdit()
    {
        Log::info('Modal edit ditutup');
        $this->showModalEdit = false;
    }

    public function save(UpdateUserService $updateUserService)
    {
        Log::info('Fungsi save() dipanggil untuk userId: ' . $this->userId);

        $this->validate([
            'full_name'   => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email,' . $this->userId,
            'password'    => 'nullable|string|min:6',
            'avatar_file' => 'nullable|image|max:2048',
        ]);

        $data = [
            'id'          => $this->userId,
            'full_name'   => $this->full_name,
            'email'       => $this->email,
            'password'    => $this->password,
            'avatar_file' => $this->avatar_file,
        ];

        try {
            Log::info('Kirim data ke UpdateUserService:', $data);

            $updateUserService->handle($data);

            session()->flash('success', 'User berhasil diperbarui!');
            $this->closeModalEdit();
            $this->dispatch('userUpdated');

            Log::info('User berhasil diperbarui');
        } catch (\Throwable $e) {
            Log::error('Error saat update user: ' . $e->getMessage());
            session()->flash('error', 'Terjadi kesalahan saat memperbarui user.');
        }
    }

    public function render()
    {
        return view('livewire.users.edit-user');
    }
}
