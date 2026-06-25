@extends('layouts.app')

@section('title', 'Data Kelas')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Data Kelas</h1>
    <a href="{{ route('kelas.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Tambah Kelas
    </a>
</div>

<div class="bg-white rounded shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="px-4 py-3 text-left">No</th>
                <th class="px-4 py-3 text-left">Nama Kelas</th>
                <th class="px-4 py-3 text-left">Tingkat</th>
                <th class="px-4 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($kelas as $index => $k)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">{{ $index + 1 }}</td>
                <td class="px-4 py-3">{{ $k->nama_kelas }}</td>
                <td class="px-4 py-3">{{ $k->tingkat }}</td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('kelas.edit', $k->id) }}" class="text-blue-600 hover:underline">Edit</a>
                    <form action="{{ route('kelas.destroy', $k->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-4 py-6 text-center text-gray-400">Belum ada data kelas</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection