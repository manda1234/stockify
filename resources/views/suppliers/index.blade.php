@extends('layouts.app')

@section('title', 'Manajemen Supplier')

@section('content')
<div x-data="supplierApp()"
     class="space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
        <div class="mb-4 md:mb-0">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">Manajemen Supplier</h1>
            <p class="text-gray-500 dark:text-gray-400">Kelola data supplier dan kontak</p>
        </div>

        @if (auth()->user()->role === 'Admin')
        <button @click="openModal('add')"
                class="px-4 py-2 bg-black text-white rounded-xl hover:bg-gray-800 transition flex items-center gap-1">
            <span>+</span> Tambah Supplier
        </button>
        @endif
    </div>

    <!-- TABLE -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow overflow-x-auto">
        <table class="w-full text-sm text-gray-700 dark:text-gray-300">
            <thead class="bg-gray-100 dark:bg-gray-700">
                <tr>
                    <th class="p-3 text-left">Nama</th>
                    <th class="p-3 text-left">Telepon</th>
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3 text-left">Alamat</th>
                    @if (auth()->user()->role === 'Admin')
                    <th class="p-3 text-left">Aksi</th>
                    @endif
                </tr>
            </thead>

            <tbody>
                @forelse($suppliers as $supplier)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <td class="p-3 font-bold">{{ $supplier->name }}</td>
                    <td class="p-3">{{ $supplier->phone }}</td>
                    <td class="p-3">{{ $supplier->email }}</td>
                    <td class="p-3">{{ $supplier->address }}</td>

                    @if (auth()->user()->role === 'Admin')
                    <td class="p-3 whitespace-nowrap">
                        <div class="flex items-center justify-end gap-3">

                            <!-- LOCATION -->
                            <button @click="openLocation('{{ addslashes($supplier->address) }}')"
                                    class="text-gray-700 hover:text-gray-600">
                                <i class="fas fa-map-marker-alt"></i>
                            </button>

                            <!-- EDIT -->
                            <button @click="openModal('edit', {
                                    id: {{ $supplier->id }},
                                    name: '{{ addslashes($supplier->name) }}',
                                    phone: '{{ $supplier->phone }}',
                                    email: '{{ $supplier->email }}',
                                    address: '{{ addslashes($supplier->address) }}'
                                })"
                                    class="text-black hover:text-gray-800">
                                <i class="fas fa-pencil-alt"></i>
                            </button>

                            <!-- DELETE (UPDATED) -->
                            <form action="{{ route('suppliers.destroy', $supplier->id) }}"
                                  method="POST"
                                  class="inline form-delete">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                        class="btn-delete text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>

                        </div>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="5"
                        class="p-3 text-center text-gray-500">
                        Data tidak ditemukan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t">
            {{ $suppliers->links('pagination::tailwind') }}
        </div>
    </div>

    <!-- ===================== SUPPLIER MODAL ===================== -->
    <div x-show="showModal"
         x-transition
         class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">

        <div @click.away="closeModal()"
             class="bg-white dark:bg-gray-800 w-full max-w-xl rounded-3xl p-6 space-y-4">

            <h2 class="text-xl font-bold"
                x-text="modalTitle"></h2>

            <form :action="formAction"
                  method="POST"
                  class="space-y-4">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden"
                           name="_method"
                           value="PUT">
                </template>

                <input type="text"
                       name="name"
                       x-model="formData.name"
                       placeholder="Nama Supplier"
                       class="w-full p-2 rounded-xl border border-gray-200">

                <input type="text"
                       name="phone"
                       x-model="formData.phone"
                       placeholder="Telepon"
                       class="w-full p-2 rounded-xl border border-gray-200">

                <input type="email"
                       name="email"
                       x-model="formData.email"
                       placeholder="Email"
                       class="w-full p-2 rounded-xl border border-gray-200">

                <input type="text"
                       name="address"
                       x-model="formData.address"
                       placeholder="Alamat"
                       class="w-full p-2 rounded-xl border border-gray-200">

                <div class="flex justify-end gap-2">
                    <button type="button"
                            @click="closeModal()"
                            class="px-4 py-2 border rounded-xl">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-black text-white rounded-xl">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ===================== LOCATION MODAL ===================== -->
    <div x-show="showLocationModal"
         x-transition
         class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">

        <div @click.away="showLocationModal = false"
             class="bg-white dark:bg-gray-800 w-full max-w-md rounded-3xl p-6 space-y-4">

            <h2 class="text-xl font-bold">Detail Lokasi</h2>

            <div class="bg-gray-100 dark:bg-gray-700 p-4 rounded-xl text-sm">
                <p x-text="selectedAddress"></p>
            </div>

            <div class="flex justify-end">
                <button @click="showLocationModal = false"
                        class="px-4 py-2 bg-black text-white rounded-xl">
                    Tutup
                </button>
            </div>
        </div>
    </div>

</div>

<!-- Alpine -->
<script src="https://unpkg.com/alpinejs@3.15.8/dist/cdn.min.js"
        defer></script>

<script>
    function supplierApp() {
        return {
            showModal: false,
            showLocationModal: false,
            selectedAddress: '',
            isEdit: false,
            modalTitle: '',
            formAction: '',
            formData: {
                id: '',
                name: '',
                phone: '',
                email: '',
                address: ''
            },

            openModal(mode, data = null) {
                this.showModal = true

                if (mode === 'add') {
                    this.isEdit = false
                    this.modalTitle = 'Tambah Supplier'
                    this.formAction = '{{ route('suppliers.store') }}'
                    this.resetForm()
                }

                if (mode === 'edit') {
                    this.isEdit = true
                    this.modalTitle = 'Edit Supplier'
                    this.formAction = `/suppliers/${data.id}`
                    this.formData = {
                        ...data
                    }
                }
            },

            closeModal() {
                this.showModal = false
            },

            openLocation(address) {
                this.selectedAddress = address
                this.showLocationModal = true
            },

            resetForm() {
                this.formData = {
                    id: '',
                    name: '',
                    phone: '',
                    email: '',
                    address: ''
                }
            }
        }
    }
</script>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const deleteButtons = document.querySelectorAll(".btn-delete");

        deleteButtons.forEach(button => {
            button.addEventListener("click", function () {
                const form = this.closest("form");

                Swal.fire({
                    title: "Yakin ingin menghapus?",
                    text: "Data supplier akan dihapus permanen!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#dc2626",
                    cancelButtonColor: "#6b7280",
                    confirmButtonText: "Ya, hapus!",
                    cancelButtonText: "Batal"
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

@endsection
