<flux:modal wire:model="showModalEdit" focusable :closeable="false" class="max-w-xl">
    <div class="px-4 pt-4">
        <h2 class="text-lg font-semibold text-center text-gray-900">
            Edit Pengguna
        </h2>
        <p class="mt-2 text-sm text-center text-gray-600">
            Ubah informasi pengguna yang dipilih.
        </p>
    </div>

    <form wire:submit.prevent="save" class="space-y-6 p-4 mt-2">
        <flux:input wire:model.defer="full_name" label="Nama Lengkap" type="text" />
        @error('full_name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror

        <flux:input wire:model.defer="email" label="Email" type="email" />
        @error('email') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror

        <flux:input wire:model.defer="password" label="Password" type="password" />
        @error('password') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror

        @if($avatar_url)
            <div class="mb-2">
                <img src="{{ $avatar_url }}" alt="Avatar" class="h-10 w-10 rounded-full object-cover border shadow">
            </div>
        @endif

        <div>
            <label class="block text-sm font-medium text-gray-700">Avatar Baru</label>
            <input type="file" wire:model="avatar_file" accept="image/*" class="border p-2 w-full rounded mt-1">
            @error('avatar_file') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
        </div>

        <div class="flex justify-end space-x-2">
            <flux:button type="button" wire:click="closeModalEdit" variant="filled">Batal</flux:button>
            <flux:button type="submit" class="bg-blue-600 text-white">Simpan</flux:button>
        </div>
    </form>
</flux:modal>
