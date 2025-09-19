<flux:modal wire:model="showModal" focusable :closeable="false" class="max-w-xl">
    <!-- Header -->
    <div class="px-4 pt-4">
        <h2 class="text-lg font-semibold text-center text-gray-900">
            Tambah Pengguna
        </h2>
        <p class="mt-2 text-sm text-center text-gray-600">
            Isi form berikut untuk menambahkan pengguna baru ke sistem.
        </p>
    </div>

    <!-- Form -->
    <form wire:submit.prevent="save" class="space-y-6 p-4 mt-2">
        <flux:input wire:model.defer="full_name" label="Nama Lengkap" type="text" />
        @error('full_name') 
            <div class="text-red-600 text-sm">{{ $message }}</div> 
        @enderror

        <flux:input wire:model.defer="email" label="Email" type="email" />
        @error('email') 
            <div class="text-red-600 text-sm">{{ $message }}</div> 
        @enderror

        <flux:input wire:model.defer="password" label="Password" type="password" />
        @error('password') 
            <div class="text-red-600 text-sm">{{ $message }}</div> 
        @enderror

        <div>
            <label class="block text-sm font-medium text-gray-700">Avatar</label>
            <input 
                type="file" 
                wire:model="avatar_file" 
                accept="image/*" 
                class="border p-2 w-full rounded mt-1"
            >
            @error('avatar_file') 
                <div class="text-red-600 text-sm">{{ $message }}</div> 
            @enderror
        </div>

        <!-- Actions -->
        <div class="flex justify-end space-x-2">
            <flux:button type="button" wire:click="closeModal" variant="filled">
                Batal
            </flux:button>

            <flux:button type="submit" class="bg-blue-600 text-white">
                Simpan
            </flux:button>
        </div>
    </form>
</flux:modal>
