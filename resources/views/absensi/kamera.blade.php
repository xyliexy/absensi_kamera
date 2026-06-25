@extends('layouts.app')

@section('title', 'Kamera Absensi')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Kamera Absensi</h1>

    <div class="bg-white rounded shadow p-6">
        <div id="status" class="mb-4 px-4 py-3 rounded bg-gray-100 text-gray-600 text-sm text-center">
            Memuat model deteksi wajah...
        </div>

        <div class="relative mb-4">
            <video id="video" width="100%" autoplay muted playsinline class="rounded border"></video>
            <canvas id="canvas" class="absolute top-0 left-0 w-full h-full"></canvas>
        </div>

        <div id="hasil" class="hidden bg-green-50 border border-green-200 rounded p-4 mb-4">
            <p class="text-green-700 font-medium text-sm" id="hasil-nama"></p>
            <p class="text-green-600 text-xs" id="hasil-info"></p>
        </div>

        <a href="{{ route('absensi.index') }}" class="text-sm text-gray-500 hover:underline">
            Kembali ke Data Absensi
        </a>
    </div>
</div>

<script src="{{ asset('js/face-api/face-api.min.js') }}"></script>

<script>
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const status = document.getElementById('status');
    const hasil = document.getElementById('hasil');
    const hasilNama = document.getElementById('hasil-nama');
    const hasilInfo = document.getElementById('hasil-info');
    const MODEL_URL = '{{ asset("js/face-api/weights") }}';
    let sudahAbsen = false;

    async function loadModels() {
        status.textContent = 'Memuat model AI... harap tunggu';
        await faceapi.nets.ssdMobilenetv1.loadFromUri(MODEL_URL);
        await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);
        await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);
        status.textContent = 'Model berhasil dimuat! Membuka kamera...';
        startCamera();
    }

    async function startCamera() {
        const stream = await navigator.mediaDevices.getUserMedia({
            video: true
        });
        video.srcObject = stream;
        video.onloadedmetadata = () => {
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            status.textContent = 'Kamera aktif! Arahkan wajah ke kamera...';
            detectFace();
        };
    }

    async function detectFace() {
        const detection = await faceapi
            .detectSingleFace(video)
            .withFaceLandmarks()
            .withFaceDescriptor();

        const ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        if (detection) {
            const dims = faceapi.matchDimensions(canvas, video, true);
            const resized = faceapi.resizeResults(detection, dims);
            faceapi.draw.drawDetections(canvas, resized);
            status.textContent = 'Wajah terdeteksi! Mencocokkan...';
            await matchFace(detection.descriptor);
        } else {
            status.textContent = 'Belum ada wajah terdeteksi...';
        }

        setTimeout(detectFace, 500);
    }

    async function matchFace(descriptor) {
        if (sudahAbsen) return;

        const response = await fetch('/siswa/get-encodings');
        const siswaList = await response.json();

        console.log('Jumlah siswa:', siswaList.length);

        for (const siswa of siswaList) {
            if (!siswa.face_encoding) continue;

            const encoding = JSON.parse(siswa.face_encoding);
            const labeledDescriptor = new faceapi.LabeledFaceDescriptors(
                siswa.nama,
                [new Float32Array(encoding)]
            );

            const matcher = new faceapi.FaceMatcher([labeledDescriptor], 0.6);
            const match = matcher.findBestMatch(descriptor);

            console.log('Match result:', match.label, match.distance);

            if (match.label !== 'unknown') {
                sudahAbsen = true;
                status.textContent = 'Wajah dikenali: ' + match.label + '! Mencatat absensi...';
                await simpanAbsensi(siswa.id, siswa.nama);
                return;
            }
        }

        status.textContent = 'Wajah tidak dikenali di database...';
    }

    async function simpanAbsensi(siswaId, namaSiswa) {
        const now = new Date();
        const jamMasuk = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');
        const status_absen = now.getHours() < 7 ? 'hadir' : 'terlambat';

        const response = await fetch('/absensi/simpan-otomatis', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                siswa_id: siswaId,
                jam_masuk: jamMasuk,
                status: status_absen
            })
        });

        const data = await response.json();
        if (data.success) {
            hasil.classList.remove('hidden');
            hasilNama.textContent = namaSiswa + ' berhasil absen!';
            hasilInfo.textContent = 'Status: ' + status_absen + ' | Jam: ' + jamMasuk;
            status.textContent = 'Absensi berhasil dicatat!';
        }
    }

    loadModels();
</script>
@endsection