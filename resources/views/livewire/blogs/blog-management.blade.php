<div class="p-6 shadow-md rounded-md">
    <!-- Success & Error Message -->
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
        <h2 class="text-lg font-semibold text-gray-800">Manajemen Blog</h2>
        <p class="text-gray-600 text-md">
            Kelola blog dengan mudah: buat, edit, dan hapus artikel.
        </p>
    </div>

    <!-- Tombol Tambah Blog -->
    <flux:button 
        onclick="Livewire.dispatch('openCreateBlogModal')" 
        class="bg-blue-600 text-white"
    >
        Tambah Blog
    </flux:button>

    @livewire('blog.create-blog-component')

    <!-- Filter / Search -->
    <div class="mb-4 flex gap-4 mt-4">
        <input
            type="text"
            placeholder="Cari judul atau slug..."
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

    <!-- Tabel Blog -->
    <div class="overflow-x-auto">
        <table class="w-full border border-gray-300 shadow-md rounded-md">
            <thead>
                <tr class="bg-gray-200">
                    <th class="px-4 py-3 border text-left text-gray-900">No</th>
                    <th class="px-4 py-3 border text-left text-gray-900">Judul</th>
                    <th class="px-4 py-3 border text-left text-gray-900">Slug</th>
                    <th class="px-4 py-3 border text-left text-gray-900">Thumbnail</th>
                    <th class="px-4 py-3 border text-left text-gray-900">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($blogs as $index => $blog)
                    <tr class="hover:bg-gray-100 transition duration-200">
                        <td class="px-2 py-3 border">{{ $index + 1 }}</td>
                        <td class="px-2 py-3 border">{{ $blog->title }}</td>
                        <td class="px-2 py-3 border">{{ $blog->slug }}</td>

                        <td class="px-2 py-3 border text-center">
                            @if($blog->thumbnail_url)
                                <img src="{{ asset($blog->thumbnail_url) }}" 
                                    alt="Thumbnail {{ $blog->title }}" 
                                    class="w-10 h-10 object-cover border rounded shadow mx-auto">
                            @else
                                <div class="h-10 w-10 bg-gray-300 flex items-center justify-center text-gray-600 mx-auto rounded">
                                    <span class="text-xs">N/A</span>
                                </div>
                            @endif
                        </td>

                        <!-- Aksi -->
                        <td class="px-2 py-3 border flex gap-2">
                            <!-- Tombol Edit -->
                            <flux:button 
                                onclick="Livewire.dispatch('openEditBlogModal', { id: {{ $blog->id }} })"
                                variant="filled"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-3 rounded flex items-center gap-2 shadow-md transition duration-300 cursor-pointer">
                                <span>Edit</span>
                            </flux:button>

                            @livewire('blog.update-blog-component')

                            <!-- Tombol Hapus -->
                            <flux:button 
                                wire:click="delete({{ $blog->id }})"
                                variant="filled"
                                class="bg-red-500 hover:bg-red-600 text-white py-2 px-3 rounded flex items-center gap-2 shadow-md transition duration-300 cursor-pointer">
                                <span>Hapus</span>
                            </flux:button>
                        </td>
                    </tr>
                @endforeach

                @if(count($blogs) === 0)
                    <tr>
                        <td colspan="5" class="px-4 py-3 border text-center text-gray-500">
                            Tidak ada data blog.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    {{-- <!-- Pagination -->
    <div class="mt-4">
        {{ $pagination->links() }}
    </div> --}}
</div>
