<?php

namespace App\Http\Controllers\Dashboardmahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Harga;
use App\Models\Mahasiswa;
use App\Models\Otpkontrakasrama;
use App\Models\Pengajuanasrama;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class MainController extends Controller
{
    public function register()
    {
        if (request()->ajax()) {
            $apiUsers = Mahasiswa::getAllMahasiswa()->keyBy('identifier');
            $mahasiswa = $apiUsers[auth()->user()->identifier] ?? null;

            // dd($mahasiswa['bill_to_type']['name']);
            $penyewa = null;
            if ($mahasiswa) {
                // api penyewa
                $response = Http::get('https://siakad.ubtsu.ac.id/api/mahasiswa');
                if (!$response->successful()) {
                    return response()->json([
                        'status' => 400,
                        'message' => 'Gagal mengambil data mata mahasiswa!',
                        'icon' => 'warning'
                    ]);
                }

                // data penyewa
                $datapenyewa = $response->json();
                $data = $datapenyewa['data'] ?? [];
                $data_penyewa = collect($data)->firstWhere('nim', auth()->user()->identifier);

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
                    'nama_bill_to' => $data_penyewa['bill_to_type']['name'],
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
                return response()->json([
                    'status' => 500,
                    'message' => 'Error',
                    'icon' => 'error'
                ]);
            }

            try {
                DB::beginTransaction();

                // Data pengajuan (JSON)
                $data_pengajuan = request()->input('data_pengajuan');

                // Decode JSON menjadi array
                $data_pengajuan = json_decode($data_pengajuan, true);

                // Data identitas
                $identitas = $data_pengajuan['identitas'] ?? [];

                $no_hp = $identitas['no_hp'] ?? null;

                $nama_orangtua1 = $identitas['nama_orangtua1'] ?? null;
                $hubungan_orangtua1 = $identitas['hubungan_orangtua1'] ?? null;
                $no_hp_orangtua1 = $identitas['no_hp_orangtua1'] ?? null;
                $alamat_orangtua1 = $identitas['alamat_orangtua1'] ?? null;

                $nama_orangtua2 = $identitas['nama_orangtua2'] ?? null;
                $hubungan_orangtua2 = $identitas['hubungan_orangtua2'] ?? null;
                $no_hp_orangtua2 = $identitas['no_hp_orangtua2'] ?? null;
                $alamat_orangtua2 = $identitas['alamat_orangtua2'] ?? null;

                $tipe_asrama = $identitas['tipe_asrama'] ?? null;
                $kebutuhan_khusus = $identitas['kebutuhan_khusus'] ?? null;
                $metode_persetujuan = $identitas['metode_persetujuan'] ?? null;

                $jangka_pembayaran = $identitas['jangka_pembayaran'] ?? null;
                // $bank_id = $identitas['bank_id'] ?? null;

                // Data pembayaran
                $pembayaran = $data_pengajuan['pembayaran'] ?? [];

                $pembayaran_bulan = $pembayaran['pembayaran_bulan'] ?? 0;
                $biaya_sewa_per_bulan = $pembayaran['biaya_sewa_per_bulan'] ?? 0;
                $total_sewa = $pembayaran['total_sewa'] ?? 0;

                $rincian_tarif = Harga::where('tagih_id', 2)->get();
                $total_tarif = $rincian_tarif->sum('harga');

                $total_pembayaran = $pembayaran['total_pembayaran'] ?? 0;

                $nomor_pendaftaran = $penyewa['nim'] ?? null;
                $nama_bill_to = $penyewa['nama_bill_to'] ?? null;
                $angkatan = $penyewa['angkatan'] ?? null;
                $nama = $penyewa['namalengkap'] ?? null;
                $no_ktp = $penyewa['noktp'] ?? null;
                $tanggal_lahir = $penyewa['tanggal_lahir'] ?? null;
                $prodi = $penyewa['prodi'] ?? null;
                $email = $identitas['email'] ?? null;
                $jenis_kelamin = $identitas['jenis_kelamin'] ?? null;
                $agama = $identitas['agama'] ?? null;
                $provinsi = $identitas['provinsi'] ?? null;
                $kabupaten = $identitas['kabupaten'] ?? null;
                $kode_pos = $identitas['kode_pos'] ?? null;
                $alamat = $identitas['alamat'] ?? null;

                // Generate no pengajuan
                $tahun = date('Y');
                $bulan = date('m');
                $tanggal = date('d');
                $infoterakhir = Pengajuanasrama::orderBy('created_at', 'DESC')->first();

                if ($infoterakhir) {
                    $tahunterakhir = Carbon::parse($infoterakhir->created_at)->format('Y') ?? 0;
                    $bulanterakhir = Carbon::parse($infoterakhir->created_at)->format('m') ?? 0;
                    $tanggalterakhir = Carbon::parse($infoterakhir->created_at)->format('d') ?? 0;
                    $nomor = substr($infoterakhir->no_pengajuan, 6);

                    if ($tahun != $tahunterakhir || $bulan != $bulanterakhir || $tanggal != $tanggalterakhir) {
                        $nomor = 0;
                    }
                } else {
                    $nomor = 0;
                }

                // yymmddxxxxxx
                $no_pengajuan = sprintf('%02d%02d%02d%06d', date('y'), $bulan, $tanggal, $nomor + 1);

                // Generate kode unik 001-200 per hari
                do {
                    $kode_unik = random_int(1, 200);

                    $cek_kode = Pengajuanasrama::where('kode_unik', $kode_unik)
                        ->whereDate('created_at', Carbon::now())
                        ->lockForUpdate()
                        ->exists();
                } while ($cek_kode);

                $kode_unik = str_pad($kode_unik, 3, '0', STR_PAD_LEFT);

                $data_insert = [
                    'no_pengajuan' => $no_pengajuan,
                    'angkatan' => $angkatan,
                    'pendaftaran_dari' => 'Akun SSO',
                    'tanggal_lahir' => $tanggal_lahir,

                    // Data mahasiswa
                    'nim' => $nomor_pendaftaran,
                    'nama_bill_to' => $nama_bill_to,
                    'nama' => $nama,
                    'email' => $email,
                    'no_ktp' => $no_ktp,
                    'alamat' => $alamat,
                    'provinsi' => $provinsi,
                    'kabupaten' => $kabupaten,
                    'kode_pos' => $kode_pos,
                    'jenis_kelamin' => $jenis_kelamin,
                    'agama' => $agama,
                    'prodi' => $prodi,
                    'no_hp' => $no_hp,

                    // Orang tua / wali 1
                    'nama_orangtua1' => $nama_orangtua1,
                    'hubungan_orangtua1' => $hubungan_orangtua1,
                    'no_hp_orangtua1' => $no_hp_orangtua1,
                    'alamat_orangtua1' => $alamat_orangtua1,

                    // Orang tua / wali 2
                    'nama_orangtua2' => $nama_orangtua2,
                    'hubungan_orangtua2' => $hubungan_orangtua2,
                    'no_hp_orangtua2' => $no_hp_orangtua2,
                    'alamat_orangtua2' => $alamat_orangtua2,

                    // Data asrama
                    'tipe_asrama' => $tipe_asrama,
                    'kebutuhan_khusus' => $kebutuhan_khusus,
                    'metode_persetujuan' => $metode_persetujuan,

                    // Pembayaran
                    'jangka_pembayaran' => $jangka_pembayaran,
                    'pembayaran_bulan' => $pembayaran_bulan,
                    'biaya_sewa_per_bulan' => $biaya_sewa_per_bulan,
                    'total_sewa' => $total_sewa,
                    'total_tarif' => $total_tarif,
                    'kode_unik' => $kode_unik,
                    'total_pembayaran' => $total_pembayaran + $total_tarif + $kode_unik,

                    'status_pengajuan' => 'Menunggu Pembayaran',
                ];

                // Simpan data pengajuan
                $pengajuan = Pengajuanasrama::create($data_insert);

                if ($pengajuan) {
                    $harga_sewa_kamar = Harga::where('id', 1)->first();
                    $pengajuan->tarif()->create([
                        'no_pengajuan' => $no_pengajuan,
                        'tarif_id' => $harga_sewa_kamar->id,
                        'nama_tarif' => 'asrama',
                        'nominal' => $harga_sewa_kamar->harga,
                        'qty' => $identitas['jangka_pembayaran'],
                        'total_nominal' => $pembayaran['total_sewa'],
                    ]);

                    // Simpan rincian tarif
                    foreach ($rincian_tarif as $tarif) {
                        $pengajuan->tarif()->create([
                            'no_pengajuan' => $no_pengajuan,
                            'tarif_id' => $tarif->id,
                            'nama_tarif' => $tarif->nama_tagihan,
                            'nominal' => $tarif->harga,
                            'total_nominal' => $tarif->harga,
                        ]);
                    }

                    $time = time();
                    $basePath = $_SERVER['DOCUMENT_ROOT'] . "/img/pengajuanasrama/$no_pengajuan";

                    // Foto KTP
                    $fotoktpName = null;
                    if (request()->hasFile('foto_ktp')) {
                        $foto_ktp = request()->file('foto_ktp');

                        $path = "$basePath/ktp/";

                        if (!file_exists($path)) {
                            mkdir($path, 0777, true);
                        }

                        $fotoktpName = $time . '.' . $foto_ktp->getClientOriginalExtension();

                        $foto_ktp->move($path, $fotoktpName);
                    }

                    // Foto Selfie
                    $fotoselfiName = null;
                    if (request()->hasFile('foto_selfi')) {
                        $foto_selfi = request()->file('foto_selfi');

                        $path = "$basePath/selfi/";

                        if (!file_exists($path)) {
                            mkdir($path, 0777, true);
                        }

                        $fotoselfiName = $time . '.' . $foto_selfi->getClientOriginalExtension();

                        $foto_selfi->move($path, $fotoselfiName);
                    }

                    // Update database
                    Pengajuanasrama::where('no_pengajuan', $no_pengajuan)->update([
                        'foto_ktp' => $fotoktpName,
                        'foto_selfi' => $fotoselfiName,
                    ]);

                    DB::commit();
                    return response()->json([
                        'status' => 200,
                        'message' => 'Pengajuan skema pembayaran berhasil diajukan',
                        'icon' => 'success',
                        'no_pengajuan' => $no_pengajuan,
                    ]);
                }
            } catch (Exception $e) {
                DB::rollBack();

                return response()->json([
                    'status' => 500,
                    'message' => $e->getMessage(),
                    'icon' => 'error'
                ]);
            }
        }
    }
    public function pembayaran()
    {
        if (request()->ajax()) {
            try {
                DB::beginTransaction();

                $no_pengajuan = request()->input('no_pengajuan');
                $bank_id = request()->input('bank_id');
                $nama_bank = request()->input('nama_bank');
                $nomor_rekening = request()->input('nomor_rekening');
                $nama_pemilik = request()->input('nama_pemilik');

                $time = time();
                $basePath = $_SERVER['DOCUMENT_ROOT'] . "/img/pengajuanasrama/$no_pengajuan";

                // foto ktp
                $buktipembayaranName = NULL;
                if (request()->hasFile('bukti_pembayaran')) {
                    $bukti_pembayaran = request()->file('bukti_pembayaran');
                    $path = "$basePath/bukti_pembayaran/";
                    if (!file_exists($path)) {
                        mkdir($path, 0777, true);
                    }
                    $buktipembayaranName = $time . '.' . $bukti_pembayaran->getClientOriginalExtension();

                    $bukti_pembayaran->move($path, $buktipembayaranName);
                }

                Pengajuanasrama::where('no_pengajuan', $no_pengajuan)->update([
                    'bank_id' => $bank_id,
                    'nama_bank' => $nama_bank,
                    'nomor_rekening' => $nomor_rekening,
                    'nama_pemilik' => $nama_pemilik,
                    'tanggal_pembayaran' => Carbon::now(),
                    'bukti_pembayaran' => $buktipembayaranName,
                    'status_pengajuan' => 'Menunggu Verifikasi Pembayaran',
                ]);

                DB::commit();
                return response()->json([
                    'status' => 200,
                    'message' => 'Pembayaran berhasil diajukan',
                    'icon' => 'success',
                    'no_pengajuan' => $no_pengajuan,
                ]);
            } catch (Exception $e) {
                DB::rollBack();

                return response()->json([
                    'status' => 500,
                    'message' => $e->getMessage(),
                    'icon' => 'error'
                ]);
            }
        }
    }
    public function kirimotp()
    {
        if (request()->ajax()) {
            try {
                DB::beginTransaction();

                $no_pengajuan = request()->input('no_pengajuan');
                $nomor_wa = request()->input('nomor_wa');

                $kode_otp = (string) random_int(100000, 999999);

                // kirim kode otp
                $response = Http::withHeaders([
                    'Authorization' => env('FONNTE_TOKEN'),
                ])->asForm()->post('https://api.fonnte.com/send', [
                    'target' => $nomor_wa,
                    'message' => "Kode OTP Anda adalah: {$kode_otp}. Kode berlaku selama 5 menit. Jangan berikan kode ini kepada siapa pun.",
                ]);

                $result = $response->json();

                // cek response API Fonnte
                if (!$response->successful() || ($result['status'] ?? false) !== true) {
                    DB::rollBack();

                    return response()->json([
                        'status' => 500,
                        'message' => 'Gagal mengirim OTP WhatsApp, hubungi Admin Asrama!',
                        'icon' => 'error'
                    ]);
                }

                Pengajuanasrama::where('no_pengajuan', $no_pengajuan)->update([
                    'no_hp' => $nomor_wa,
                ]);

                // Simpan OTP ke database
                OtpKontrakAsrama::create([
                    'no_pengajuan' => $no_pengajuan,
                    'nomor_wa' => $nomor_wa,
                    'kode_otp' => $kode_otp,
                    'expired_at' => now()->addMinutes(5),
                    'verified_at' => null,
                ]);

                DB::commit();
                return response()->json([
                    'status' => 200,
                    'message' => 'OTP berhasil dibuat dan disimpan!',
                    'icon' => 'success',
                    'no_pengajuan' => $no_pengajuan,
                ]);
            } catch (Exception $e) {
                DB::rollBack();

                return response()->json([
                    'status' => 500,
                    'message' => $e->getMessage(),
                    'icon' => 'error'
                ]);
            }
        }
    }
    public function verifikasiotp()
    {
        if (request()->ajax()) {
            try {
                DB::beginTransaction();

                $no_pengajuan = request()->input('no_pengajuan');
                $nomor_wa = request()->input('nomor_wa');
                $kode_otp = request()->input('kode_otp');

                $otp = OtpKontrakAsrama::where('no_pengajuan', $no_pengajuan)
                    ->where('nomor_wa', $nomor_wa)
                    ->latest('id')
                    ->lockForUpdate()
                    ->first();

                if (!$otp) {
                    DB::rollBack();

                    return response()->json([
                        'status' => 400,
                        'message' => 'Kode OTP tidak ditemukan!',
                        'icon' => 'error'
                    ]);
                }

                if ($otp->verified_at != null) {
                    DB::rollBack();

                    return response()->json([
                        'status' => 400,
                        'message' => 'Kode OTP sudah pernah digunakan!',
                        'icon' => 'error'
                    ]);
                }

                if (now()->greaterThan($otp->expired_at)) {
                    DB::rollBack();

                    return response()->json([
                        'status' => 400,
                        'message' => 'Kode OTP sudah kedaluwarsa!',
                        'icon' => 'error'
                    ]);
                }

                if ($kode_otp != $otp->kode_otp) {
                    DB::rollBack();

                    return response()->json([
                        'status' => 400,
                        'message' => 'Kode OTP yang Anda masukkan salah!',
                        'icon' => 'error'
                    ]);
                }

                $otp->update([
                    'verified_at' => now()
                ]);

                DB::commit();

                return response()->json([
                    'status' => 200,
                    'message' => 'Verifikasi OTP berhasil!',
                    'icon' => 'success',
                    'no_pengajuan' => $no_pengajuan,
                ]);
            } catch (Exception $e) {
                DB::rollBack();

                return response()->json([
                    'status' => 500,
                    'message' => $e->getMessage(),
                    'icon' => 'error'
                ]);
            }
        }
    }
    public function kontrakasrama()
    {
        if (request()->ajax()) {
            try {
                DB::beginTransaction();

                $no_pengajuan = request()->input('no_pengajuan');

                Pengajuanasrama::where('no_pengajuan', $no_pengajuan)->update([
                    'tanggal_persetujuan_kontrak_asrama' => Carbon::now(),
                    'persetujuan_kontrak_asrama' => 1,
                    'status_pengajuan' => 'Kontrak Asrama Disetujui',
                ]);

                DB::commit();
                return response()->json([
                    'status' => 200,
                    'message' => 'Kontrak Asrama dan Fakta Integritas berhasil disetujui',
                    'icon' => 'success',
                    'no_pengajuan' => $no_pengajuan,
                ]);
            } catch (Exception $e) {
                DB::rollBack();

                return response()->json([
                    'status' => 500,
                    'message' => $e->getMessage(),
                    'icon' => 'error'
                ]);
            }
        }
    }
}
