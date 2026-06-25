@extends('layouts.app')

@section('title', 'Tambah Kelas')

@section('content')
<div class="max-w-xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Tambah Kelas</h1>

    <div class="bg-white rounded shadow p-6">
        <form action="{{ route('kelas.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-sm text-gray-600 mb-1">Nama Kelas</label>
                <input type="text" name="nama_kelas" class="w-full border rounded px-3 py-2 text-sm" placeholder="Contoh: X RPL 1" required>
            </div>

            <div class="mb-6">
                <label class="block text-sm text-gray-600 mb-1">Tingkat</label>
                <select name="tingkat" class="w-full border rounded px-3 py-2 text-sm" required>
                    <option value="">-- Pilih Tingkat --</option>
                    <option value="X">X</option>
                    <option value="XI">XI</option>
                    <option value="XII">XII</option>
                </select>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                    Simpan
                </button>
                <a href="{{ route('kelas.index') }}" class="px-4 py-2 rounded border text-sm text-gray-600 hover:bg-gray-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection