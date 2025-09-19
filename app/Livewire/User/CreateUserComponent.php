<?php

namespace App\Livewire\User;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Services\User\CreateUserService;

class CreateUserComponent extends Component
{
    use WithFileUploads;

    public $showModal = false;

    public $full_name;
    public $email;
    public $password;
    public $avatar_file;

    protected $rules = [
        'full_name'   => 'required|string|max:255',
        'email'       => 'required|email|unique:users,email',
        'password'    => 'required|string|min:6',
        'avatar_file' => 'nullable|image|max:2048',
    ];

    // Listener untuk membuka modal dari luar
    protected $listeners = ['openCreateUserModal' => 'openModal'];

    public function openModal()
    {
        $this->resetValidation();
        $this->reset(['full_name','email','password','avatar_file']);
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function save(CreateUserService $createUserService)
    {
        $this->validate();

        $data = [
            'full_name'   => $this->full_name,
            'email'       => $this->email,
            'password'    => $this->password,
            'avatar_file' => $this->avatar_file,
        ];

        try {
            $createUserService->handle($data);

            session()->flash('success', 'User berhasil ditambahkan!');
            $this->closeModal();
            $this->emit('userAdded'); // event untuk refresh list user

            $this->reset(['full_name','email','password','avatar_file']);
        } catch (\Throwable $e) {
            session()->flash('error', 'Terjadi kesalahan saat menyimpan user.');
        }
    }

    public function render()
    {
        return view('livewire.users.create-user');
    }
}
