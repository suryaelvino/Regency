<?php

namespace App\Livewire\User;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserManagement extends Component
{
    use WithPagination;

    public $users = [], $full_name, $email, $password, $user_id;
    public $search = '';
    public $limit = 10; // limit default
    public $isUpdateMode = false;
    public $showDeleteModal = false; 
    public $emailToDelete;

    // Reset pagination saat search atau limit berubah supaya halaman balik ke 1
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingLimit()
    {
        $this->resetPage();
    }

    public function render()
    {
        $usersPaginated = User::where(function($query) {
            $query->where('full_name', 'like', '%'.$this->search.'%')
                  ->orWhere('email', 'like', '%'.$this->search.'%');
        })
        ->paginate($this->limit);

        $this->users = $usersPaginated->items();

        return view('livewire.users.user-management', [
            'users' => $this->users,
            'pagination' => $usersPaginated,
        ]);
    }

    // Fungsi detail user tetap sama
    public function detail($id)
    {
        return redirect()->route('detail-user', ['id' => $id]);
    }

    public function edit($id)
    {
        return redirect()->route('edit-user', ['id' => $id]);
    }

    public function update()
    {
        try {
            $this->validate([
                'full_name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $this->user_id,
                'password' => 'nullable|string|min:6',
            ]);

            $user = User::find($this->user_id);
            if ($user) {
                $user->full_name = $this->full_name;
                $user->email = $this->email;
                if ($this->password) {
                    $user->password = Hash::make($this->password);
                }
                $user->save();

                session()->flash('message', 'User successfully updated.');
                $this->resetInputFields();
            } else {
                session()->flash('error', 'User not found.');
            }
        } catch (\Exception $e) {
            session()->flash('error', 'An error occurred while updating the user.');
        }
    }

    public function confirmDelete($id)
    {
        $user = User::find($id);
        if ($user) {
            $this->user_id = $id;
            $this->emailToDelete = $user->email;
            $this->showDeleteModal = true;
        }
    }

    public function delete()
    {
        try {
            $user = User::find($this->user_id);
            if ($user) {
                $user->delete();
                session()->flash('message', 'User successfully deleted.');
                $this->closeDeleteModal();
            } else {
                session()->flash('error', 'User not found.');
            }

            $this->user_id = null;
        } catch (\Exception $e) {
            session()->flash('error', 'An error occurred while deleting the user.');
        }
    }

    private function closeDeleteModal()
    {
        $this->emit('hideModal');
    }

    private function resetInputFields()
    {
        $this->full_name = '';
        $this->email = '';
        $this->password = '';
        $this->user_id = null;
        $this->isUpdateMode = false;
    }

    public function redirectToAddUser()
    {
        return redirect()->route('create-user');
    }
}

