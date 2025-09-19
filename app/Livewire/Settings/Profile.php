<?php

namespace App\Livewire\Settings;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Profile extends Component
{
    public string $full_name = '';
    public string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $user = Auth::user();

        $this->full_name = $user->full_name;
        $this->email = $user->email;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $this->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id),
            ],
        ]);

        // Jika email berubah, reset verifikasi
        if ($user->email !== $validated['email']) {
            $validated['email_verified_at'] = null;
        }

        // Update langsung ke database
        $user->update($validated);

        // Dispatch event ke frontend (misal untuk notifikasi toast)
        $this->dispatch('profile-updated', full_name: $user->full_name);

        // Flash message
        Session::flash('status', 'Profile updated successfully.');
    }
}
