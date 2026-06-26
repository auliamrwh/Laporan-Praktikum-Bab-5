{{-- File: resources/views/admin/roles/index.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Role Management
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    {{-- Pesan sukses --}}
                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Pesan error --}}
                    @if(session('error'))
                        <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- Header tabel + Tombol Add Role --}}
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-700">Daftar Role</h3>
                        <a href="{{ route('admin.roles.create') }}"
                           class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                            + Add Role
                        </a>
                    </div>

                    {{-- Tabel Role --}}
                    <table class="w-full text-sm text-left border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3 border-b">No</th>
                                <th class="p-3 border-b">Role Name</th>
                                <th class="p-3 border-b">Permissions</th>
                                <th class="p-3 border-b">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($roles as $index => $role)
                            <tr class="border-b hover:bg-gray-50">

                                {{-- Nomor urut --}}
                                <td class="p-3">{{ $index + 1 }}</td>

                                {{-- Nama role --}}
                                <td class="p-3 font-medium">{{ $role->name }}</td>

                                {{-- Jumlah permission (dari withCount di controller) --}}
                                <td class="p-3">
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-semibold">
                                        {{ $role->permissions_count }}
                                    </span>
                                </td>

                                {{-- Tombol Edit & Hapus --}}
                                <td class="p-3">
                                    <div class="flex gap-2">

                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('admin.roles.edit', $role) }}"
                                           class="px-3 py-1 bg-yellow-400 text-white rounded hover:bg-yellow-500 text-xs">
                                            Edit
                                        </a>

                                        {{-- Tombol Hapus: dikunci jika role = admin --}}
                                        @if($role->name !== 'admin')
                                            <form action="{{ route('admin.roles.destroy', $role) }}" method="POST"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus role {{ $role->name }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 text-xs">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            {{-- Tombol Hapus dikunci untuk role admin --}}
                                            <span class="px-3 py-1 bg-gray-200 text-gray-400 rounded text-xs cursor-not-allowed">
                                                Hapus
                                            </span>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="p-3 text-center text-gray-500">
                                    Belum ada role.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
