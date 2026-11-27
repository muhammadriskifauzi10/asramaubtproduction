<?php

namespace App\Http\Controllers\Dashboard\Omset;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Penyewa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MainController extends Controller
{
    public function index()
    {
        $data = [
            'judul' => 'Omset',
        ];

        return view('contents.dashboard.omset.main', $data);
    }


    public function datatableomset()
    {
        $dari_tanggal = request()->input('dari_tanggal');
        $sampai_tanggal = request()->input('sampai_tanggal');
        $penyewa = request()->input('penyewa');

        // MASTER PEMBAYARAN
        $data = Pembayaran::from('pembayaran as p')
            ->join('penyewa as py', 'py.id', '=', 'p.penyewa_id')
            ->select(
                'p.no_invoice',
                'p.penyewa_id',
                'p.nama_bill_to',
                'py.jenis_penyewa',
                'py.namalengkap',
                'py.nim'
            )
            ->when($dari_tanggal, function ($query) use ($dari_tanggal) {
                $query->whereDate('p.created_at', '>=', $dari_tanggal);
            })
            ->when($sampai_tanggal, function ($query) use ($sampai_tanggal) {
                $query->whereDate('p.created_at', '<=', $sampai_tanggal);
            })
            ->when($penyewa, function ($query) use ($penyewa) {
                $query->where('p.penyewa_id', $penyewa);
            })
            ->orderBy('p.no_invoice', 'DESC')
            ->get();

        // AMBIL SEMUA NO INVOICE
        $no_invoice = $data->pluck('no_invoice')->filter()->unique()->values();

        // DETAIL PEMBAYARAN
        $detail = DB::table('pembayaran_detail')
            ->whereIn('no_invoice', $no_invoice)
            ->orderBy('id', 'ASC')
            ->get()
            ->groupBy('no_invoice');

        $output = [];
        $total_omset = 0;

        foreach ($data as $row) {

            $detail_output = [];

            $totalOmset = 0;
            $totalPotongan = 0;
            $totalNetOmset = 0;

            $detail_invoice = $detail->get($row->no_invoice, collect());

            foreach ($detail_invoice as $item) {

                $jumlah_pembayaran = (float) ($item->jumlah_pembayaran ?? 0);
                $potongan = (float) ($item->potongan_harga ?? 0);

                $net_omset = $jumlah_pembayaran - $potongan;

                $totalOmset += $jumlah_pembayaran;
                $totalPotongan += $potongan;
                $totalNetOmset += $net_omset;

                $detail_output[] = [
                    'jenis_sewa' => $item->jenissewa,
                    'jumlah_pembayaran' => $jumlah_pembayaran,
                    'potongan' => $potongan,
                    'net_omset' => $net_omset,
                ];
            }

            // TOTAL OMSET KESELURUHAN
            $total_omset += $totalNetOmset;

            // TOMBOL DETAIL
            $invoiceJs = htmlspecialchars(
                json_encode(
                    (string) $row->no_invoice,
                    JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP
                ),
                ENT_QUOTES,
                'UTF-8'
            );

            $aksi = '
            <div class="d-flex align-items-center justify-content-center gap-1">
                <button type="button"
                    class="btn btn-info fw-bold d-flex align-items-center justify-content-center"
                    onclick="onDetail(' . $invoiceJs . ')"
                    data-bs-toggle="tooltip"
                    title="Detail Omset"
                    style="width: 40px;">
                    <i class="fa fa-eye"></i>
                </button>
            </div>
        ';

            $output[] = [
                'aksi' => $aksi,
                'no_invoice' => $row->no_invoice,
                'jenis_penyewa' => $row->jenis_penyewa,
                'nama' => $row->namalengkap,
                'nim' => $row->nim,
                'nama_bill_to' => $row->nama_bill_to,

                // TOTAL DARI DETAIL
                'omset' => $totalOmset,
                'potongan' => $totalPotongan,
                'net_omset' => $totalNetOmset,

                // DATA DETAIL
                'details' => $detail_output,
            ];
        }

        return response()->json([
            'data' => $output,
            'total_omset' => $total_omset,
        ]);
    }
}
