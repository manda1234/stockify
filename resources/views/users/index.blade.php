@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">👥 Kelola Pengguna</h1>
            <p class="text-gray-600 mt-1">Atur akun pengguna dan hak akses</p>
        </div>
        <a href="{{ route('users.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition shadow-lg hover:shadow-xl">
            <i class="fas fa-user-plus mr-2"></i> Tambah Pengguna
        </a>
    </div>

    <!-- Search & Filter -->
    <div class="bg-white rounded-lg shadow p-4">
        <form method="GET"
              action="{{ route('users.index') }}">
            <input type="text"
                   name="q"
                   placeholder="Cari nama, email, atau role..."
                   value="{{ request('q') }}"
                   class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition">
                <i class="fas fa-search mr-2"></i> Cari
            </button>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">No</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Nama</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Role</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($users as $user)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div
                                     class="w-8 h-8 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <span class="font-medium text-gray-900">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $user->email }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ 
                                    $user->role === 'Admin' ? 'bg-red-100 text-red-800' : 
                                    ($user->role === 'Manajer Gudang' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') 
                                }}">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                  class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                ✅ Aktif
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('users.edit', $user->id) }}"
                                   class="inline-block px-3 py-1 bg-blue-100 hover:bg-blue-200 text-blue-700 font-semibold rounded-lg transition text-xs">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </a>
                                <button onclick="deleteUser({{ $user->id }})"
                                        class="inline-block px-3 py-1 bg-red-100 hover:bg-red-200 text-red-700 font-semibold rounded-lg transition text-xs">
                                    <i class="fas fa-trash mr-1"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6"
                            class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl text-gray-400 mb-4 block"></i>
                            <p class="text-lg font-semibold">Belum ada pengguna</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t">
            {{ $users->links() }}
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal"
     class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-lg p-6 max-w-sm mx-4">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Hapus Pengguna?</h3>
        <p class="text-gray-600 mb-6">Apakah Anda yakin ingin menghapus pengguna ini? Tindakan ini tidak dapat
            dibatalkan.</p>

        <form id="deleteForm"
              method="POST"
              class="flex gap-3">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="flex-1 bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                Hapus
            </button>
            <button type="button"
                    onclick="closeDeleteModal()"
                    class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-900 font-semibold py-2 px-4 rounded-lg transition">
                Batal
            </button>
        </form>
    </div>
</div>

<script>
    function deleteUser(userId) {
        const modal = document.getElementById('deleteModal');
        const form = document.getElementById('deleteForm');
        form.action = `/users/${userId}`;
        modal.classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }
</script>
@endsection
