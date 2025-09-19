<flux:modal name="updateBlogModal" class="w-full max-w-3xl mx-auto" wire:model="showModalBlogUpdate">
    <div class="p-4">
        <h2 class="text-lg font-semibold mb-4 text-gray-800">Update Blog</h2>

        @if(session()->has('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if(session()->has('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form wire:submit.prevent="update" class="space-y-4 mt-2">
            <div>
                <label class="block text-sm font-medium text-gray-700">Judul</label>
                <input type="text" wire:model.defer="title"
                       class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200">
                @error('title') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Konten</label>
                <textarea wire:model.defer="content" rows="8"
                          class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200"></textarea>
                @error('content') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Thumbnail</label>
                <input type="file" wire:model="thumbnail" class="block w-full text-sm text-gray-700">
                @error('thumbnail') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror

                <!-- Preview thumbnail baru -->
                @if($thumbnail)
                    <p class="mt-2 text-sm text-gray-600">Preview Thumbnail Baru:</p>
                    <img src="{{ $thumbnail->temporaryUrl() }}" alt="Preview"
                         class="w-48 h-48 object-cover rounded shadow border mt-1">
                @elseif($currentThumbnail)
                    <!-- Preview thumbnail lama -->
                    <p class="mt-2 text-sm text-gray-600">Thumbnail Saat Ini:</p>
                    <img src="{{ asset($currentThumbnail) }}" alt="Current Thumbnail"
                         class="w-48 h-48 object-cover rounded shadow border mt-1">
                @endif
            </div>

            <div class="flex justify-end gap-2 mt-4">
                <flux:button type="button" wire:click="closeModal"
                             class="bg-gray-500 hover:bg-gray-600 text-white">
                    Batal
                </flux:button>
                <flux:button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white">
                    Update
                </flux:button>
            </div>
        </form>
    </div>
</flux:modal>
