@extends('layouts.app')

@section('content')
<style>
    [x-cloak] {
        display: none !important;
    }

</style>

<div x-data="categoryModal()"
     class="max-w-7xl mx-auto px-6 py-8">

    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-bold">Manajemen Kategori</h1>

        <button @click="openModal('create')"
                class="px-5 py-2.5 bg-black text-white rounded-xl text-sm font-semibold hover:bg-gray-800 transition">
            + Tambah Kategori
        </button>
    </div>

    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 text-green-600 rounded-xl border border-green-100 text-sm">
        {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($categories as $category)
        <div class="bg-white rounded-2xl border border-gray-100 p-6 flex flex-col justify-between shadow-sm">
            <div>
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                            📦
                        </div>
                        <div>
                            <h3 class="font-semibold text-black">{{ $category->name }}</h3>
                            <span class="text-xs text-gray-400">
                                {{ $category->products_count ?? 0 }} Produk
                            </span>
                        </div>
                    </div>
                </div>

                <p class="text-sm text-gray-500 mb-4 line-clamp-2">
                    {{ $category->description ?? 'Tidak ada deskripsi' }}
                </p>

                <div class="flex flex-wrap gap-2 mb-6">
                    @forelse ($category->attributes ?? [] as $attr)
                    <span class="text-[10px] bg-gray-100 text-gray-600 px-3 py-1 rounded-full font-medium">
                        {{ $attr->name }}
                    </span>
                    @empty
                    <span class="text-[10px] text-gray-300 italic">Tanpa atribut</span>
                    @endforelse
                </div>
            </div>

            <div class="flex gap-3">
                <button @click='openModal("edit", {{ json_encode($category->load("attributes")) }})'
                        class="flex-1 border border-gray-200 rounded-xl py-2 text-sm font-medium hover:bg-gray-50 transition">
                    Edit
                </button>

                <!-- DELETE UPDATED -->
                <form action="{{ route('categories.destroy', $category->id) }}"
                      method="POST"
                      class="form-delete">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                            class="w-10 h-10 bg-red-50 text-red-600 rounded-xl hover:bg-red-100 transition btn-delete">
                        ✕
                    </button>
                </form>

            </div>
        </div>
        @endforeach
    </div>

    <!-- MODAL (TIDAK DIUBAH) -->
    <div x-show="isOpen"
         x-cloak
         x-transition
         class="fixed inset-0 z-50 flex items-center justify-center p-4">

        <div @click="closeModal()"
             class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>

        <div @click.stop
             class="relative z-50 w-full max-w-lg bg-white rounded-3xl p-8 max-h-[90vh] overflow-y-auto">
            <button @click="closeModal()"
                    class="absolute top-5 right-5 text-gray-400">✕</button>

            <h2 class="text-xl font-bold mb-6"
                x-text="mode === 'create' ? 'Tambah Kategori' : 'Edit Kategori'"></h2>

            <form :action="formAction"
                  method="POST"
                  @submit.prevent="submitForm($event)">
                @csrf
                <template x-if="mode === 'edit'">
                    <input type="hidden"
                           name="_method"
                           value="PUT">
                </template>

                <!-- FORM CONTENT TETAP -->
                <div class="space-y-6">
                    <div>
                        <label class="block text-[10px] uppercase font-bold text-gray-400 mb-2">Nama Kategori</label>
                        <input type="text"
                               name="name"
                               x-model="form.name"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-black transition">
                        <p x-show="errors.name"
                           class="text-xs text-red-500 mt-1">Nama kategori wajib diisi.</p>
                    </div>

                    <div>
                        <label class="block text-[10px] uppercase font-bold text-gray-400 mb-2">Deskripsi</label>
                        <textarea name="description"
                                  rows="3"
                                  x-model="form.description"
                                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm resize-none focus:outline-none focus:border-black transition"></textarea>
                    </div>

                    <div>
                        <label class="block text-[10px] uppercase font-bold text-gray-400 mb-3">Atribut</label>
                        <div class="space-y-3">
                            <template x-for="(attr, index) in form.attributes"
                                      :key="index">
                                <div class="flex items-center gap-3">
                                    <input type="text"
                                           name="attributes[]"
                                           x-model="form.attributes[index]"
                                           required
                                           class="flex-1 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-black"
                                           placeholder="Nama Atribut">
                                    <button type="button"
                                            @click="removeAttribute(index)"
                                            class="w-10 h-10 flex items-center justify-center rounded-xl bg-red-50 text-red-600 hover:bg-red-100">
                                        ✕
                                    </button>
                                </div>
                            </template>
                        </div>
                        <button type="button"
                                @click="addAttribute()"
                                class="mt-3 text-sm font-bold text-black">+ Tambah Atribut</button>
                    </div>

                    <div class="flex justify-end gap-3 pt-4">
                        <button type="button"
                                @click="closeModal()"
                                class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm">Batal</button>
                        <button type="submit"
                                class="px-5 py-2.5 bg-black text-white rounded-xl text-sm font-bold shadow-lg shadow-black/20">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SWEET ALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const deleteButtons = document.querySelectorAll(".btn-delete");

        deleteButtons.forEach(button => {
            button.addEventListener("click", function () {
                const form = this.closest("form");

                Swal.fire({
                    title: "Hapus kategori?",
                    text: "Kategori akan dihapus permanen!",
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

<script>
    function categoryModal() {
        return {
            isOpen: false,
            mode: 'create',
            formAction: '',
            errors: {},
            form: { name: '', description: '', attributes: [] },

            openModal(mode, data = null) {
                this.mode = mode;
                this.isOpen = true;
                this.errors = {};

                if (mode === 'create') {
                    this.formAction = "{{ route('categories.store') }}";
                    this.form = { name: '', description: '', attributes: [] };
                } else if (mode === 'edit' && data) {
                    this.formAction = `/categories/${data.id}`;
                    this.form = {
                        name: data.name ?? '',
                        description: data.description ?? '',
                        attributes: data.attributes ?
                            data.attributes.map(a => typeof a === 'object' ? a.name : a) : []
                    };
                }
            },

            closeModal() { this.isOpen = false; },
            addAttribute() { this.form.attributes.push(''); },
            removeAttribute(index) { this.form.attributes.splice(index, 1); },

            submitForm(event) {
                if (!this.form.name.trim()) {
                    this.errors.name = true;
                    return;
                }
                event.target.submit();
            }
        }
    }
</script>

@endsection
