@extends('layouts.main')

@section('mystyles')
    <style>
        .custom-tabs {
            gap: 8px;
            border-bottom: 2px solid #f1d6e9;
            flex-wrap: wrap;
        }

        .custom-tabs .nav-link {
            color: #6c5866;
            font-weight: 600;
            border: none;
            border-radius: 8px 8px 0 0;
            padding: 12px 18px;
            transition: all 0.2s ease;
        }

        .custom-tabs .nav-link:hover {
            background-color: #fff0f8;
            color: #c23b88;
        }

        .custom-tabs .nav-link.active {
            background-color: #ffe3f8;
            color: #b82d7b;
            border-bottom: 3px solid #c23b88;
        }

        .custom-tabs .nav-link:disabled {
            color: var(--bs-secondary-color) !important;
            opacity: 0.65;
            cursor: not-allowed;
            background-color: transparent;
        }

        .tab-content-custom {
            min-height: 250px;
            padding: 24px;
        }

        .tab-step {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            background-color: #fce7f3;
            color: #be185d;
            margin-bottom: 10px;
        }

        /* skema pembayaran */
        .payment-option {
            display: block;
            cursor: pointer;
            margin: 0;
        }

        .payment-radio {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .payment-card {
            height: 100%;
            padding: 20px;
            border: 2px solid #dee2e6;
            border-radius: 12px;
            background-color: #fff;
            transition: all 0.2s ease;
            user-select: none;
            -webkit-user-select: none;
        }

        .payment-option:hover .payment-card {
            border-color: #86b7fe;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .payment-radio:checked+.payment-card {
            border-color: #198754;
            background-color: #f0faf4;
            box-shadow: 0 0 0 2px rgba(25, 135, 84, 0.08);
        }

        .payment-price {
            font-size: 24px;
            font-weight: 700;
            color: #198754;
        }

        .check-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border: 2px solid #ced4da;
            border-radius: 50%;
            color: transparent;
            background: #fff;
            font-size: 12px;
        }

        .payment-radio:checked+.payment-card .check-icon {
            border-color: #198754;
            background-color: #198754;
            color: #fff;
        }

        /* Metode pembayaran bank */
        .bank-option {
            display: block;
            cursor: pointer;
            margin: 0;
            height: 100%;
        }

        .bank-radio {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .bank-card {
            height: 100%;
            padding: 20px;
            border: 2px solid #dee2e6;
            border-radius: 12px;
            background-color: #fff;
            transition: all 0.2s ease;
            user-select: none;
            -webkit-user-select: none;
        }

        .bank-option:hover .bank-card {
            border-color: #86b7fe;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .bank-radio:checked+.bank-card {
            border-color: #198754;
            background-color: #f0faf4;
            box-shadow: 0 0 0 2px rgba(25, 135, 84, 0.08);
        }

        .bank-name {
            font-size: 16px;
            font-weight: 700;
            color: #343a40;
        }

        .bank-account-number {
            font-size: 20px;
            font-weight: 700;
            color: #198754;
            letter-spacing: 0.5px;
            overflow-wrap: anywhere;
        }

        .bank-account-name {
            font-size: 13px;
            color: #6c757d;
        }

        .bank-check-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 26px;
            height: 26px;
            border: 2px solid #ced4da;
            border-radius: 50%;
            color: transparent;
            background: #fff;
            font-size: 12px;
        }

        .bank-radio:checked+.bank-card .bank-check-icon {
            border-color: #198754;
            background-color: #198754;
            color: #fff;
        }

        .bank-loading {
            padding: 30px;
            text-align: center;
            color: #6c757d;
        }
    </style>
@endsection

