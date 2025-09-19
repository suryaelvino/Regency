<?php

namespace App\Livewire\Sidebar;

use Illuminate\View\View;

class SidebarMenu
{
    public function compose(View $view)
    {
        $userRoles = session('user_roles', []);

        $menus = [
            [
                'group' => 'Dashboard',
                'items' => [
                    [
                        'icon' => 'home',
                        'route' => 'dashboard',
                        'label' => 'Dashboard',
                        'roles' => [1,2,3], // semua role bisa lihat
                    ],
                ],
            ],
            [
                'group' => 'Administrasi',
                'items' => [
                    [
                        'icon' => 'user-group',
                        'route' => 'user-management',
                        'label' => 'Manajemen Pengguna',
                        'roles' => [1],
                    ],
                    [
                        'icon' => 'user-group',
                        'route' => 'officer-management',
                        'label' => 'Pejabat Struktural',
                        'roles' => [1,2],
                    ],
                    [
                        'icon' => 'user-group',
                        'route' => 'blog-management',
                        'label' => 'Berita',
                        'roles' => [1,2,3],
                    ],
                ],
            ],
        ];

        $view->with('menus', $menus)->with('userRoles', $userRoles);
    }
}
