@extends('layouts.app')

@section('title', 'Data Absensi')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Data Absensi</h1>
    <div class="flex gap-3">
        <a href="{{ route('absensi.kamera') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Buka Kamera
        </a>
        <a href="{{ route('absensi.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Tambah Absensi
        </a>
    </div>
</div>

<div class="bg-white rounded shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="px-4 py-3 text-left">No</th>
                <th class="px-4 py-3 text-left">Nama Siswa</th>
                <th class="px-4 py-3 text-left">Tanggal</th>
                <th class="px-4 py-3 text-left">Jam Masuk</th>
                <th class="px-4 py-3 text-left">Status</th>
                <th class="px-4 py-3 text-left">Notif WA</th>
                <th class="px-4 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($absensi as $index => $a)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">{{ $index + 1 }}</td>
                <td class="px-4 py-3">{{ $a->siswa->nama ?? '-' }}</td>
                <td class="px-4 py-3">{{ $a->tanggal }}</td>
                <td class="px-4 py-3">{{ $a->jam_masuk }}</td>
                <td class="px-4 py-3">
                    @if($a->status == 'hadir')
                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Hadir</span>
                    @elseif($a->status == 'terlambat')
                    <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">Terlambat</span>
                    @else
                    <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">Absen</span>
                    @endif
                </td>
                <td class="px-4 py-3">
                    @if($a->notif_terkirim)
                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Terkirim</span>
                    @else
                    <span class="bg-gray-100 text-gray-500 px-2 py-1 rounded text-xs">Belum</span>
                    @endif
                </td>
                <td class="px-4 py-3">
                    <form action="{{ route('absensi.destroy', $a->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline text-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-4 py-6 text-center text-gray-400">Belum ada data absensi</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection