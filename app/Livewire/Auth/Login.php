<?php

namespace App\Livewire\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use App\Models\UserRole;
use App\Models\Role;

#[Layout('components.layouts.auth')]
class Login extends Component
{
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    public function login(): void
    {
        $this->validate();
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        // -----------------------------
        // Ambil role dari UserRole
        // -----------------------------
        $user = Auth::user();

        // Ambil role_id dari pivot table
        $roleIds = UserRole::where('user_id', $user->id)->pluck('role_id')->toArray();

        // Ambil nama role dari tabel roles
        $roleNames = Role::whereIn('id', $roleIds)->pluck('name')->toArray();

        // Simpan di session
        Session::put('user_roles', $roleIds);       // array id role
        Session::put('user_role_names', $roleNames); // array nama role

        // -----------------------------
        // Log ke terminal
        // -----------------------------
        info('User login: '.$user->email);
        info('Role IDs: '.implode(', ', $roleIds));
        info('Role Names: '.implode(', ', $roleNames));

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }


    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email).'|'.request()->ip());
    }
}
