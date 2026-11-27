<?php

namespace App\Http\Controllers\Dashboard\Tagihan;

use App\Http\Controllers\Controller;
use App\Models\Harga;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Pembayarandetail;
use App\Models\Penyewa;
use App\Models\Potonganharga;
use App\Models\Transaksi;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class MainController extends Controller
{
    public function index()
    {
        $data = [
            'judul' => 'Tagihan',
        ];

        return view('contents.dashboard.tagihan.main', $data);
    }
    public function datatabletagihan()
    {
        $dari_tanggal = request()->input('dari_tanggal');
        $sampai_tanggal = request()->input('sampai_tanggal');
        $penyewa_id = request()->input('penyewa_id');
        $jenis_penyewa = request()->input('jenis_penyewa');
        $status_pembayaran = request()->input('status_pembayaran');

        $pembayaran = Pembayaran::when($dari_tanggal && $sampai_tanggal, function ($query) use ($dari_tanggal, $sampai_tanggal) {
            $query->whereDate('tanggal_masuk', '>=', $dari_tanggal)
                ->whereDate('tanggal_masuk', '<=', $sampai_tanggal);
        })
            ->when($penyewa_id, function ($query) use ($penyewa_id) {
                $query->where('penyewa_id', $penyewa_id);
            })
            ->when($jenis_penyewa, function ($query) use ($jenis_penyewa) {
                $query->where('jenis_penyewa', $jenis_penyewa);
            })
            ->when($status_pembayaran != "", function ($query) use ($status_pembayaran) {
                $query->where('status_pembayaran', $status_pembayaran);
            })
            ->orderby('created_at', 'DESC')->get();

        $output = [];
        $no = 1;
        foreach ($pembayaran as $row) {
            // hitung hutang
            $net_tagihan = $row->total_tagihan - $row->total_potongan_harga;
            $hutang = ($row->total_tagihan - $row->total_potongan_harga) - $row->total_bayar;

            if ($row->status_pembayaran == 'completed') {
                // $status_pembayaran = '<strong class="text-success">Lunas</strong>';
                $status_pembayaran = 'Lunas';

                $btnbayar = '';
                $btninvoice = '
                    <a href="' . route('tagihan.invoice', $row->no_invoice) . '" class="btn btn-success fw-bold d-flex align-items-center justify-content-center" data-bs-toggle="tooltip" title="Cetak Invoice" style="width: 40px;" target="_blank">
                        <i class="fa fa-file-invoice"></i>
                    </a>
                ';
            } else if ($row->status_pembayaran == 'pending') {
                // $status_pembayaran = '<strong class="text-warning">Belum Lunas</strong>';
                $status_pembayaran = 'Belum Lunas';

                $btnbayar = '
                    <button type="button" class="btn btn-success fw-bold d-flex align-items-center justify-content-center" data-bs-toggle="tooltip" title="Bayar Tagihan" style="width: 40px;" onclick="openModalPay(\'' . ($row->penyewa->id) . '\', \'' . $row->no_invoice . '\', \'' . intval($hutang) . '\')">
                        <i class="fa fa-credit-card"></i>
                    </button>
                ';
                $btninvoice = '
                    <a href="' . route('tagihan.invoice', $row->no_invoice) . '" class="btn btn-success fw-bold d-flex align-items-center justify-content-center" data-bs-toggle="tooltip" title="Cetak Invoice" style="width: 40px;" target="_blank">
                        <i class="fa fa-file-invoice"></i>
                    </a>
                ';
            } else {
                // $status_pembayaran = '<strong class="text-danger">Gagal</strong>';
                $status_pembayaran = 'Gagal';

                $btnbayar = '';
                $btninvoice = '
                    <a href="' . route('tagihan.invoice', $row->no_invoice) . '" class="btn btn-success fw-bold d-flex align-items-center justify-content-center" data-bs-toggle="tooltip" title="Cetak Invoice" style="width: 40px;" target="_blank">
                        <i class="fa fa-file-invoice"></i>
                    </a>
                ';
            }

            if ($row->status_asrama == 2) {
                $piutang = '';
                $btnbayar = '';
            } else {
                $piutang = 'RP. ' . number_format($hutang, '0', '.', '.');
            }

            $aksi = '
            <div class="d-flex align-items-center justify-content-center gap-1">
                ' . $btnbayar . '
                ' . $btninvoice . '
                <a href="' . route('tagihan.detail', encrypt($row->no_invoice)) . '" class="btn btn-info fw-bold d-flex align-items-center justify-content-center" data-bs-toggle="tooltip" title="Detail Tagihan" style="width: 40px;">
                    <i class="fa fa-eye"></i>
                </a>
            </div>
            ';

            $jatuhTempo = Carbon::parse($row->created_at)->addDays(5);
            if ($row->status_asrama == 1 && $row->status_pembayaran == 'pending') {
                if (now()->greaterThan($jatuhTempo)) {
                    $jatuh_tempo = 'Terlambat ' . now()->diffInDays($jatuhTempo) . ' hari';
                } else {
                    $jatuh_tempo = 'Sisa ' . now()->diffInDays($jatuhTempo) . ' hari';
                }
            } else {
                $jatuh_tempo = '';
            }

            $output[] = [
                'aksi' => $aksi,
                'tanggal_dibuat' => Carbon::parse($row->created_at)->format('d/m/Y H:i:s'),
                'jenis_penyewa' => $row->jenis_penyewa,
                'jatuh_tempo' => $jatuh_tempo,
                'no_invoice' => $row->no_invoice,
                'status_pembayaran' => $status_pembayaran,
                'tanggal_masuk' => $row->tanggal_masuk ? Carbon::parse($row->tanggal_masuk)->format('d/m/Y') : '',
                'tanggal_keluar' => $row->tanggal_keluar ? Carbon::parse($row->tanggal_keluar)->format('d/m/Y') : '',
                'durasi' => $row->durasi . ' Bulan',
                'nama' => $row->penyewa->namalengkap,
                'nim' => $row->penyewa->nim,
                'nama_bill_to' => $row->nama_bill_to,
                'kamar' => $row->kamar->nomor_kamar,
                'total_tagihan' => 'RP. ' . number_format($row->total_tagihan, '0', '.', '.'),
                'total_potongan_harga' => 'RP. ' . number_format($row->total_potongan_harga, '0', '.', '.'),
                'net_tagihan' => 'RP. ' . number_format($net_tagihan, '0', '.', '.'),
                'hutang' => $piutang,
                'total_bayar' => 'RP. ' . number_format($row->total_bayar, '0', '.', '.'),
                'operator' => $row->user->name,
                'status_row' => $row->status_pembayaran,
            ];
        }

        return response()->json([
            'data' => $output
        ]);
    }
    public function detail($no_invoice)
    {
        $no_invoice = decrypt($no_invoice);

        $tagihan = Pembayaran::where('no_invoice', $no_invoice)->first();
        $tagihandetail = Pembayarandetail::where('no_invoice', $no_invoice)->get();

        $data = [
            'judul' => 'Tagihan Detail',
            'tagihan' => $tagihan,
            'tagihandetail' => $tagihandetail,
        ];

        return view('contents.dashboard.tagihan.detail', $data);
    }
    public function bayar()
    {
        if (request()->ajax()) {
            try {
                DB::beginTransaction();

                $no_invoice = request()->input('no_invoice');
                $tanggal_bayar = request()->input('tanggal_bayar');
                $tgl_bayar = Carbon::createFromFormat('d/m/Y H:i', $tanggal_bayar);
                $jumlah_uang = request()->input('jumlah_uang') ? str_replace('.', '', request()->input('jumlah_uang')) : 0;
                $metode_pembayaran = request()->input('metode_pembayaran');

                $pembayaran = Pembayaran::where('no_invoice', $no_invoice)->first();

                $hutang = ($pembayaran->total_tagihan - $pembayaran->total_potongan_harga) - $pembayaran->total_bayar;

                if ($jumlah_uang > $hutang) {
                    return response()->json([
                        'status' => 500,
                        'message' => 'Jumlah uang yg diinput lebih besar daripada Total Tagihan!',
                        'icon' => 'info'
                    ]);
                }

                if ($jumlah_uang >= $hutang) {
                    $status = 'completed';
                } else {
                    $status = 'pending';
                }

                $update = Pembayaran::where('no_invoice', $no_invoice)->update([
                    'tanggal_pembayaran' => $tgl_bayar,
                    'total_bayar' => $pembayaran->total_bayar + $jumlah_uang,
                    'status_pembayaran' => $status
                ]);

                if ($update) {
                    $file_bukti = null;
                    if (request()->file('file_bukti')) {
                        $file_bukti = 'file_bukti' . time() . '.' . request()->file('file_bukti')->getClientOriginalExtension();
                        $file = request()->file('file_bukti');
                        $tujuan_upload = $_SERVER['DOCUMENT_ROOT'] . '/img/bukti_pembayaran/' . $no_invoice;
                        $file->move($tujuan_upload, $file_bukti);
                    }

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

                    // yymmddxxxxxx
                    $no_transaksi = sprintf('%02d%02d%02d%06d', date('y'), $bulan, $tanggal, $nomor + 1);

                    Transaksi::create([
                        'no_invoice' => $no_invoice,
                        'penyewa_id' => $pembayaran->penyewa_id,
                        'no_transaksi' => $no_transaksi,
                        'tanggal_transaksi' => $tgl_bayar,
                        'jumlah_uang' => $jumlah_uang,
                        'metode_pembayaran' => $metode_pembayaran,
                        'file_bukti' => $file_bukti,
                        'operator_id' => auth()->user()->id
                    ]);

                    DB::commit();
                    return response()->json([
                        'status' => 200,
                        'message' => 'Pembayaran berhasil ditambahkan!',
                        'icon' => 'success',
                        'no_transaksi' => encrypt($no_transaksi)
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
    public function cancelitem()
    {
        if (request()->ajax()) {
            try {
                DB::beginTransaction();

                $no_invoice = request()->input('no_invoice');
                $id = request()->input('id');

                $item = Pembayarandetail::where('id', $id)->first();
                Pembayarandetail::where('id', $id)->update([
                    'status' => 0
                ]);
                $pembayaran = Pembayaran::where('no_invoice', $no_invoice)->first();
                $total_tagihan = $pembayaran->total_tagihan - $item->jumlah_pembayaran;
                $total_potongan_harga = $pembayaran->total_potongan_harga - $item->potongan_harga;

                if (Pembayarandetail::where('no_invoice', $no_invoice)->where('status', 1)->count() > 0) {
                    if ($total_potongan_harga >= $total_tagihan) {
                        $status = 'completed';
                    } else {
                        $status = 'pending';
                    }
                } else {
                    $status = 'failed';
                }

                Pembayaran::where('no_invoice', $no_invoice)->update([
                    'total_tagihan' => $total_tagihan,
                    'total_potongan_harga' => $total_potongan_harga,
                    'status_pembayaran' => $status
                ]);

                // if ($status == 'failed') {
                //     // asrama
                //     if (Pembayarandetail::where('no_invoice', $no_invoice)->where('jenissewa', 'asrama')->exists()) {
                //         if (Pembayaran::where('penyewa_id', $pembayaran->penyewa_id)->where('status_pembayaran', 'pending')->get()->count() < 2) {
                //             Penyewa::where('id', $pembayaran->penyewa_id)->update([
                //                 'status_asrama' => 0
                //             ]);

                //             if (Penyewa::where('id', $pembayaran->penyewa_id)->where('status_asrama', 1)->exists()) {
                //                 Kamar::where('id', $pembayaran->kamar_id)->decrement('jumlah_penyewa');
                //             }
                //         }
                //     }

                //     dd(Pembayarandetail::where('no_invoice', $no_invoice)->where('jenissewa', 'catering')->where('status', 1)->count());
                //     // catering
                //     if (Pembayarandetail::where('no_invoice', $no_invoice)->where('jenissewa', 'catering')->count() > 0) {
                //         Penyewa::where('id', $pembayaran->penyewa_id)->update([
                //             'status_catering' => 0
                //         ]);
                //     }
                // }


                DB::commit();
                return response()->json([
                    'status' => 200,
                    'message' => 'Item berhasil dibatalkan!',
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
    public function potongan_harga()
    {
        if (request()->ajax()) {
            try {
                DB::beginTransaction();

                $no_invoice = request()->input('no_invoice');
                $id = request()->input('id');

                $pembayaran = Pembayaran::where('no_invoice', $no_invoice)->first();
                $piutang = ($pembayaran->total_tagihan - $pembayaran->total_potongan_harga) - $pembayaran->total_bayar;

                $potongan_harga = request()->input('potongan_harga') ? str_replace('.', '', request()->input('potongan_harga')) : 0;

                if ($potongan_harga > $piutang) {
                    return response()->json([
                        'status' => 500,
                        'message' => 'Jumlah potongan harga yg diinput lebih besar daripada Total Tagihan!',
                        'icon' => 'info'
                    ]);
                }

                $item = Pembayarandetail::where('id', $id)->first();
                $total_item_potongan_harga = $item->potongan_harga + $potongan_harga;

                if ($potongan_harga >= $piutang) {
                    $status = 'completed';
                } else {
                    $status = 'pending';
                }

                Pembayarandetail::where('id', $id)->update([
                    'potongan_harga' => $total_item_potongan_harga
                ]);

                Pembayaran::where('no_invoice', $no_invoice)->update([
                    'total_potongan_harga' => Pembayarandetail::where('no_invoice', $no_invoice)->where('status', 1)->sum('potongan_harga'),
                    'status_pembayaran' => $status
                ]);

                Potonganharga::create([
                    'no_invoice' => $no_invoice,
                    'pembayaran_detail_id' => $id,
                    'potongan_harga' => $potongan_harga,
                    'operator_id' => auth()->user()->id
                ]);

                DB::commit();
                return response()->json([
                    'status' => 200,
                    'message' => 'Potongan harga berhasil ditambahkan!',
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
    public function tambah()
    {
        $data = [
            'judul' => 'Buat Tagihan',
        ];

        return view('contents.dashboard.tagihan.tambah', $data);
    }
    public function create()
    {
        $tanggal_masuk = request()->input('tanggal_masuk');
        $jumlah_bulan = (int) request()->input('jumlah_bulan');
        $penyewa = request()->input('penyewa');
        $kamar = request()->input('kamar');
        $jenis_penyewa_mahasiswa = request()->input('jenis_penyewa_mahasiswa');
        $nama_lengkap = request()->input('nama_lengkap');
        $no_ktp = request()->input('no_ktp');
        $harga_asrama = request()->input('harga_asrama');
        $potongan_harga_asrama = request()->input('potongan_harga_asrama');

        $tagihanLainnya = request()->input('tagihan_lainnya', []);
        $dataTagihanLainnya = Harga::whereIn('tagih_id', $tagihanLainnya)
            ->get();
        $totalTagihanLainnya = $dataTagihanLainnya->sum('harga');
        // dd($dataTagihanLainnya, $totalTagihanLainnya);

        if (Penyewa::where('noktp', $no_ktp)->where('status_asrama', 1)->exists()) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('messageFailed', 'Penyewa sedang aktif menyewa!');
        }

        $validator = Validator::make(request()->all(), [
            'tanggal_masuk' => ['required'],

            'jumlah_bulan' => ['required', 'integer', 'min:1'],

            'penyewa' => ['required', 'exists:penyewa,id'],

            'kamar' => ['required', 'exists:kamar,id'],

            // Wajib diisi JIKA jenis_penyewa_mahasiswa == 'Y'
            'penyewa'                => ['required_if:jenis_penyewa_mahasiswa,Y', 'nullable', 'exists:penyewa,id'],

            // Wajib diisi JIKA jenis_penyewa_mahasiswa == 'T'
            'nama_lengkap'           => ['required_if:jenis_penyewa_mahasiswa,T', 'nullable', 'string', 'max:255'],
            'no_ktp'                 => ['required_if:jenis_penyewa_mahasiswa,T', 'nullable', 'numeric', 'digits:16'],

            'harga_asrama' => ['required', 'exists:harga,id'],

            'potongan_harga_asrama' => ['nullable'],
        ], [
            'tanggal_masuk.required' => 'Kolom tanggal masuk wajib diisi',
            'tanggal_masuk.date' => 'Format tanggal tidak valid',

            'jumlah_bulan.required' => 'Jumlah bulan wajib diisi',
            'jumlah_bulan.integer' => 'Harus berupa angka',
            'jumlah_bulan.min' => 'Minimal 1 bulan',

            'penyewa.required_if'             => 'Penyewa wajib dipilih untuk mahasiswa',
            'penyewa.exists'                  => 'Penyewa tidak valid',
            'penyewa.exists' => 'Penyewa tidak valid',

            'kamar.required' => 'Kamar wajib dipilih',
            'kamar.exists' => 'Kamar tidak valid',

            'nama_lengkap.required_if'        => 'Nama lengkap wajib diisi untuk non-mahasiswa',
            'no_ktp.required_if'              => 'Nomor KTP wajib diisi untuk non-mahasiswa',
            'no_ktp.numeric'                  => 'Nomor KTP harus berupa angka',
            'no_ktp.digits'                   => 'Nomor KTP harus persis 16 digit',

            'harga_asrama.required' => 'Harga asrama wajib dipilih',
            'harga_asrama.exists' => 'Harga asrama tidak valid',
        ]);


        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $data_penyewa = Penyewa::where('id', $penyewa)->first();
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

            $data_harga_asrama = Harga::where('id', $harga_asrama)->first();

            // tanggal masuk
            $tgl_masuk = Carbon::createFromFormat('d/m/Y', $tanggal_masuk);
            $tgl_keluar = $tgl_masuk->copy()->addMonthsNoOverflow($jumlah_bulan);

            // asrama
            $harga_per_bulan_asrama = $data_harga_asrama->harga;
            $total_tagihan_asrama = $harga_per_bulan_asrama * $jumlah_bulan;
            $potongan_asrama = $potongan_harga_asrama ? str_replace('.', '', $potongan_harga_asrama) : 0;

            if ($potongan_asrama > $total_tagihan_asrama) {
                DB::rollBack();
                return back()
                    ->withInput()
                    ->with('messageFailed', 'Potongan harga asrama tidak boleh melebihi total tagihan asrama!');
            } else if ($potongan_asrama < 0) {
                DB::rollBack();
                return back()
                    ->withInput()
                    ->with('messageFailed', 'Potongan harga asrama tidak valid!!');
            }

            $total_tagihan = $total_tagihan_asrama + $totalTagihanLainnya;
            $total_potongan_harga = $potongan_asrama;
            if ($total_potongan_harga >= $total_tagihan) {
                $status = 'completed';
            } else {
                $status = 'pending';
            }

            $jenis_penyewa = "non-mahasiswa";
            if ($jenis_penyewa_mahasiswa == "Y") {
                $jenis_penyewa = "mahasiswa";
            } else {
                $jenis_penyewa = "non-mahasiswa";

                if (!Penyewa::where('noktp', $no_ktp)->exists()) {
                    Penyewa::create([
                        'jenis_penyewa' => $jenis_penyewa,
                        'namalengkap' => $nama_lengkap,
                        'noktp' => $no_ktp,
                        'operator_id' => auth()->id(),
                    ]);

                    $data_penyewa = Penyewa::where('noktp', $no_ktp)->first();
                }
            }

            $post = Pembayaran::create([
                'no_invoice' => $no_invoice,
                'jenis_penyewa' => $jenis_penyewa,
                'tanggal_masuk' => $tgl_masuk,
                'tanggal_keluar' => $tgl_keluar,
                'durasi' => $jumlah_bulan,
                'penyewa_id' => $data_penyewa->id,
                'nama_lengkap' => $data_penyewa->namalengkap,
                'no_ktp' => $data_penyewa->noktp,
                'nama_bill_to' => $data_penyewa->nama_bill_to,
                'kamar_id' => $kamar,
                'total_tagihan' => $total_tagihan,
                'total_potongan_harga' => $total_potongan_harga,
                'total_bayar' => 0,
                'status_pembayaran' => $status,
                'operator_id' => auth()->user()->id
            ]);

            if ($post) {
                $postasrama = Pembayarandetail::create([
                    'no_invoice' => $no_invoice,
                    'harga_id' => $harga_asrama,
                    'jenissewa' => 'asrama',
                    'harga' => $harga_per_bulan_asrama,
                    'qty' => $jumlah_bulan,
                    'jumlah_pembayaran' => $total_tagihan_asrama,
                    'potongan_harga' => $potongan_asrama,
                ]);

                // loop tagihan lainnya
                foreach ($dataTagihanLainnya as $row) {
                    Pembayarandetail::create([
                        'no_invoice' => $no_invoice,
                        'harga_id' => $row->id,
                        'jenissewa' => $row->nama_tagihan,
                        'harga' => $row->harga,
                        'jumlah_pembayaran' => $row->harga,
                    ]);
                }

                Penyewa::where('id', $data_penyewa->id)->update([
                    'status_asrama' => 1,
                    'status' => 1,
                ]);

                Pembayaran::where('id', $post->id)->update([
                    'status_asrama' => 1,
                ]);

                // potongan harga asrama
                if ($potongan_asrama > 0) {
                    Potonganharga::create([
                        'no_invoice' => $no_invoice,
                        'pembayaran_detail_id' => $postasrama->id,
                        'potongan_harga' => $potongan_asrama,
                        'operator_id' => auth()->user()->id
                    ]);
                }

                Kamar::where('id', $kamar)->increment('jumlah_penyewa');
            }

            DB::commit();
            return redirect()->back()->with('messageSuccess', 'Tagihan berhasil ditambahkan!');
        } catch (Exception $e) {
            DB::rollBack();
            echo $e->getMessage();
        }
    }
    // invoice
    public function invoice($no_invoice)
    {
        if (!Pembayaran::where('no_invoice', $no_invoice)->exists()) {
            abort(404);
        }

        $tagihan = Pembayaran::where('no_invoice', $no_invoice)->first();
        $tagihandetail = Pembayarandetail::where('no_invoice', $no_invoice)->get();

        $data = [
            'judul' => 'Cetak Invoice',
            'tagihan' => $tagihan,
            'tagihandetail' => $tagihandetail,
            'terbilang' => $this->terbilang($tagihan->total_tagihan - $tagihan->total_potongan_harga)
        ];

        // Generate PDF
        $pdf = Pdf::loadView('contents.dashboard.tagihan.export.invoice', $data);
        return $pdf->stream('cetakinvoice-' . $tagihan->no_invoice . '.pdf');
    }
    private function terbilang($angka)
    {
        $angka = abs((int)$angka);
        $bilangan = [
            "",
            "Satu",
            "Dua",
            "Tiga",
            "Empat",
            "Lima",
            "Enam",
            "Tujuh",
            "Delapan",
            "Sembilan",
            "Sepuluh",
            "Sebelas"
        ];

        if ($angka < 12) {
            return $bilangan[$angka];
        } elseif ($angka < 20) {
            return $this->terbilang($angka - 10) . " Belas";
        } elseif ($angka < 100) {
            return $this->terbilang(intdiv($angka, 10)) . " Puluh " . $this->terbilang($angka % 10);
        } elseif ($angka < 200) {
            return "Seratus " . $this->terbilang($angka - 100);
        } elseif ($angka < 1000) {
            return $this->terbilang(intdiv($angka, 100)) . " Ratus " . $this->terbilang($angka % 100);
        } elseif ($angka < 2000) {
            return "Seribu " . $this->terbilang($angka - 1000);
        } elseif ($angka < 1000000) {
            return $this->terbilang(intdiv($angka, 1000)) . " Ribu " . $this->terbilang($angka % 1000);
        } elseif ($angka < 1000000000) {
            return $this->terbilang(intdiv($angka, 1000000)) . " Juta " . $this->terbilang($angka % 1000000);
        }

        return "Angka Terlalu Besar";
    }
}
