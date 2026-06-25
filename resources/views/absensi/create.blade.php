@extends('layouts.app')

@section('title', 'Tambah Absensi')

@section('content')
<div class="max-w-xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Tambah Absensi</h1>

    <div class="bg-white rounded shadow p-6">
        <form action="{{ route('absensi.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-sm text-gray-600 mb-1">Siswa</label>
                <select name="siswa_id" class="w-full border rounded px-3 py-2 text-sm" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswa as $s)
                    <option value="{{ $s->id }}">{{ $s->nama }} - {{ $s->kelas->nama_kelas ?? '-' }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm text-gray-600 mb-1">Tanggal</label>
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="w-full border rounded px-3 py-2 text-sm" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm text-gray-600 mb-1">Jam Masuk</label>
                <input type="time" name="jam_masuk" value="{{ date('H:i') }}" class="w-full border rounded px-3 py-2 text-sm" required>
            </div>

            <div class="mb-6">
                <label class="block text-sm text-gray-600 mb-1">Status</label>
                <select name="status" class="w-full border rounded px-3 py-2 text-sm" required>
                    <option value="hadir">Hadir</option>
                    <option value="terlambat">Terlambat</option>
                    <option value="absen">Absen</option>
                </select>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                    Simpan
                </button>
                <a href="{{ route('absensi.index') }}" class="px-4 py-2 rounded border text-sm text-gray-600 hover:bg-gray-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection