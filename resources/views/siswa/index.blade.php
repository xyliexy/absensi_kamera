@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Data Siswa</h1>
    <a href="{{ route('siswa.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Tambah Siswa
    </a>
</div>

<div class="bg-white rounded shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="px-4 py-3 text-left">No</th>
                <th class="px-4 py-3 text-left">NIS</th>
                <th class="px-4 py-3 text-left">Nama</th>
                <th class="px-4 py-3 text-left">Kelas</th>
                <th class="px-4 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($siswa as $index => $s)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">{{ $index + 1 }}</td>
                <td class="px-4 py-3">{{ $s->nis }}</td>
                <td class="px-4 py-3">{{ $s->nama }}</td>
                <td class="px-4 py-3">{{ $s->kelas->nama_kelas ?? '-' }}</td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('siswa.edit', $s->id) }}" class="text-blue-600 hover:underline">Edit</a>
                    <form action="{{ route('siswa.destroy', $s->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-4 py-6 text-center text-gray-400">Belum ada data siswa</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection