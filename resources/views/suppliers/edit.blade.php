@extends('layouts.app')

@section('title', 'Edit Supplier')

@section('content')
<h1 class="text-3xl font-bold mb-6">Edit Supplier</h1>

<form action="{{ route('suppliers.update', $supplier->id) }}" method="POST"
      class="space-y-4 bg-white p-6 rounded shadow max-w-lg">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $supplier->name }}"
           class="w-full border p-2 rounded" required>

    <input type="text" name="phone" value="{{ $supplier->phone }}"
           class="w-full border p-2 rounded">

    <input type="email" name="email" value="{{ $supplier->email }}"
           class="w-full border p-2 rounded">

    <textarea name="address"
              class="w-full border p-2 rounded">{{ $supplier->address }}</textarea>

    <button class="px-4 py-2 bg-blue-600 text-white rounded">
        Update
    </button>
</form>
@endsection
