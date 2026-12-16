<?php

namespace App\Http\Controllers\Dashboard\Booking\Pengajuankamar;

use App\Http\Controllers\Controller;
use App\Models\Harga;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Pembayarandetail;
use App\Models\Pengajuanasrama;
use App\Models\Pengajuantarifasrama;
use App\Models\Penyewa;
use App\Models\Transaksi;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MainController extends Controller
{
    public function index()
    {
        $data = [
            'judul' => 'Pengajuan Kamar',
        ];

        return view('contents.dashboard.booking.pengajuankamar.main', $data);
    }
    public function datatablepengajuankamar()
    {
        $dari_tanggal = request()->input('dari_tanggal');
        $sampai_tanggal = request()->input('sampai_tanggal');
        $pendaftaran_dari = request()->input('pendaftaran_dari');
        $status_pengajuan = request()->input('status_pengajuan');

        $pengajuankamar = Pengajuanasrama::when($dari_tanggal && $sampai_tanggal, function ($query) use ($dari_tanggal, $sampai_tanggal) {
            $query->whereDate('created_at', '>=', $dari_tanggal)
                ->whereDate('created_at', '<=', $sampai_tanggal);
        })
            ->when($pendaftaran_dari, function ($query) use ($pendaftaran_dari) {
                $query->where('pendaftaran_dari', $pendaftaran_dari);
            })
            ->when($status_pengajuan, function ($query) use ($status_pengajuan) {
                $query->where('status_pengajuan', $status_pengajuan);
            })
            ->orderby('created_at', 'DESC')->get();

        $output = [];
        $no = 1;
        foreach ($pengajuankamar as $row) {
            $aksi = '
            <div class="d-flex align-items-center justify-content-center gap-1">
                <a href="' . route('pengajuankamar.detail', encrypt($row->no_pengajuan)) . '" class="btn btn-info fw-bold d-flex align-items-center justify-content-center" data-bs-toggle="tooltip" title="Detail Pengajuan" style="width: 40px;">
                    <i class="fa fa-eye"></i>
                </a>
            </div>
            ';

            if ($row->status_pengajuan == 'Pengajuan Kamar Ditolak') {
                $status_pengajuan = '<span class="badge bg-danger">' . $row->status_pengajuan . '</span>';
            } elseif ($row->status_pengajuan == 'Pengajuan Kamar Disetujui') {
                $status_pengajuan = '<span class="badge bg-success">' . $row->status_pengajuan . '</span>';
            } else {
                $status_pengajuan = '<span class="badge bg-warning text-dark">' . $row->status_pengajuan . '</span>';
            }

            $output[] = [
                'aksi' => $aksi,
                'tanggal_pengajuan' => Carbon::parse($row->created_at)->format('d M Y H:i'),
                'no_pengajuan' => $row->no_pengajuan,
                'pendaftaran_dari' => $row->pendaftaran_dari,
                'nim' => $row->nim,
                'no_simaba' => $row->nomor_pendaftaran,
                'nama' => $row->nama,
                'no_ktp' => $row->no_ktp,
                'jenis_kelamin' => $row->jenis_kelamin,
                'prodi' => $row->prodi,
                'permintaan_kamar' => $row->tipe_asrama,
                'status' => '<strong>' . $status_pengajuan . '</strong>',
            ];
        }

        return response()->json([
            'data' => $output
        ]);
    }
    public function detail($no_pengajuan)
    {
        $no_pengajuan = decrypt($no_pengajuan);

        $pengajuan = Pengajuanasrama::where('no_pengajuan', $no_pengajuan)->first();
        $pengajuantarifasrama = Pengajuantarifasrama::where('no_pengajuan', $no_pengajuan)->get();

        $data = [
            'judul' => 'Pengajuan Kamar Detail',
            'pengajuan' => $pengajuan,
            'pengajuantarifasrama' => $pengajuantarifasrama,
        ];

        return view('contents.dashboard.booking.pengajuankamar.detail', $data);
    }
    public function scan()
    {
        $data = [
            'judul' => 'Scan Pengajuan Kamar',
        ];

        return view('contents.dashboard.booking.pengajuankamar.scan', $data);
    }
    public function onreject()
    {
        if (request()->all()) {
            $no_pengajuan = request()->input('no_pengajuan');
            try {
                DB::beginTransaction();

                Pengajuanasrama::where('no_pengajuan', $no_pengajuan)->update([
                    'status_pengajuan' => 'Pengajuan kamar ditolak'
                ]);

                DB::commit();
                return response()->json([
                    'status'  => 200,
                    'message'  => 'Pengajuan kamar Ditolak!',
                    'icon' => 'success'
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
    public function onapprove()
    {
        if (request()->all()) {
            $no_pengajuan = request()->input('no_pengajuan');
            $kamar = request()->input('kamar');
            try {
                DB::beginTransaction();

                $pengajuanasrama = Pengajuanasrama::where('no_pengajuan', $no_pengajuan)->first();



                if ($pengajuanasrama->pendaftaran_dari == "Akun Simaba") {
                    if (!Penyewa::where('nomor_pendaftaran_simaba', $pengajuanasrama->nomor_pendaftaran)->where('status_asrama', 0)->exists()) {
                        return response()->json([
                            'status' => 400,
                            'message' => 'Penyewa sedang aktif menyewa!',
                            'icon' => 'warning'
                        ]);
                    }

                    $penyewa = Penyewa::updateOrCreate(
                        [
                            'nomor_pendaftaran_simaba' => $pengajuanasrama->nomor_pendaftaran,
                        ],
                        [
                            'jenis_penyewa' => 'mahasiswa',
                            'angkatan' => $pengajuanasrama->angkatan,
                            'nim' => $pengajuanasrama->nim,
                            'nomor_pendaftaran_simaba' => $pengajuanasrama->nomor_pendaftaran,
                            'namalengkap' => $pengajuanasrama->nama,
                            'email' => $pengajuanasrama->email,
                            'no_ktp' => $pengajuanasrama->no_ktp,
                            'alamat' => $pengajuanasrama->alamat,
                            'provinsi' => $pengajuanasrama->provinsi,
                            'kabupaten' => $pengajuanasrama->kabupaten,
                            'kode_pos' => $pengajuanasrama->kode_pos,
                            'jenis_kelamin' => $pengajuanasrama->jenis_kelamin,
                            'agama' => $pengajuanasrama->agama,
                            'prodi' => $pengajuanasrama->prodi,
                            'nohp' => $pengajuanasrama->no_hp,

                            'namaorangtua1' => $pengajuanasrama->nama_orangtua1,
                            'hubunganorangtua1' => $pengajuanasrama->hubungan_orangtua1,
                            'nohporangtua1' => $pengajuanasrama->no_hp_orangtua1,
                            'alamatorangtua1' => $pengajuanasrama->alamat_orangtua1,

                            'namaorangtua2' => $pengajuanasrama->nama_orangtua2,
                            'hubunganorangtua2' => $pengajuanasrama->hubungan_orangtua2,
                            'nohporangtua2' => $pengajuanasrama->no_hp_orangtua2,
                            'alamatorangtua2' => $pengajuanasrama->alamat_orangtua2,

                            'metodepersetujuan' => $pengajuanasrama->metode_persetujuan,
                            'fotoktp' => $pengajuanasrama->foto_ktp,
                            'fotoselfie' => $pengajuanasrama->foto_selfi,

                            'nama_bill_to' => $pengajuanasrama->nama,
                            'operator_id' => auth()->user()->id,
                        ]
                    );
                } else {
                    if (!Penyewa::where('nim', $pengajuanasrama->nim)->where('status_asrama', 0)->exists()) {
                        return response()->json([
                            'status' => 400,
                            'message' => 'Penyewa sedang aktif menyewa!',
                            'icon' => 'warning'
                        ]);
                    }

                    $penyewa = Penyewa::updateOrCreate(
                        [
                            'nim' => $pengajuanasrama->nim,
                        ],
                        [

                            'jenis_penyewa' => 'mahasiswa',
                            'angkatan' => $pengajuanasrama->angkatan,
                            'namalengkap' => $pengajuanasrama->nama,
                            'email' => $pengajuanasrama->email,
                            'no_ktp' => $pengajuanasrama->no_ktp,
                            'alamat' => $pengajuanasrama->alamat,
                            'provinsi' => $pengajuanasrama->provinsi,
                            'kabupaten' => $pengajuanasrama->kabupaten,
                            'kode_pos' => $pengajuanasrama->kode_pos,
                            'jenis_kelamin' => $pengajuanasrama->jenis_kelamin,
                            'agama' => $pengajuanasrama->agama,
                            'prodi' => $pengajuanasrama->prodi,
                            'nohp' => $pengajuanasrama->no_hp,

                            'namaorangtua1' => $pengajuanasrama->nama_orangtua1,
                            'hubunganorangtua1' => $pengajuanasrama->hubungan_orangtua1,
                            'nohporangtua1' => $pengajuanasrama->no_hp_orangtua1,
                            'alamatorangtua1' => $pengajuanasrama->alamat_orangtua1,

                            'namaorangtua2' => $pengajuanasrama->nama_orangtua2,
                            'hubunganorangtua2' => $pengajuanasrama->hubungan_orangtua2,
                            'nohporangtua2' => $pengajuanasrama->no_hp_orangtua2,
                            'alamatorangtua2' => $pengajuanasrama->alamat_orangtua2,

                            'metodepersetujuan' => $pengajuanasrama->metode_persetujuan,
                            'fotoktp' => $pengajuanasrama->foto_ktp,
                            'fotoselfie' => $pengajuanasrama->foto_selfi,

                            'nama_bill_to' => $pengajuanasrama->nama,
                            'operator_id' => auth()->user()->id,
                        ]
                    );
                }

                $basePath = $_SERVER['DOCUMENT_ROOT'] . "/img/pengajuanasrama/$pengajuanasrama->no_pengajuan";
                $penyewaPath = $_SERVER['DOCUMENT_ROOT'] . "/img/penyewa/{$penyewa->id}/";

                if ($pengajuanasrama->pendaftaran_dari == "Akun Simaba") {
                    // Folder KTP
                    $ktpPath = "$penyewaPath/ktp/";
                    if (!file_exists($ktpPath)) {
                        mkdir($ktpPath, 0777, true);
                    }

                    // Folder Selfie
                    $selfiePath = "$penyewaPath/selfi/";
                    if (!file_exists($selfiePath)) {
                        mkdir($selfiePath, 0777, true);
                    }

                    // Copy foto KTP
                    if ($pengajuanasrama->foto_ktp) {
                        $sourceKtp = "$basePath/ktp/" . $pengajuanasrama->foto_ktp;

                        if (file_exists($sourceKtp)) {
                            copy(
                                $sourceKtp,
                                $ktpPath . $pengajuanasrama->foto_ktp
                            );
                        }
                    }

                    // Copy foto Selfie
                    if ($pengajuanasrama->foto_selfi) {
                        $sourceSelfie = "$basePath/selfi/" . $pengajuanasrama->foto_selfi;

                        if (file_exists($sourceSelfie)) {
                            copy(
                                $sourceSelfie,
                                $selfiePath . $pengajuanasrama->foto_selfi
                            );
                        }
                    }
                }

                $data_penyewa = Penyewa::where('id', $penyewa->id)->first();

                // generate no invoice
                $tanggal = Carbon::now();
                $year  = $tanggal->format('y');
                $month = $tanggal->format('m');
                $day   = $tanggal->format('d');
                $lastPn = Pembayaran::whereDate('created_at', $tanggal->toDateString())
                    ->lockForUpdate()
                    ->orderBy('id', 'desc')
                    ->first();
                if ($lastPn) {
                    $lastNumber = intval(substr($lastPn->no_invoice, -3));
                    $newNumber  = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
                } else {
                    $newNumber = '001';
                }
                $no_invoice = $year . '' . $month . '' . $day . '-' . $newNumber;
                // end generate no invoice

                $post = Pembayaran::create([
                    'no_invoice' => $no_invoice,
                    'jenis_penyewa' => 'mahasiswa',
                    'penyewa_id' => $data_penyewa->id,
                    'nama_lengkap' => $data_penyewa->namalengkap,
                    'no_ktp' => $data_penyewa->noktp,
                    'nama_bill_to' => $data_penyewa->nama_bill_to,
                    'kamar_id' => $kamar,
                    'total_bayar' => $pengajuanasrama->total_pembayaran,
                    'status_pembayaran' => 'pending',
                    'operator_id' => auth()->user()->id
                ]);

                if ($post) {
                    // loop tagihan lainnya
                    foreach (Pengajuantarifasrama::where('no_pengajuan', $no_pengajuan)->get() as $row) {
                        Pembayarandetail::create([
                            'no_invoice' => $no_invoice,
                            'harga_id' => $row->tarif_id,
                            'jenissewa' => $row->nama_tarif,
                            'harga' => $row->nominal,
                            'qty' => $row->qty,
                            'jumlah_pembayaran' => $row->total_nominal,
                        ]);
                    }

                    Penyewa::where('id', $data_penyewa->id)->update([
                        'status_asrama' => 2,
                        'status' => 1,
                    ]);

                    Pembayaran::where('id', $post->id)->update([
                        'status_asrama' => 2,
                    ]);

                    Kamar::where('id', $kamar)->increment('jumlah_penyewa');

                    // transaksi
                    // Generate no transaksi
                    $tahun = date('Y');
                    $bulan = date('m');
                    $tanggal = date('d');
                    $infoterakhir = Transaksi::where('jenis_transaksi', 'Asrama')->orderBy('created_at', 'DESC')->first();

                    if ($infoterakhir) {
                        $tahunterakhir = Carbon::parse($infoterakhir->created_at)->format('Y') ?? 0;
                        $bulanterakhir = Carbon::parse($infoterakhir->created_at)->format('m') ?? 0;
                        $tanggalterakhir = Carbon::parse($infoterakhir->created_at)->format('d') ?? 0;
                        $nomor = substr($infoterakhir->no_transaksi, 6);

                        if ($tahun != $tahunterakhir || $bulan != $bulanterakhir || $tanggal != $tanggalterakhir) {
                            $nomor = 0;
                        }
                    } else {
                        $nomor = 0;
                    }

                    // Copy bukti pembayaran
                    if ($pengajuanasrama->bukti_pembayaran) {

                        $buktiPath = $_SERVER['DOCUMENT_ROOT'] . "/img/bukti_pembayaran/{$no_invoice}/";

                        if (!file_exists($buktiPath)) {
                            mkdir($buktiPath, 0777, true);
                        }

                        $sourceBukti = "$basePath/bukti_pembayaran/" . $pengajuanasrama->bukti_pembayaran;

                        if (file_exists($sourceBukti)) {
                            copy(
                                $sourceBukti,
                                $buktiPath . $pengajuanasrama->bukti_pembayaran
                            );
                        }
                    }

                    // yymmddxxxxxx
                    $no_transaksi = sprintf('%02d%02d%02d%06d', date('y'), $bulan, $tanggal, $nomor + 1);
                    Transaksi::create([
                        'no_invoice' => $no_invoice,
                        'penyewa_id' => $data_penyewa->id,
                        'no_transaksi' => $no_transaksi,
                        'tanggal_transaksi' => $pengajuanasrama->tanggal_pembayaran,
                        'jumlah_uang' => $pengajuanasrama->total_pembayaran,
                        'metode_pembayaran' => $pengajuanasrama->nama_bank . ' - ' . $pengajuanasrama->nama_pemilik,
                        'file_bukti' => $pengajuanasrama->bukti_pembayaran,
                        'operator_id' => auth()->user()->id
                    ]);

                    $pengajuanasrama->update([
                        'pembayaran_id' => $post->id,
                        'status_pengajuan' => 'Pengajuan Kamar Disetujui'
                    ]);
                }

                DB::commit();
                return response()->json([
                    'status'  => 200,
                    'message'  => 'Pengajuan kamar berhasil di validasi!',
                    'icon' => 'success'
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
    public function cekqr()
    {
        if (request()->ajax()) {
            $qr = request()->input('qr_code');

            $pengajuanasrama = Pengajuanasrama::where('no_pengajuan', $qr)->where('status_pengajuan', 'Kontrak Asrama Disetujui')->first();

            if ($pengajuanasrama) {
                $status = 200;
            } else {
                $status = 400;
            }

            return response()->json([
                'status'  => $status,
                'qr' => $qr
            ]);
        }
    }
    public function scanpost()
    {
        if (request()->ajax()) {
            $qr_code = request()->input('qr_code');
            $pengajuanasrama = Pengajuanasrama::where('no_pengajuan', $qr_code)->where('status_pengajuan', 'Kontrak Asrama Disetujui')->first();

            if (!$pengajuanasrama) {
                return response()->json([
                    'status'  => 400,
                    'message'  => 'QR Code tidak ditemukan!',
                    'icon' => 'warning'
                ]);
            }

            $pembayaran = Pembayaran::where('id', $pengajuanasrama->pembayaran_id)->first();
            $pembayarandetail = Pembayarandetail::where('no_invoice', $pembayaran->no_invoice)->where('jenissewa', 'asrama')->first();
            $totalTagihanLainnya = Pembayarandetail::where('no_invoice', $pembayaran->no_invoice)->where('jenissewa', '<>', 'asrama')->sum('total_nominal');

            $tanggal_masuk = request()->input('tanggal_masuk');
            $jumlah_bulan = (int) request()->input('jumlah_bulan');

            $data_harga_asrama = $pembayarandetail->harga;

            // tanggal masuk
            $tgl_masuk = Carbon::createFromFormat('d/m/Y', $tanggal_masuk);
            $tgl_keluar = $tgl_masuk->copy()->addMonthsNoOverflow($jumlah_bulan);

            // asrama
            $harga_per_bulan_asrama = $data_harga_asrama;
            $total_tagihan_asrama = $harga_per_bulan_asrama * $jumlah_bulan;

            $total_tagihan = $total_tagihan_asrama + $totalTagihanLainnya;
            try {
                DB::beginTransaction();

                $pembayaran->update([
                    'tanggal_masuk' => $tgl_masuk,
                    'tanggal_keluar' => $tgl_keluar,
                    'durasi' => $jumlah_bulan,
                    'total_tagihan' => $total_tagihan,
                    'status_asrama' => 1
                ]);

                if ($pembayaran) {
                    Penyewa::where('id', $pembayaran->penyewa_id)->update([
                        'status_asrama' => 1
                    ]);

                    $pengajuanasrama->update([
                        'status_pengajuan' => 'Sudah Cekin'
                    ]);

                    DB::commit();
                    return response()->json([
                        'status'  => 200,
                        'message'  => 'Pengajuan kamar berhasil Cek-In!',
                        'icon' => 'success'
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
}
