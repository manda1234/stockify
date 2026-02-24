@extends('layouts.app')

@section('content')
<div x-data="categoryModal()"
     class="max-w-7xl mx-auto px-6 py-8">

    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-bold">Manajemen Kategori</h1>

        <button @click="openModal('create')"
                class="px-5 py-2.5 bg-black text-white rounded-xl text-sm font-semibold">
            + Tambah Kategori
        </button>
    </div>

    <!-- Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach ($categories as $category)
        <div class="bg-white rounded-2xl border border-gray-100 p-6 flex flex-col justify-between">

            <div>
                <!-- Icon + Title -->
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                            📦
                        </div>
                        <div>
                            <h3 class="font-semibold text-black">
                                {{ $category->name }}
                            </h3>
                            <span class="text-xs text-gray-400">
                                {{ $category->products_count ?? 0 }} Produk
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <p class="text-sm text-gray-500 mb-4">
                    {{ $category->description }}
                </p>

                <!-- Attributes -->
                <div class="flex flex-wrap gap-2 mb-6">
                    @foreach ($category->attributes ?? [] as $attr)
                    <span class="text-xs bg-gray-100 text-gray-600 px-3 py-1 rounded-full">
                        {{ $attr['name'] ?? $attr }}
                    </span>
                    @endforeach
                </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-3">

                <button @click='openModal("edit", {{ json_encode($category) }})'
                        class="flex-1 border border-gray-200 rounded-xl py-2 text-sm font-medium">
                    Edit
                </button>

                <form action="{{ route('categories.destroy', $category->id) }}"
                      method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="w-10 h-10 bg-red-50 text-red-600 rounded-xl">
                        ✕
                    </button>
                </form>

            </div>

        </div>
        @endforeach

    </div>


    <!-- ========================= MODAL ========================= -->

    <div x-show="isOpen"
         x-transition
         class="fixed inset-0 z-50 flex items-center justify-center">

        <!-- Overlay -->
        <div @click="closeModal()"
             class="absolute inset-0 bg-black/50"></div>

        <!-- Box -->
        <div @click.stop
             class="relative z-50 w-full max-w-lg bg-white rounded-3xl p-8 max-h-[90vh] overflow-y-auto">

            <!-- Close -->
            <button @click="closeModal()"
                    class="absolute top-5 right-5 text-gray-500">
                ✕
            </button>

            <h2 class="text-xl font-bold mb-6"
                x-text="mode === 'create' ? 'Tambah Kategori' : 'Edit Kategori'">
            </h2>

            <form :action="formAction"
                  method="POST"
                  @submit.prevent="submitForm($event)">

                @csrf
                <template x-if="mode === 'edit'">
                    <input type="hidden"
                           name="_method"
                           value="PUT">
                </template>

                <div class="space-y-6">

                    <!-- Nama -->
                    <div>
                        <label class="block text-[10px] uppercase font-semibold mb-2">
                            Nama Kategori
                        </label>

                        <input type="text"
                               name="name"
                               x-model="form.name"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-gray-400">

                        <p x-show="errors.name"
                           class="text-xs text-red-500 mt-1">
                            Nama kategori wajib diisi.
                        </p>
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label class="block text-[10px] uppercase font-semibold mb-2">
                            Deskripsi
                        </label>

                        <textarea name="description"
                                  rows="3"
                                  x-model="form.description"
                                  class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm resize-none focus:outline-none focus:border-gray-400">
                        </textarea>
                    </div>

                    <!-- Atribut -->
                    <div>
                        <label class="block text-[10px] uppercase font-semibold mb-3">
                            Atribut
                        </label>

                        <template x-for="(attr, index) in form.attributes"
                                  :key="index">
                            <div class="flex items-center gap-3 mb-3">
                                <input type="text"
                                       name="attributes[]"
                                       x-model="form.attributes[index]"
                                       class="flex-1 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-gray-400">

                                <button type="button"
                                        @click="removeAttribute(index)"
                                        class="w-9 h-9 flex items-center justify-center rounded-xl bg-red-50 text-red-600">
                                    ✕
                                </button>
                            </div>
                        </template>

                        <button type="button"
                                @click="addAttribute()"
                                class="text-sm font-medium">
                            + Tambah Atribut
                        </button>
                    </div>

                    <!-- Footer -->
                    <div class="flex justify-end gap-3 pt-4">
                        <button type="button"
                                @click="closeModal()"
                                class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm">
                            Batal
                        </button>

                        <button type="submit"
                                class="px-5 py-2.5 bg-black text-white rounded-xl text-sm font-bold">
                            Simpan
                        </button>
                    </div>

                </div>

            </form>
        </div>
    </div>

</div>


<!-- ========================= ALPINE ========================= -->

<script>
    function categoryModal() {
        return {
            isOpen: false,
            mode: 'create',
            formAction: '',
            errors: {},
            form: {
                name: '',
                description: '',
                attributes: []
            },

            openModal(mode, data = null) {
                this.mode = mode
                this.errors = {}
                this.isOpen = true

                if (mode === 'create') {
                    this.formAction = "{{ route('categories.store') }}"
                    this.form = {
                        name: '',
                        description: '',
                        attributes: []
                    }
                }

                if (mode === 'edit' && data) {
                    this.formAction = `/categories/${data.id}`
                    this.form = {
                        name: data.name ?? '',
                        description: data.description ?? '',
                        attributes: data.attributes ?
                            data.attributes.map(a => a.name ?? a) : []
                    }
                }
            },

            closeModal() {
                this.isOpen = false
                this.form = {
                    name: '',
                    description: '',
                    attributes: []
                }
                this.errors = {}
            },

            addAttribute() {
                this.form.attributes.push('')
            },

            removeAttribute(index) {
                this.form.attributes.splice(index, 1)
            },

            submitForm(event) {
                if (!this.form.name.trim()) {
                    this.errors.name = true
                    return
                }

                this.errors = {}
                event.target.submit()
            }
        }
    }
</script>
@endsection
