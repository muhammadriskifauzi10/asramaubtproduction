<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $tagihan->no_invoice }}</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            margin: 0;
            padding: 25px;
            color: #000;
        }

        .kwitansi-box {
            border: 2px solid #000;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .header img {
            height: 60px;
            display: block;
            margin: 0 auto 5px auto;
        }

        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }

        .header h2 {
            margin: 3px 0 0;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .dashed {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 4px 0;
            vertical-align: top;
        }

        .info-table td:first-child {
            width: 30%;
        }

        .rincian-title {
            font-weight: bold;
            margin: 10px 0 5px 0;
        }

        .rincian-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }

        .rincian-table th {
            border: 1px solid #000;
            padding: 4px 8px;
            text-align: left;
            background: #f0f0f0;
        }

        .rincian-table td {
            border: 1px solid #000;
            padding: 4px 8px;
        }

        .rincian-table td:last-child {
            text-align: right;
        }

        .amount-box {
            border: 1px solid #000;
            padding: 8px;
            font-weight: bold;
            margin-top: 10px;
        }

        .terbilang-box {
            border: 1px dashed #000;
            padding: 8px;
            margin-top: 8px;
            font-style: italic;
        }

        .total {
            font-size: 16px;
            font-weight: bold;
            text-align: right;
            margin-top: 8px;
        }

        .footer-left {
            font-size: 10px;
        }

        .footer-right {
            text-align: center;
            width: 200px;
        }

        .ttd-line {
            border-top: 1px solid #000;
            margin-top: 40px;
        }
    </style>
</head>

<body>

    <div class="kwitansi-box">

        {{-- HEADER --}}
        <div class="header">
            <img src="{{ public_path('images/ubt-logo.webp') }}" alt="Logo UBT">
            <h1>UNIVERSITAS BUNDA THAMRIN</h1>
            <h2>INVOICE TAGIHAN</h2>
        </div>

        <div class="dashed"></div>

        {{-- INFORMASI --}}
        <table class="info-table">
            <tr>
                <td>No. Tagihan</td>
                <td>: {{ $tagihan->no_invoice }}</td>
            </tr>
            <tr>
                <td>Nama Mahasiswa</td>
                <td>: {{ $tagihan->penyewa->namalengkap }}</td>
            </tr>
            <tr>
                <td>NIM</td>
                <td>: {{ $tagihan->penyewa->nim }}</td>
            </tr>
            <tr>
                <td>Tahun Akademik</td>
                <td>: {{ $tagihan->penyewa->angkatan }}</td>
            </tr>
            <tr>
                <td>Periode</td>
                <td>: {{ \Carbon\Carbon::parse($tagihan->tanggal_masuk)->format('d-m-Y') }} -
                    {{ \Carbon\Carbon::parse($tagihan->tanggal_keluar)->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <td>Tanggal Tagihan</td>
                <td>: {{ \Carbon\Carbon::parse($tagihan->created_at)->format('d-m-Y') }}</td>
            </tr>
        </table>

        {{-- RINCIAN ITEM --}}
        @if ($tagihandetail->count())
            <div class="rincian-title">Rincian Tagihan</div>
            <table class="rincian-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th style="text-align:right;">Nominal</th>
                        <th style="text-align:right;">Potongan Harga</th>
                        <th style="text-align:right;">Net Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tagihandetail as $item)
                        <tr>
                            <td>{{ $item->hargas->nama_tagihan }}</td>
                            <td style="text-align: right">Rp {{ number_format($item->jumlah_pembayaran, 0, ',', '.') }}
                            </td>
                            <td style="text-align: right">Rp {{ number_format($item->potongan_harga, 0, ',', '.') }}
                            </td>
                            <td style="text-align: right">Rp
                                {{ number_format($item->jumlah_pembayaran - $item->potongan_harga, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <div class="dashed"></div>

        {{-- JUMLAH --}}
        <div class="amount-box">
            @php
                $net_tagihan = $tagihan->total_tagihan - $tagihan->total_potongan_harga;
                $piutang = $tagihan->total_tagihan - $tagihan->total_potongan_harga - $tagihan->total_bayar;
            @endphp
            Net Tagihan
            <div class="total">
                Rp
                {{ number_format($net_tagihan, 0, ',', '.') }}
            </div>
            Total Bayar
            <div class="total">
                Rp
                {{ number_format($tagihan->total_bayar, 0, ',', '.') }}
            </div>
            @if ($tagihan->status == 1)
                Piutang
                <div class="total">
                    Rp {{ number_format($piutang, 0, ',', '.') }}
                </div>
            @endif
        </div>

        @if ($tagihan->status == 1)
            {{-- TERBILANG --}}
            <div class="terbilang-box">
                Terbilang: {{ $terbilang }} Rupiah
            </div>

            <div class="dashed"></div>
        @endif

        {{-- FOOTER --}}
        <div style="margin-top:40px; display:flex; justify-content:space-between; align-items:flex-start;">

            {{-- Kiri: Tanggal Cetak --}}
            <div class="footer-left">
                Dicetak pada: {{ now()->format('d-m-Y H:i') }}
            </div>

            {{-- Kanan: Operator / TTD --}}
            <div class="footer-right" style="text-align:center; width:200px;">
                <div>Dibuat oleh,</div>

                <img src="https://api.qrserver.com/v1/create-qr-code/?data={{ route('tagihan.invoice', $tagihan->no_invoice) }}&size=90x90&format=png"
                    alt="1" width="60" height="60" style="margin: 5px 5px;">

                {{-- Garis tanda tangan --}}
                <div class="ttd-line" style="border-top:1px solid #000; margin:5px 0;"></div>

                {{-- Nama & NIP --}}
                {{ $tagihan->user->name }}
            </div>
        </div>

    </div>

</body>

</html>
