@extends('layouts.app')

@section('title', 'Edit Siswa')

@section('content')
<div class="max-w-xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Siswa</h1>

    <div class="bg-white rounded shadow p-6">
        <form action="{{ route('siswa.update', $siswa->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm text-gray-600 mb-1">NIS</label>
                <input type="text" name="nis" value="{{ $siswa->nis }}" class="w-full border rounded px-3 py-2 text-sm" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm text-gray-600 mb-1">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ $siswa->nama }}" class="w-full border rounded px-3 py-2 text-sm" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm text-gray-600 mb-1">Kelas</label>
                <select name="kelas_id" class="w-full border rounded px-3 py-2 text-sm" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelas as $k)
                    <option value="{{ $k->id }}" {{ $siswa->kelas_id == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kelas }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-sm text-gray-600 mb-1">Foto Wajah</label>
                @if($siswa->foto_wajah)
                <img src="{{ asset('storage/' . $siswa->foto_wajah) }}" class="w-24 h-24 object-cover rounded mb-2">
                @endif
                <input type="file" name="foto_wajah" accept="image/*" class="w-full text-sm">
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                    Update
                </button>
                <a href="{{ route('siswa.index') }}" class="px-4 py-2 rounded border text-sm text-gray-600 hover:bg-gray-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection