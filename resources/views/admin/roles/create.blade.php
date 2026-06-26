{{-- File: resources/views/admin/roles/create.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Role Baru
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <h3 class="text-lg font-semibold text-gray-700 mb-6 border-b pb-2">Add New Role</h3>

                    <form action="{{ route('admin.roles.store') }}" method="POST">
                        @csrf

                        {{-- Role Name --}}
                        <div class="mb-5">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                Role Name
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name') }}"
                                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400"
                                   placeholder="Masukkan nama role...">
                            @error('name')
                                <p class="mt-1 text-red-500 text-xs">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Permission Checkboxes --}}
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-3">Permissions</label>

                            @foreach($permissions as $group => $groupPermissions)
                            <div class="mb-4 p-4 border border-gray-200 rounded bg-gray-50">
                                <h4 class="text-xs font-bold text-gray-600 uppercase tracking-wide mb-2">
                                    {{ $group }} MANAGEMENT
                                    @if($group === 'DASHBOARD')
                                        {{-- custom label for dashboard --}}
                                    @endif
                                </h4>
                                <div class="flex flex-wrap gap-4">
                                    @foreach($groupPermissions as $permission)
                                    <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                                        <input type="checkbox"
                                               name="permissions[]"
                                               value="{{ $permission->name }}"
                                               {{ in_array($permission->name, old('permissions', [])) ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-blue-500">
                                        {{ $permission->name }}
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex gap-3">
                            <a href="{{ route('admin.roles.index') }}"
                               class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 text-sm">
                                Cancel
                            </a>
                            <button type="submit"
                                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                                Save Role
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
