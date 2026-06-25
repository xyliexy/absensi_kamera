<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Siswa;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index()
    {
        $absensi = Absensi::with('siswa')->latest()->get();
        return view('absensi.index', compact('absensi'));
    }

    public function create()
    {
        $siswa = Siswa::all();
        return view('absensi.create', compact('siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id'  => 'required',
            'tanggal'   => 'required|date',
            'jam_masuk' => 'required',
            'status'    => 'required|in:hadir,terlambat,absen',
        ]);

        Absensi::create([
            'siswa_id'       => $request->siswa_id,
            'tanggal'        => $request->tanggal,
            'jam_masuk'      => $request->jam_masuk,
            'status'         => $request->status,
            'notif_terkirim' => false,
        ]);

        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil dicatat!');
    }

    public function destroy(string $id)
    {
        $absensi = Absensi::findOrFail($id);
        $absensi->delete();

        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil dihapus!');
    }

    public function kamera()
    {
        $siswa = Siswa::whereNotNull('foto_wajah')->get();
        return view('absensi.kamera', compact('siswa'));
    }

    public function simpanOtomatis(Request $request)
    {
        $today = now()->toDateString();

        $existing = Absensi::where('siswa_id', $request->siswa_id)
            ->where('tanggal', $today)
            ->first();

        if ($existing) {
            return response()->json(['success' => false, 'message' => 'Sudah absen hari ini']);
        }

        $absensi = Absensi::create([
            'siswa_id'       => $request->siswa_id,
            'tanggal'        => $today,
            'jam_masuk'      => $request->jam_masuk,
            'status'         => $request->status,
            'notif_terkirim' => false,
        ]);

        $this->kirimNotifikasiWA($request->siswa_id, $request->status, $request->jam_masuk);

        $absensi->update(['notif_terkirim' => true]);

        return response()->json(['success' => true]);
    }

    private function kirimNotifikasiWA($siswaId, $status, $jamMasuk)
    {
        $siswa = Siswa::with('orangTua')->find($siswaId);

        if (!$siswa || !$siswa->orangTua) return;

        $noWa = $siswa->orangTua->no_wa;
        $nama = $siswa->nama;
        $tanggal = now()->format('d/m/Y');

        $pesan = "Yth. Orang Tua/Wali dari *{$nama}*\n\n";
        $pesan .= "Kami informasikan bahwa:\n";
        $pesan .= "Tanggal: {$tanggal}\n";
        $pesan .= "Jam Masuk: {$jamMasuk}\n";
        $pesan .= "Status: *" . strtoupper($status) . "*\n\n";
        $pesan .= "Terima kasih.";

        $token = env('FONNTE_TOKEN');

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => [
                'target' => $noWa,
                'message' => $pesan,
            ],
            CURLOPT_HTTPHEADER => [
                'Authorization: ' . $token,
            ],
        ]);

        curl_exec($curl);
        curl_close($curl);
    }
}
