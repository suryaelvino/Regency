<?php

use App\Livewire\Blog\CreateBlogComponent;
use App\Livewire\Blog\BlogManagement;
use App\Livewire\Blog\UpdateBlogComponent;
use App\Livewire\Dashboard\DashboardManagement;
use App\Livewire\Officer\OfficerManagement;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\User\CreateUserComponent;
use App\Livewire\User\EditUserComponent;
use App\Livewire\User\UserManagement;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('dashboard', DashboardManagement::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('/users', UserManagement::class)->name('user-management');
    Route::get('/users/create', CreateUserComponent::class)->name('create-user');
    Route::get('/users/{id}/edit', EditUserComponent::class)->name('edit-user');

    Route::get('/blogs', BlogManagement::class)->name('blog-management');
    Route::get('/blogs/create', CreateBlogComponent::class)->name('create-blog');
    Route::get('/blogs/{id}/update', UpdateBlogComponent::class)->name('update-blog');

    Route::get('/officers', OfficerManagement::class)->name('officer-management');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

require __DIR__.'/auth.php';