@section('contents')
    <div class="container-fluid mt-3 mb-3">
        <div class="row">
            <div class="col-xl-12">

                {{-- Breadcrumb --}}
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item active" aria-current="page">
                            {{ $judul }}
                        </li>
                    </ol>
                </nav>

                {{-- Card Navigasi Tab --}}
                <div class="card mb-4 border-0" style="background-color: rgb(255 227 248)">
                    <div class="card-body">

                        <h5 class="fw-bold mb-4">
                            Tahapan Registrasi
                        </h5>

                        {{-- Navigasi 4 Tab --}}
                        <ul class="nav nav-tabs custom-tabs" id="registrasiTabs" role="tablist">
                            {{-- Tab 1 --}}
                            <li class="nav-item" role="presentation">
                                <button class="nav-link text-secondary" id="tab-registrasi" data-bs-toggle="tab"
                                    data-bs-target="#content-registrasi" type="button" role="tab"
                                    aria-controls="content-registrasi" aria-selected="true" disabled>
                                    1. Identitas & Skema Pembayaran
                                </button>
                            </li>

                            {{-- Tab 2 --}}
                            <li class="nav-item" role="presentation">
                                <button class="nav-link text-secondary" id="tab-pembayaran" data-bs-toggle="tab"
                                    data-bs-target="#content-pembayaran" type="button" role="tab"
                                    aria-controls="content-pembayaran" aria-selected="false" disabled>
                                    2. Pembayaran
                                </button>
                            </li>

                            {{-- Tab 3 --}}
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="tab-verifikasipembayaran" data-bs-toggle="tab"
                                    data-bs-target="#content-verifikasipembayaran" type="button" role="tab"
                                    aria-controls="content-verifikasipembayaran" aria-selected="false">
                                    3. Menunggu Verifikasi Pembayaran
                                </button>
                            </li>

                            {{-- Tab 4 --}}
                            <li class="nav-item" role="presentation">
                                <button class="nav-link text-secondary" id="tab-kontrak" data-bs-toggle="tab"
                                    data-bs-target="#content-kontrak" type="button" role="tab"
                                    aria-controls="content-kontrak" aria-selected="false" disabled>
                                    4. Kontrak Asrama
                                </button>
                            </li>

                            {{-- Tab 5 --}}
                            <li class="nav-item" role="presentation">
                                <button class="nav-link text-secondary" id="tab-eticket" data-bs-toggle="tab"
                                    data-bs-target="#content-eticket" type="button" role="tab"
                                    aria-controls="content-eticket" aria-selected="false" disabled>
                                    5. E-Ticket &amp; BASTK
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>

                {{-- Card Isi Tab --}}
                <div class="card border-0" style="background-color: rgb(227 255 230)">
                    <div class="card-body tab-content-custom">
                        <div class="tab-content">
                            {{-- Isi Tab 4 --}}
                            <div class="tab-pane fade show active" id="content-verifikasipembayaran" role="tabpanel"
                                aria-labelledby="tab-verifikasipembayaran" tabindex="0">

                                <span class="tab-step">TAHAP 3</span>

                                <h5 class="fw-bold mb-5">
                                    Menunggu Verifikasi Pembayaran
                                </h5>

                                {{-- identitas --}}
                                <table class="mb-3">
                                    <tbody>
                                        <tr>
                                            <td>NAMA</td>
                                            <td width="20" class="text-right">:</td>
                                            <td>{{ $pengajuan->nama }}</td>
                                        </tr>
                                        <tr>
                                            <td>NIM/NO PENDAFTARAN SIMABA</td>
                                            <td width="20" class="text-right">:</td>
                                            <td>{{ $pengajuan->nim }}</td>
                                        </tr>
                                        <tr>
                                            <td>ANGKATAN</td>
                                            <td width="20" class="text-right">:</td>
                                            <td>{{ $pengajuan->angkatan }}</td>
                                        </tr>
                                        <tr>
                                            <td>EMAIL</td>
                                            <td width="20" class="text-right">:</td>
                                            <td>{{ $pengajuan->email }}</td>
                                        </tr>
                                        <tr>
                                            <td>TANGGAL LAHIR</td>
                                            <td width="20" class="text-right">:</td>
                                            <td>{{ \Carbon\Carbon::parse($pengajuan->tanggal_lahir)->format('d-m-Y') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>NO KTP</td>
                                            <td width="20" class="text-right">:</td>
                                            <td>{{ $pengajuan->no_ktp }}</td>
                                        </tr>
                                        <tr>
                                            <td>ALAMAT</td>
                                            <td width="20" class="text-right">:</td>
                                            <td>{!! $pengajuan->alamat !!}</td>
                                        </tr>
                                        <tr>
                                            <td>JENIS KELAMIN</td>
                                            <td width="20" class="text-right">:</td>
                                            <td>{{ $pengajuan->jenis_kelamin == 'L' ? 'Laki-Laki' : 'Perempuan' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>AGAMA</td>
                                            <td width="20" class="text-right">:</td>
                                            <td>{{ $pengajuan->agama }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>PRODI</td>
                                            <td width="20" class="text-right">:</td>
                                            <td>{{ $pengajuan->prodi }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>PROVINSI</td>
                                            <td width="20" class="text-right">:</td>
                                            <td>
                                                {{ $pengajuan->prov->name }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>KABUPATEN/KOTA</td>
                                            <td width="20" class="text-right">:</td>
                                            <td>
                                                {{ $pengajuan->kab->name }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>KODE POS</td>
                                            <td width="20" class="text-right">:</td>
                                            <td>
                                                {{ $pengajuan->kode_pos }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <div class="card border-2 border-dark mb-3" style="background-color: rgb(227 255 230)">
                                    <div class="card-header fw-bold">Pengajuan Pembayaran</div>
                                    <div class="card-body">

                                        <div class="row">
                                            <div class="col-xl-12">
                                                <table>
                                                    <tbody>
                                                        <tr>
                                                            <td>NO PENGAJUAN</td>
                                                            <td width="20" class="text-right">:</td>
                                                            <td>{{ $pengajuan->no_pengajuan }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>NO HP PENDAFTAR</td>
                                                            <td width="20" class="text-right">:</td>
                                                            <td>{{ $pengajuan->no_hp }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>JANGKA PEMBAYARAN</td>
                                                            <td width="20" class="text-right">:</td>
                                                            <td>{{ $pengajuan->jangka_pembayaran ?? '-' }} Bulan</td>
                                                        </tr>
                                                        <tr>
                                                            <td>PEMBAYARAN BULAN</td>
                                                            <td width="20" class="text-right">:</td>
                                                            <td>{{ $pengajuan->pembayaran_bulan ?? '-' }} Bulan</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BIAYA SEWA PER BULAN</td>
                                                            <td width="20" class="text-right">:</td>
                                                            <td>Rp
                                                                {{ number_format($pengajuan->biaya_sewa_per_bulan ?? 0, 0, ',', '.') }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>TOTAL SEWA</td>
                                                            <td width="20" class="text-right">:</td>
                                                            <td>Rp
                                                                {{ number_format($pengajuan->total_sewa ?? 0, 0, ',', '.') }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>TOTAL TARIF</td>
                                                            <td width="20" class="text-right">:</td>
                                                            <td>Rp
                                                                {{ number_format($pengajuan->total_tarif ?? 0, 0, ',', '.') }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>KODE UNIK</td>
                                                            <td width="20" class="text-right">:</td>
                                                            <td>Rp
                                                                {{ number_format($pengajuan->kode_unik ?? 0, 0, ',', '.') }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>TOTAL PEMBAYARAN</td>
                                                            <td width="20" class="text-right">:</td>
                                                            <td>Rp
                                                                {{ number_format($pengajuan->total_pembayaran ?? 0, 0, ',', '.') }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>BUKTI PEMBAYARAN</td>
                                                            <td width="20" class="text-right">:</td>
                                                            <td>
                                                                @if ($pengajuan->bukti_pembayaran)
                                                                    <a href="{{ asset('/img/pengajuanasrama/' . $pengajuan->no_pengajuan . '/bukti_pembayaran/' . $pengajuan->bukti_pembayaran) }}"
                                                                        target="_blank">
                                                                        Lihat File
                                                                    </a>
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('myscripts')
    <script>
        $(document).ready(function() {});
    </script>
@endpush
