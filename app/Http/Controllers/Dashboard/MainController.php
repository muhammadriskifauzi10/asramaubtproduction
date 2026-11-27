<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\Pembayaran;
use App\Models\Pengajuanasrama;
use App\Models\Penyewa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class MainController extends Controller
{
    public function index()
    {
        if (auth()->user()->role_id == 8) {
            $apiUsers = Mahasiswa::getAllMahasiswa()->keyBy('identifier');
            $mahasiswa = $apiUsers[auth()->user()->identifier] ?? null;

            $penyewa = null;
            if ($mahasiswa) {
                // api mata prodi
                $response = Http::get(env('SIDARA_URL') . '/api/units');
                if (!$response->successful()) {
                    return response()->json([
                        'status' => 400,
                        'message' => 'Gagal mengambil data mata kuliah!',
                        'icon' => 'warning'
                    ]);
                }

                // data matakuliah
                $dataprodi = $response->json();
                $data = $dataprodi['data'] ?? [];
                $data_prodi = collect($data)->firstWhere('id', $mahasiswa['unit_id']);

                $penyewa = [
                    'id' => $mahasiswa['id'],
                    'jenis_penyewa' => 'mahasiswa',
                    'angkatan' => $mahasiswa['profile']['angkatan'] ?? null,
                    'namalengkap' => $mahasiswa['name'] ?? null,
                    'tanggal_lahir' => $mahasiswa['profile']['birth_date'] ?? null,
                    'provinsi' => $mahasiswa['profile']['province'] ?? null,
                    'kota' => $mahasiswa['profile']['city'] ?? null,
                    'kode_pos' => $mahasiswa['profile']['postal_code'] ?? null,
                    'email' => $mahasiswa['email'] ?? null,
                    'noktp' => $mahasiswa['nik'] ?? null,
                    'nohp' => $mahasiswa['phone'] ?? null,
                    'nim' => $mahasiswa['identifier'] ?? null,
                    'kip' => !empty($mahasiswa['profile']['no_kip']) ? 'kip' : 'nonkip',
                    'email' => $mahasiswa['email'] ?? null,
                    'jenis_kelamin' => $mahasiswa['profile']['gender'] ?? null,
                    'alamat' => $mahasiswa['profile']['street'] ?? null,
                    'nama_bill_to' => null,
                    'agama' => $mahasiswa['profile']['religion'] ?? null,
                    'prodi' => $data_prodi['name'] ?? '', // Sesuaikan jika data prodi tersedia
                    'status_asrama' => 0,
                    'status_catering' => 0,
                    'status' => $mahasiswa['status'] ?? null,
                    'operator_id' => null, // Sesuaikan jika tersedia di API
                    'created_at' => $mahasiswa['created_at'] ?? null,
                    'updated_at' => $mahasiswa['updated_at'] ?? null,
                ];
            } else {
                dd("Gagal terhubung ke API SIDARA!");
            }

            $pengajuan = Pengajuanasrama::where('nim', auth()->user()->identifier)->latest()->first();

            if ($pengajuan) {
                if ($pengajuan->status_pengajuan == "Menunggu Pembayaran") {
                    $data = [
                        'judul' => 'Menunggu Pembayaran',
                        'pengajuan' => $pengajuan,
                        'penyewa' => $penyewa
                    ];

                    return view('contents.dashboard_mahasiswa.pembayaran', $data);
                } else if ($pengajuan->status_pengajuan == "Menunggu Verifikasi Pembayaran") {
                    $data = [
                        'judul' => 'Menunggu Verifikasi Pembayaran',
                        'pengajuan' => $pengajuan,
                        'penyewa' => $penyewa
                    ];

                    return view('contents.dashboard_mahasiswa.verifikasipembayaran', $data);
                } else if ($pengajuan->status_pengajuan == "Pengajuan Kamar Disetujui") {
                    $data = [
                        'judul' => 'Kontrak Asrama',
                        'pengajuan' => $pengajuan,
                        'penyewa' => $penyewa
                    ];

                    return view('contents.dashboard_mahasiswa.kontrakasrama', $data);
                } else if ($pengajuan->status_pengajuan == "Kontrak Asrama Disetujui") {
                    $data = [
                        'judul' => 'E-Ticket',
                        'pengajuan' => $pengajuan,
                        'penyewa' => $penyewa
                    ];

                    return view('contents.dashboard_mahasiswa.etiket', $data);
                } else {
                    $data = [
                        'judul' => 'Registrasi',
                        'penyewa' => $penyewa
                    ];

                    return view('contents.dashboard_mahasiswa.registrasi', $data);
                }
            } else {
                $data = [
                    'judul' => 'Registrasi',
                    'penyewa' => $penyewa
                ];

                return view('contents.dashboard_mahasiswa.registrasi', $data);
            }
        } else {
            $data = [
                'judul' => 'Dasbor',
            ];
            return view('contents.dashboard.main', $data);
        }
    }
    public function logout(Request $request)
    {
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $logoutLink = config('services.sidara.url') . '/sso/logout?redirect_uri=' . urlencode(url('/'));

        return redirect()->away($logoutLink);
    }
}
