<div class="p-6 shadow-md rounded-md">
    <!-- Success and Error Message -->
    @if (session()->has('message'))
        <div class="alert alert-success p-4 mb-4 text-green-800 bg-green-100 rounded-md">
            {{ session('message') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-danger p-4 mb-4 text-red-800 bg-red-100 rounded-md">
            {{ session('error') }}
        </div>
    @endif

    <!-- Header -->
    <div class="text-center mb-6">
        <h2 class="text-lg font-semibold text-center text-gray-800">Manajemen Karyawan</h2>
        <p class="text-gray-600 text-md">
            Kelola karyawan dengan mudah, termasuk menambah, mengedit, dan menghapus karyawan.
        </p>
    </div>

    <flux:button 
        onclick="Livewire.dispatch('openCreateUserModal')" 
        class="bg-blue-600 text-white"
    >
        Tambah Pengguna
    </flux:button>

    @livewire('user.create-user-component')



    <!-- Filter / Search -->
    <div class="mb-4 flex gap-4">
        <input
            type="text"
            placeholder="Cari nama atau email..."
            wire:model.debounce.500ms="search"
            class="border rounded px-3 py-2 flex-grow"
        />

        <select wire:model="limit" class="border rounded px-3 py-2 w-24">
            <option value="1">1</option>
            <option value="10">10</option>
            <option value="25">25</option>
            <option value="50">50</option>
        </select>
    </div>

    <!-- Tabel Karyawan -->
    <div class="overflow-x-auto">
        <table class="w-full border border-gray-300 shadow-md rounded-md">
            <thead>
                <tr class="bg-gray-200">
                    <th class="px-4 py-3 border text-left text-gray-900">No</th>
                    <th class="px-4 py-3 border text-left text-gray-900">Nama</th>
                    <th class="px-4 py-3 border text-left text-gray-900">Email</th>
                    <th class="px-4 py-3 border text-left text-gray-900">Waktu Daftar</th>
                    <th class="px-4 py-3 border text-left text-gray-900">Avatar</th>
                    <th class="px-4 py-3 border text-left text-gray-900">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $index => $user)
                    <tr class="hover:bg-gray-100 transition duration-200">
                        <td class="px-2 py-3 border">{{ $index + 1 }}</td>
                        <td class="px-2 py-3 border">{{ $user->full_name }}</td>
                        <td class="px-2 py-3 border">{{ $user->email }}</td>
                        <td class="px-2 py-3 border">
                            {{ \Carbon\Carbon::parse($user->created_at)->locale('id')->isoFormat('LLL') }}
                        </td>

                        <td class="px-2 py-3 border text-center">
                            @if($user->avatar_url)
                                <img src="{{ asset($user->avatar_url) }}" 
                                    alt="Avatar {{ $user->full_name }}" 
                                    class="w-10 h-10 rounded-full object-cover border shadow mx-auto">
                            @else
                                <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 mx-auto">
                                    <span class="text-xs">N/A</span>
                                </div>
                            @endif
                        </td>


                        <!-- Aksi -->
                        <td class="px-2 py-3 border flex gap-2">
                            <!-- Tombol Detail -->
                            <flux:button wire:click="detail({{ $user->id }})" variant="filled"
                                class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-3 rounded flex items-center gap-2 shadow-md transition duration-300 cursor-pointer">
                                <span>Detail</span>
                            </flux:button>

                            <!-- Tombol Edit -->
                            <flux:button 
                                onclick="Livewire.dispatch('openEditUserModal', { id: {{ $user->id }} })"
                                variant="filled"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-3 rounded flex items-center gap-2 shadow-md transition duration-300 cursor-pointer">
                                <span>Edit</span>
                            </flux:button>

                            @livewire('user.edit-user-component')
                        </td>
                    </tr>
                @endforeach

                @if(count($users) === 0)
                    <tr>
                        <td colspan="6" class="px-4 py-3 border text-center text-gray-500">
                            Tidak ada data karyawan.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $pagination->links() }}
    </div>
</div>
