@extends('layouts.app')

@section('title', 'Daftar Wajah Siswa')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Daftar Wajah Siswa</h1>

    <div class="bg-white rounded shadow p-6 mb-6">
        <p class="text-sm text-gray-600 mb-4">Pilih siswa lalu klik "Proses Wajah" untuk mendaftarkan data wajahnya ke sistem.</p>

        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3 text-left">Nama</th>
                    <th class="px-4 py-3 text-left">Foto</th>
                    <th class="px-4 py-3 text-left">Status Wajah</th>
                    <th class="px-4 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($siswa as $s)
                <tr>
                    <td class="px-4 py-3">{{ $s->nama }}</td>
                    <td class="px-4 py-3">
                        @if($s->foto_wajah)
                        <img src="{{ asset('storage/' . $s->foto_wajah) }}" class="w-12 h-12 object-cover rounded">
                        @else
                        <span class="text-gray-400 text-xs">Belum ada foto</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if($s->face_encoding)
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Terdaftar</span>
                        @else
                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">Belum terdaftar</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if($s->foto_wajah)
                        <button onclick="prosesWajah({{ $s->id }}, '{{ asset('storage/' . $s->foto_wajah) }}')"
                            class="bg-blue-600 text-white px-3 py-1 rounded text-xs hover:bg-blue-700">
                            Proses Wajah
                        </button>
                        @else
                        <span class="text-gray-400 text-xs">Upload foto dulu</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-4 py-6 text-center text-gray-400">Belum ada data siswa</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="{{ asset('js/face-api/face-api.min.js') }}"></script>
<script>
    const MODEL_URL = '{{ asset("js/face-api/weights") }}';

    async function loadModels() {
        await faceapi.nets.ssdMobilenetv1.loadFromUri(MODEL_URL);
        await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);
        await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);
        console.log('Model siap!');
    }

    async function prosesWajah(siswaId, fotoUrl) {
        const btn = event.target;
        btn.textContent = 'Memproses...';
        btn.disabled = true;

        const img = await faceapi.fetchImage(fotoUrl);
        const detection = await faceapi
            .detectSingleFace(img)
            .withFaceLandmarks()
            .withFaceDescriptor();

        if (!detection) {
            alert('Wajah tidak terdeteksi di foto ini! Coba ganti foto yang lebih jelas.');
            btn.textContent = 'Proses Wajah';
            btn.disabled = false;
            return;
        }

        const encoding = Array.from(detection.descriptor);

        const response = await fetch('/siswa/' + siswaId + '/simpan-encoding', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                encoding: encoding
            })
        });

        const data = await response.json();
        if (data.success) {
            btn.textContent = 'Berhasil!';
            btn.classList.remove('bg-blue-600');
            btn.classList.add('bg-green-600');
            location.reload();
        } else {
            alert('Gagal menyimpan encoding!');
            btn.textContent = 'Proses Wajah';
            btn.disabled = false;
        }
    }

    loadModels();
</script>
@endsection