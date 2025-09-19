<div class="p-6">
    <h2 class="text-xl font-bold mb-4">Daftar Pejabat</h2>

    <table class="w-full border">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-2 border">Foto</th>
                <th class="p-2 border">Nama Lengkap</th>
                <th class="p-2 border">Jabatan</th>
                <th class="p-2 border">Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($officers as $officer)
                <tr>
                    <td class="p-2 border text-center">
                        @if ($officer->avatar_url)
                            <img src="{{ $officer->avatar_url }}" class="h-12 w-12 rounded-full mx-auto">
                        @else
                            <span>-</span>
                        @endif
                    </td>
                    <td class="p-2 border">{{ $officer->full_name }}</td>
                    <td class="p-2 border">{{ $officer->position }}</td>
                    <td class="p-2 border">{{ $officer->created_at->format('d M Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center p-4">Belum ada petugas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
