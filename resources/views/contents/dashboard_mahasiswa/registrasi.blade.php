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
                                <button class="nav-link active" id="tab-registrasi" data-bs-toggle="tab"
                                    data-bs-target="#content-registrasi" type="button" role="tab"
                                    aria-controls="content-registrasi" aria-selected="true">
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
                                <button class="nav-link text-secondary" id="tab-verifikasipembayaran" data-bs-toggle="tab"
                                    data-bs-target="#content-verifikasipembayaran" type="button" role="tab"
                                    aria-controls="content-verifikasipembayaran" aria-selected="false" disabled>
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

                        <form id="formRegistrasi" enctype="multipart/form-data">
                            <div class="tab-content">
                                {{-- Isi Tab 1 --}}
                                <div class="tab-pane fade show active" id="content-registrasi" role="tabpanel"
                                    aria-labelledby="tab-registrasi" tabindex="0">

                                    <span class="tab-step">TAHAP 1</span>

                                    <h5 class="fw-bold mb-5">
                                        Registrasi Identitas & Skema Pembayaran
                                    </h5>

                                    {{-- identitas --}}
                                    <table class="mb-3">
                                        <tbody>
                                            <tr>
                                                <td>NAMA</td>
                                                <td width="20" class="text-right">:</td>
                                                <td>{{ $penyewa['namalengkap'] }}</td>
                                            </tr>
                                            <tr>
                                                <td>NIM/NO PENDAFTARAN SIMABA</td>
                                                <td width="20" class="text-right">:</td>
                                                <td>{{ $penyewa['nim'] }}</td>
                                            </tr>
                                            <tr>
                                                <td>ANGKATAN</td>
                                                <td width="20" class="text-right">:</td>
                                                <td>{{ $penyewa['angkatan'] }}</td>
                                            </tr>
                                            <tr>
                                                <td>TANGGAL LAHIR</td>
                                                <td width="20" class="text-right">:</td>
                                                <td>{{ \Carbon\Carbon::parse($penyewa['tanggal_lahir'])->format('d-m-Y') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>NO KTP</td>
                                                <td width="20" class="text-right">:</td>
                                                <td>{{ $penyewa['noktp'] }}</td>
                                            </tr>
                                            <tr>
                                                <td>PRODI</td>
                                                <td width="20" class="text-right">:</td>
                                                <td>{{ $penyewa['prodi'] }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    {{-- identitas --}}
                                    <div class="card border-2 border-dark mb-3" style="background-color: rgb(227 255 230)">
                                        <div class="card-header fw-bold">Identitas</div>
                                        <div class="card-body">
                                            {{-- no hp --}}
                                            <div class="row mb-3">
                                                <label for="no_hp" class="col-xl-2 col-form-label fw-bold">
                                                    No HP/WA Aktif
                                                    <sup class="text-danger">*</sup>
                                                </label>
                                                <div class="col-xl-10">
                                                    <input type="text" name="no_hp" class="form-control"
                                                        id="no_hp" placeholder="Masukkan no HP/WA yang aktif"
                                                        value="{{ $penyewa['nohp'] }}">
                                                </div>
                                            </div>
                                            {{-- email --}}
                                            <div class="row mb-3">
                                                <label for="email" class="col-xl-2 col-form-label fw-bold">
                                                    Email
                                                    <sup class="text-danger">*</sup>
                                                </label>
                                                <div class="col-xl-10">
                                                    <input type="text" name="email" class="form-control"
                                                        id="email" placeholder="Masukkan Email yang aktif"
                                                        value="{{ $penyewa['email'] }}">
                                                </div>
                                            </div>
                                            {{-- jenis kelamin --}}
                                            <div class="row mb-3">
                                                <label for="jenis_kelamin" class="col-xl-2 col-form-label fw-bold">Jenis
                                                    Kelamin
                                                    <span class="text-danger">*</span></label>
                                                <div class="col-xl-10">
                                                    <select class="form-control" name="jenis_kelamin" id="jenis_kelamin">
                                                        <option value="L"
                                                            {{ $penyewa['jenis_kelamin'] == 'L' ? 'selected' : '' }}>
                                                            Laki-laki
                                                        </option>
                                                        <option value="P"
                                                            {{ $penyewa['jenis_kelamin'] == 'P' ? 'selected' : '' }}>
                                                            Perempuan
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            {{-- agama --}}
                                            <div class="row mb-3">
                                                @php
                                                    $agama = ['Islam', 'Kristen', 'Hindu', 'Buddha'];
                                                @endphp
                                                <label for="agama" class="col-xl-2 col-form-label fw-bold">Agama
                                                    <span class="text-danger">*</span></label>
                                                <div class="col-xl-10">
                                                    <select class="form-control" name="agama" id="agama">
                                                        @foreach ($agama as $key => $value)
                                                            <option value="{{ $value }}"
                                                                {{ $value == $penyewa['agama'] ? 'selected' : '' }}>
                                                                {{ $value }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            {{-- alamat --}}
                                            <div class="row">
                                                <label for="alamat" class="col-xl-2 col-form-label fw-bold">
                                                    Alamat
                                                    <sup class="text-danger">*</sup>
                                                </label>
                                                <div class="col-xl-10">
                                                    <textarea name="alamat" class="form-control" id="alamat" placeholder="Masukkan alamat rumah yg lengkap">{!! $penyewa['alamat'] !!}</textarea>
                                                </div>
                                            </div>
                                            {{-- provinsi --}}
                                            <div class="row mb-3">
                                                <label for="provinsi" class="col-xl-2 col-form-label fw-bold">Provinsi
                                                    <span class="text-danger">*</span></label>
                                                <div class="col-xl-10">
                                                    <select class="form-control" name="provinsi" id="provinsi"
                                                        onchange="getKabupaten()">
                                                        @foreach (\App\Models\Provinsi::all() as $row)
                                                            <option value="{{ $row->id }}"
                                                                {{ $penyewa['provinsi'] == $row->id ? 'selected' : '' }}>
                                                                {{ $row->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            {{-- kabupaten --}}
                                            <div class="row mb-3">
                                                <label for="kabupaten" class="col-xl-2 col-form-label fw-bold">Kabupaten /
                                                    Kota
                                                    <span class="text-danger">*</span></label>
                                                <div class="col-xl-10">
                                                    <select class="form-control" name="kabupaten" id="kabupaten">
                                                    </select>
                                                </div>
                                            </div>
                                            {{-- kode pos --}}
                                            <div class="row">
                                                <label for="kode_pos" class="col-xl-2 col-form-label fw-bold">
                                                    Kode POS
                                                    <sup class="text-danger">*</sup>
                                                </label>
                                                <div class="col-xl-10">
                                                    <input type="text" name="kode_pos" class="form-control"
                                                        id="kode_pos" placeholder="Masukkan kode POS"
                                                        value="{{ $penyewa['kode_pos'] }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- kontak orangtua & darurat --}}
                                <div class="card border-2 border-dark mb-3" style="background-color: rgb(227 255 230)">
                                    <div class="card-header fw-bold">Kontak Darurat (Orang Tua / Wali)</div>
                                    <div class="card-body">
                                        {{-- kontak darurat 1 --}}
                                        <p>Kontak Utama (Wajib)</p>
                                        {{-- nama orangtua / wali --}}
                                        <div class="row mb-3">
                                            <label for="nama_orangtua1" class="col-xl-2 col-form-label fw-bold">
                                                Nama Lengkap Orang Tua/Wali
                                                <sup class="text-danger">*</sup>
                                            </label>
                                            <div class="col-xl-10">
                                                <input type="text" name="nama_orangtua1" class="form-control"
                                                    placeholder="Masukkan nama orangtua/wali"
                                                    value="{{ old('nama_orangtua1') }}" id="nama_orangtua1" />
                                                <div class="invalid-feedback"></div>
                                            </div>
                                        </div>
                                        {{-- hubungan --}}
                                        <div class="row mb-3">
                                            <label for="hubungan_orangtua1" class="col-xl-2 col-form-label fw-bold">
                                                Hubungan
                                                <sup class="text-danger">*</sup>
                                            </label>
                                            <div class="col-xl-10">
                                                <select name="hubungan_orangtua1" id="hubungan_orangtua1"
                                                    class="form-select">
                                                    <option value="">Pilih Hubungan</option>
                                                    <option value="Ayah"
                                                        {{ old('hubungan_orangtua1') == 'Ayah' ? 'selected' : '' }}>
                                                        Ayah
                                                    </option>
                                                    <option value="Ibu"
                                                        {{ old('hubungan_orangtua1') == 'Ibu' ? 'selected' : '' }}>
                                                        Ibu
                                                    </option>
                                                    <option value="Wali"
                                                        {{ old('hubungan_orangtua1') == 'Wali' ? 'selected' : '' }}>
                                                        Wali
                                                    </option>
                                                    <option value="Kakak / Saudari Kandung"
                                                        {{ old('hubungan_orangtua1') == 'Kakak / Saudari Kandung' ? 'selected' : '' }}>
                                                        Kakak / Saudari Kandung
                                                    </option>
                                                    <option value="Saudara Kandung"
                                                        {{ old('hubungan_orangtua1') == 'Saudara Kandung' ? 'selected' : '' }}>
                                                        Kakak / Saudara Kandung
                                                    </option>
                                                </select>
                                                <div class="invalid-feedback"></div>
                                            </div>
                                        </div>

                                        {{-- nomor HP --}}
                                        <div class="row mb-3">
                                            <label for="no_hp_orangtua1" class="col-xl-2 col-form-label fw-bold">
                                                No. HP
                                                <sup class="text-danger">*</sup>
                                            </label>
                                            <div class="col-xl-10">
                                                <input type="tel" name="no_hp_orangtua1" id="no_hp_orangtua1"
                                                    class="form-control" placeholder="Masukkan no hp"
                                                    value="{{ old('no_hp_orangtua1') }}" />
                                                <div class="invalid-feedback"></div>
                                            </div>
                                        </div>

                                        {{-- alamat --}}
                                        <div class="row mb-3">
                                            <label for="alamat_orangtua1" class="col-xl-2 col-form-label fw-bold">
                                                Alamat
                                                <sup class="text-danger">*</sup>
                                            </label>
                                            <div class="col-xl-10">
                                                <textarea name="alamat_orangtua1" id="alamat_orangtua1" class="form-control" rows="3"
                                                    placeholder="Masukkan alamat lengkap orangtua/wali">{{ old('alamat_orangtua1') }}</textarea>
                                                <div class="invalid-feedback"></div>
                                            </div>
                                        </div>

                                        {{-- kontak alternatif 2 --}}
                                        <p>Kontak Alternatif 2</p>
                                        {{-- nama orangtua / wali --}}
                                        <div class="row mb-3">
                                            <label for="nama_orangtua2" class="col-xl-2 col-form-label fw-bold">
                                                Nama Lengkap Orang Tua/Wali
                                            </label>
                                            <div class="col-xl-10">
                                                <input type="text" name="nama_orangtua2" class="form-control"
                                                    placeholder="Masukkan nama orangtua/wali"
                                                    value="{{ old('nama_orangtua2') }}" id="nama_orangtua2" />
                                                <div class="invalid-feedback"></div>
                                            </div>
                                        </div>

                                        {{-- hubungan --}}
                                        <div class="row mb-3">
                                            <label for="hubungan_orangtua2" class="col-xl-2 col-form-label fw-bold">
                                                Hubungan
                                            </label>
                                            <div class="col-xl-10">
                                                <select name="hubungan_orangtua2" id="hubungan_orangtua2"
                                                    class="form-select">
                                                    <option value="">Pilih Hubungan</option>

                                                    <option value="Ayah"
                                                        {{ old('hubungan_orangtua2') == 'Ayah' ? 'selected' : '' }}>
                                                        Ayah
                                                    </option>

                                                    <option value="Ibu"
                                                        {{ old('hubungan_orangtua2') == 'Ibu' ? 'selected' : '' }}>
                                                        Ibu
                                                    </option>

                                                    <option value="Wali"
                                                        {{ old('hubungan_orangtua2') == 'Wali' ? 'selected' : '' }}>
                                                        Wali
                                                    </option>

                                                    <option value="Kakak / Saudari Kandung"
                                                        {{ old('hubungan_orangtua2') == 'Kakak / Saudari Kandung' ? 'selected' : '' }}>
                                                        Kakak / Saudari Kandung
                                                    </option>

                                                    <option value="Saudara Kandung"
                                                        {{ old('hubungan_orangtua2') == 'Saudara Kandung' ? 'selected' : '' }}>
                                                        Kakak / Saudara Kandung
                                                    </option>
                                                </select>
                                                <div class="invalid-feedback"></div>
                                            </div>
                                        </div>

                                        {{-- nomor HP --}}
                                        <div class="row mb-3">
                                            <label for="no_hp_orangtua2" class="col-xl-2 col-form-label fw-bold">
                                                No. HP
                                            </label>
                                            <div class="col-xl-10">
                                                <input type="tel" name="no_hp_orangtua2" id="no_hp_orangtua2"
                                                    class="form-control" placeholder="Masukkan no HP"
                                                    value="{{ old('no_hp_orangtua2') }}" />
                                                <div class="invalid-feedback"></div>
                                            </div>
                                        </div>

                                        {{-- alamat --}}
                                        <div class="row">
                                            <label for="alamat_orangtua2" class="col-xl-2 col-form-label fw-bold">
                                                Alamat
                                            </label>
                                            <div class="col-xl-10">
                                                <textarea name="alamat_orangtua2" id="alamat_orangtua2" class="form-control" rows="3"
                                                    placeholder="Masukkan alamat lengkap orangtua/wali">{{ old('alamat_orangtua2') }}</textarea>
                                                <div class="invalid-feedback"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- prefensi hunian kamar --}}
                                <div class="card border-2 border-dark mb-3" style="background-color: rgb(227 255 230)">
                                    <div class="card-header fw-bold">Preferensi Hunian & Catatan Khusus</div>
                                    <div class="card-body">
                                        {{-- tipe asrama --}}
                                        <div class="row mb-3">
                                            <label for="tipe_asrama" class="col-xl-2 col-form-label fw-bold">
                                                Tipe Asrama
                                                <sup class="text-danger">*</sup>
                                            </label>
                                            <div class="col-xl-10">
                                                <select name="tipe_asrama" id="tipe_asrama" class="form-select">
                                                    <option value="">Pilih Tipe Asrama</option>
                                                    @foreach (\App\Models\Kamar::select('tipe_asrama_id', 'kapasitas')->groupBy('tipe_asrama_id', 'kapasitas')->orderBy('tipe_asrama_id', 'ASC')->get() as $row)
                                                        <option
                                                            value="Lokasi: {{ $row->type->nama }} - Kapasitas: {{ $row->kapasitas }}">
                                                            Lokasi: {{ $row->type->nama }} - Kapasitas:
                                                            {{ $row->kapasitas }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <div class="invalid-feedback"></div>
                                            </div>
                                        </div>
                                        {{-- kebutuhan khusus / aksesibilitas --}}
                                        <div class="row">
                                            <label for="kebutuhan_khusus" class="col-xl-2 col-form-label fw-bold">
                                                Kebutuhan Khusus / Aksesibilitas
                                            </label>
                                            <div class="col-xl-10">
                                                <input type="text" name="kebutuhan_khusus" class="form-control"
                                                    placeholder="Contoh: Tidak ada / Membutuhkan lantai dasar"
                                                    value="{{ old('kebutuhan_khusus') }}" id="kebutuhan_khusus" />
                                                <div class="invalid-feedback"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- metode persetujuan orangtua --}}
                                <div class="card border-2 border-dark mb-3" style="background-color: rgb(227 255 230)">
                                    <div class="card-header fw-bold">Metode Persetujuan Orang Tua / Wali (F-20)</div>
                                    <div class="card-body">
                                        {{-- metode persetujuan orangtua --}}
                                        <div class="row">
                                            <label for="metode_persetujuan" class="col-xl-2 col-form-label fw-bold">
                                                Metode persetujuan
                                                <sup class="text-danger">*</sup>
                                            </label>
                                            <div class="col-xl-10">
                                                <select name="metode_persetujuan" id="metode_persetujuan"
                                                    class="form-select">
                                                    <option value="dokumen_fisik_f20">Dokumen Fisik F-20 (Dicetak,
                                                        ditandatangani basah, dan diserahkan saat check-in)</option>
                                                    <option value="persetujuan_elektronik">Persetujuan Elektronik via
                                                        Portal (Kode OTP dikirim langsung ke WhatsApp Wali)</option>
                                                    <option value="verifikasi_jarak_jauh">Verifikasi Jarak Jauh (Video
                                                        Call langsung dengan Petugas Asrama)</option>
                                                    <option value="penggunaan_kembali_kip">Penggunaan Kembali Dokumen
                                                        KIP (Khusus Penerima Beasiswa KIP-Kuliah)</option>
                                                </select>
                                                <div class="invalid-feedback"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- upload --}}
                                <div class="card border-2 border-dark mb-3" style="background-color: rgb(227 255 230)">
                                    <div class="card-header fw-bold">Upload Foto KTP / Foto Selfie</div>
                                    <div class="card-body">
                                        {{-- FOTO KTP --}}
                                        <div class="row align-items-center mb-3">
                                            <div class="col-12">

                                                <input type="file" name="foto_ktp" id="foto_ktp" class="d-none"
                                                    accept=".jpg,.jpeg,.png,image/jpeg,image/png">

                                                <label for="foto_ktp" id="area_ktp"
                                                    class="w-100 p-3 text-center border border-2 rounded-3"
                                                    style="border-style: dashed !important; cursor: pointer; background: white;">

                                                    <div id="upload_ktp">
                                                        <i class="fas fa-camera fa-2x text-success mb-2"></i>
                                                        <div class="fw-bold small">Klik untuk Foto KTP</div>
                                                        <small class="text-muted">JPG, JPEG, PNG</small>
                                                    </div>

                                                    <div id="preview_ktp" style="display:none;">
                                                        <img id="gambar_ktp" src=""
                                                            class="img-fluid rounded mb-2"
                                                            style="max-height: 150px; object-fit: contain;">
                                                        <div class="text-success fw-bold small">
                                                            <i class="fas fa-check-circle"></i> Foto berhasil dipilih
                                                        </div>
                                                        <small id="nama_foto_ktp" class="text-muted"></small>
                                                        <div class="small text-primary mt-1">Klik untuk ganti foto</div>
                                                    </div>
                                                </label>
                                            </div>

                                            {{-- <div class="col-6 text-center">
                                                <small class="fw-bold text-muted">Contoh Foto KTP</small><br>
                                                <img src="{{ asset('img/examples/contoh_ktp.jpeg') }}"
                                                    class="img-thumbnail mt-1"
                                                    style="width: 180px; max-width: 100%; height: 110px; object-fit: contain;">
                                            </div> --}}
                                        </div>

                                        {{-- FOTO SELFIE --}}
                                        <div class="row align-items-center">
                                            <div class="col-12">

                                                <input type="file" name="foto_selfi" id="foto_selfi" class="d-none"
                                                    accept=".jpg,.jpeg,.png,image/jpeg,image/png">

                                                <label for="foto_selfi" id="area_selfi"
                                                    class="w-100 p-3 text-center border border-2 rounded-3"
                                                    style="border-style: dashed !important; cursor: pointer; background: white;">

                                                    <div id="upload_selfi">
                                                        <i class="fas fa-camera fa-2x text-success mb-2"></i>
                                                        <div class="fw-bold small">Klik untuk Foto Selfie</div>
                                                        <small class="text-muted">JPG, JPEG, PNG</small>
                                                    </div>

                                                    <div id="preview_selfi" style="display:none;">
                                                        <img id="gambar_selfi" src=""
                                                            class="img-fluid rounded mb-2"
                                                            style="max-height: 150px; object-fit: contain;">
                                                        <div class="text-success fw-bold small">
                                                            <i class="fas fa-check-circle"></i> Foto berhasil dipilih
                                                        </div>
                                                        <small id="nama_foto_selfi" class="text-muted"></small>
                                                        <div class="small text-primary mt-1">Klik untuk ganti foto</div>
                                                    </div>
                                                </label>
                                            </div>

                                            {{-- <div class="col-6 text-center">
                                                <small class="fw-bold text-muted">Contoh Foto Selfie</small><br>
                                                <img src="{{ asset('img/examples/selfi.jpg') }}"
                                                    class="img-thumbnail mt-1"
                                                    style="width: 120px; max-width: 100%; height: 160px; object-fit: cover;">
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>

                                {{-- pembayaran --}}
                                <div class="card border-2 border-dark mb-3" style="background-color: rgb(227 255 230)">
                                    <div class="card-header fw-bold">Skema Pembayaran Sewa Kamar Asrama</div>
                                    <div class="card-body">
                                        <div class="small mb-3">
                                            {{-- <i class="fa fa-info-circle me-1"></i> --}}
                                            Pilih jangka waktu pembayaran sewa di muka. Kontrak hunian mengikat minimal
                                            6 bulan (1 semester) atau 12 bulan (1 tahun).
                                        </div>

                                        <div id="labelcardpayment"></div>

                                        <h6 class="fw-semibold mb-3">
                                            Pilih Opsi Bayar Sewa Awal:
                                        </h6>

                                        <div class="row g-3">
                                            {{-- 1 Bulan --}}
                                            <div class="col-6 col-xl-2">
                                                <label class="payment-option w-100" for="bayar_1_bulan">
                                                    <input type="radio" class="payment-radio" name="jangka_pembayaran"
                                                        id="bayar_1_bulan" value="1" data-harga="500000">

                                                    <div class="payment-card" onclick="showCardPayment(1)">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div>
                                                                <div class="fw-bold fs-6">1 Bulan</div>
                                                                <div class="text-muted small">RP. 500.000</div>
                                                                <div class="text-muted small">Bayar bln ke-1</div>
                                                            </div>
                                                            <span class="check-icon"><i class="fa fa-check"></i></span>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>

                                            {{-- 2 Bulan --}}
                                            <div class="col-6 col-xl-2">
                                                <label class="payment-option w-100" for="bayar_2_bulan">
                                                    <input type="radio" class="payment-radio" name="jangka_pembayaran"
                                                        id="bayar_2_bulan" value="2" data-harga="1000000">

                                                    <div class="payment-card" onclick="showCardPayment(2)">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div>
                                                                <div class="fw-bold fs-6">2 Bulan</div>
                                                                <div class="text-muted small">RP. 1.000.000</div>
                                                                <div class="text-muted small">Bayar 2 bln awal</div>
                                                            </div>
                                                            <span class="check-icon"><i class="fa fa-check"></i></span>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>

                                            {{-- 3 Bulan --}}
                                            <div class="col-6 col-xl-2">
                                                <label class="payment-option w-100" for="bayar_3_bulan">
                                                    <input type="radio" class="payment-radio" name="jangka_pembayaran"
                                                        id="bayar_3_bulan" value="3" data-harga="1500000">

                                                    <div class="payment-card" onclick="showCardPayment(3)">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div>
                                                                <div class="fw-bold fs-6">3 Bulan</div>
                                                                <div class="text-muted small">RP. 1.500.000</div>
                                                                <div class="text-muted small">Bayar 3 bln awal</div>
                                                            </div>
                                                            <span class="check-icon"><i class="fa fa-check"></i></span>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>

                                            {{-- 4 Bulan --}}
                                            <div class="col-6 col-xl-2">
                                                <label class="payment-option w-100" for="bayar_4_bulan">
                                                    <input type="radio" class="payment-radio" name="jangka_pembayaran"
                                                        id="bayar_4_bulan" value="4" data-harga="2000000">

                                                    <div class="payment-card" onclick="showCardPayment(4)">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div>
                                                                <div class="fw-bold fs-6">4 Bulan</div>
                                                                <div class="text-muted small">RP. 2.000.000</div>
                                                                <div class="text-muted small">Bayar 4 bln awal</div>
                                                            </div>
                                                            <span class="check-icon">
                                                                <i class="fa fa-check"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>

                                            {{-- 6 Bulan --}}
                                            <div class="col-6 col-xl-2">
                                                <label class="payment-option w-100" for="bayar_6_bulan">
                                                    <input type="radio" class="payment-radio" name="jangka_pembayaran"
                                                        id="bayar_6_bulan" value="6" data-harga="3000000">

                                                    <div class="payment-card" onclick="showCardPayment(5)">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div>
                                                                <div class="fw-bold fs-6">6 Bulan</div>
                                                                <div class="text-muted small">RP. 3.000.000</div>
                                                                <div class="text-muted small">Lunas 1 Semester</div>
                                                            </div>
                                                            <span class="check-icon"><i class="fa fa-check"></i></span>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>

                                            {{-- 12 Bulan --}}
                                            <div class="col-6 col-xl-2">
                                                <label class="payment-option w-100" for="bayar_12_bulan">
                                                    <input type="radio" class="payment-radio" name="jangka_pembayaran"
                                                        id="bayar_12_bulan" value="12" data-harga="6000000">

                                                    <div class="payment-card" onclick="showCardPayment(6)">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div>
                                                                <div class="fw-bold fs-6">12 Bulan</div>
                                                                <div class="text-muted small">RP. 6.000.000</div>
                                                                <div class="text-muted small">Lunas 1 Tahun Penuh</div>
                                                            </div>
                                                            <span class="check-icon"><i class="fa fa-check"></i></span>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center justify-content-end">
                                    <button type="button" class="btn btn-success" onclick="validasiRegistrasi()">
                                        <span class="me-1">Selanjutnya</span> <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('myscripts')
    <script>
        $(document).ready(function() {
            function previewFoto(inputId, uploadId, previewId, gambarId, namaId) {

                $('#' + inputId).on('change', function() {

                    const file = this.files[0];

                    if (!file) return;

                    // Validasi format
                    const formatDiizinkan = ['image/jpeg', 'image/png'];

                    if (!formatDiizinkan.includes(file.type)) {
                        alert('Format foto harus JPG, JPEG, atau PNG!');
                        $(this).val('');
                        return;
                    }

                    // Baca file gambar
                    const reader = new FileReader();

                    reader.onload = function(e) {

                        // Tampilkan gambar
                        $('#' + gambarId).attr('src', e.target.result);

                        // Sembunyikan area upload awal
                        $('#' + uploadId).hide();

                        // Tampilkan preview
                        $('#' + previewId).show();

                        // Tampilkan nama file
                        $('#' + namaId).text(file.name);
                    };

                    reader.readAsDataURL(file);
                });
            }

            previewFoto(
                'foto_ktp',
                'upload_ktp',
                'preview_ktp',
                'gambar_ktp',
                'nama_foto_ktp'
            );

            previewFoto(
                'foto_selfi',
                'upload_selfi',
                'preview_selfi',
                'gambar_selfi',
                'nama_foto_selfi'
            );
        });


        $(document).ready(function() {
            const BIAYA_SEWA_PER_BULAN = 500000;

            // Format nominal Rupiah
            function formatRupiah(nominal) {
                return 'Rp' + Number(nominal || 0).toLocaleString('id-ID');
            }

            // Perbarui ringkasan pembayaran
            function updatePembayaran() {
                const pilihan = $('input[name="jangka_pembayaran"]:checked');

                if (!pilihan.length) {
                    $('#jangkaSewa').text('Belum dipilih');
                    $('#totalSewa').text(formatRupiah(0));
                    $('#totalPembayaran').text(formatRupiah(0));
                    return;
                }

                const bulan = parseInt(pilihan.val(), 10) || 0;
                const totalSewa = bulan * BIAYA_SEWA_PER_BULAN;
                const totalPembayaran = totalSewa;

                $('#jangkaSewa').text(bulan + ' Bulan');
                $('#totalSewa').text(formatRupiah(totalSewa));
                $('#totalPembayaran').text(formatRupiah(totalPembayaran));
            }

            // Perbarui total ketika jangka sewa berubah
            $('input[name="jangka_pembayaran"]').on('change', function() {
                updatePembayaran();
            });

            // Hilangkan pesan validasi ketika bank dipilih
            $(document).on('change', 'input[name="bank_id"]', function() {
                $('#bankValidation').addClass('d-none');
            });

            // Inisialisasi
            updatePembayaran();

            const fieldsRegistrasi = [{
                    id: 'email',
                    label: 'Email'
                },
                {
                    id: 'jenis_kelamin',
                    label: 'Jenis Kelamin'
                },
                {
                    id: 'agama',
                    label: 'Agama'
                },
                {
                    id: 'provinsi',
                    label: 'Provinsi'
                },
                {
                    id: 'kabupaten',
                    label: 'Kabupaten'
                },
                {
                    id: 'no_hp',
                    label: 'No HP/WA'
                },
                {
                    id: 'kode_pos',
                    label: 'Kode POS'
                },
                {
                    id: 'alamat',
                    label: 'Alamat'
                },
                {
                    id: 'nama_orangtua1',
                    label: 'Nama Orang Tua'
                },
                {
                    id: 'hubungan_orangtua1',
                    label: 'Hubungan dengan Calon Mahasiswa'
                },
                {
                    id: 'no_hp_orangtua1',
                    label: 'Nomor HP Orang Tua'
                },
                {
                    id: 'alamat_orangtua1',
                    label: 'Alamat Orang Tua'
                },
                {
                    id: 'tipe_asrama',
                    label: 'Tipe Asrama'
                },
                {
                    id: 'metode_persetujuan',
                    label: 'Metode Persetujuan'
                },
                {
                    id: 'foto_ktp',
                    label: 'Foto KTP'
                },
                {
                    id: 'foto_selfi',
                    label: 'Foto Selfie Bersama KTP'
                }
            ];

            const ekstensiFotoDiizinkan = ['jpg', 'jpeg', 'png'];

            // Memeriksa format file foto
            function cekFormatFoto($input) {
                const files = $input[0].files;

                if (!files || files.length === 0) {
                    return false;
                }

                const ekstensi = files[0].name.split('.').pop().toLowerCase();

                return ekstensiFotoDiizinkan.includes(ekstensi);
            }

            // Fokus dan scroll otomatis ke input yang error
            function fokusInputError($input) {
                if (!$input || !$input.length) return;

                $('html, body').stop().animate({
                    scrollTop: $input.offset().top - 120
                }, 400, function() {
                    $input.trigger('focus');
                });
            }

            window.validasiRegistrasi = function() {
                for (const field of fieldsRegistrasi) {
                    const $input = $('#' + field.id);

                    if (!$input.length) continue;

                    // Validasi file
                    if ($input.attr('type') === 'file') {

                        if (!$input[0].files || $input[0].files.length === 0) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Data Belum Lengkap',
                                text: `Silakan unggah ${field.label} terlebih dahulu`,
                                confirmButtonText: 'Mengerti'
                            }).then(() => {
                                fokusInputError($input);
                            });

                            return false;
                        }

                        if (!cekFormatFoto($input)) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Format File Tidak Valid',
                                text: `${field.label} hanya boleh menggunakan format JPG, JPEG, atau PNG.`,
                                confirmButtonText: 'Mengerti'
                            }).then(() => {
                                $input.val('');
                                fokusInputError($input);
                            });

                            return false;
                        }

                    } else if (!$input.val() || $input.val().trim() === '') {

                        Swal.fire({
                            icon: 'warning',
                            title: 'Data Belum Lengkap',
                            text: `Silakan lengkapi ${field.label} terlebih dahulu`,
                            confirmButtonText: 'Mengerti'
                        }).then(() => {
                            fokusInputError($input);
                        });

                        return false;
                    }
                }

                // Validasi pembayaran
                const sewa = $('input[name="jangka_pembayaran"]:checked');

                if (!sewa.length) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian!',
                        text: 'Silakan pilih pembayaran',
                        confirmButtonText: 'Mengerti'
                    }).then(() => {
                        fokusInputError(
                            $('input[name="jangka_pembayaran"]').first()
                        );
                    });

                    return false;
                }

                const bulan = parseInt(sewa.val());
                const totalSewa = bulan * BIAYA_SEWA_PER_BULAN;
                const totalPembayaran = totalSewa;


                // Konfirmasi akhir sebelum mengajukan
                Swal.fire({
                    title: 'Konfirmasi Identitas & Skema Pembayaran',
                    icon: 'warning',
                    width: 550,
                    html: `
                                <div style="text-align:left">
                                    <p>
                                        Mohon periksa kembali seluruh data identitas dan skema pembayaran Anda
                                    </p>
                                </div>
                            `,
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Saya Yakin',
                    cancelButtonText: 'Periksa Kembali',
                    confirmButtonColor: '#198754',
                    cancelButtonColor: '#6c757d',
                    reverseButtons: true,
                    allowOutsideClick: false
                }).then((konfirmasi) => {

                    // Pengguna memilih mengisi ulang dari awal
                    if (konfirmasi.isDenied) {
                        window.location.reload();
                        return;
                    }

                    if (!konfirmasi.isConfirmed) {
                        return;
                    }

                    // Tampilkan loading
                    Swal.fire({
                        title: 'Sedang Memproses...',
                        text: 'Mohon tunggu, pengajuan Anda sedang dikirim.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Ambil seluruh data identitas dari form
                    const form = $('#formRegistrasi')[0];

                    const dataIdentitas = {};

                    if (form) {
                        const formData = new FormData(form);

                        formData.forEach((value, key) => {
                            if (value instanceof File) {
                                dataIdentitas[key] = value.name ? {
                                        nama_file: value.name,
                                        ukuran: value.size,
                                        tipe: value.type
                                    } :
                                    null;
                            } else {
                                if (Object.prototype.hasOwnProperty.call(
                                        dataIdentitas, key)) {
                                    if (!Array.isArray(dataIdentitas[key])) {
                                        dataIdentitas[key] = [dataIdentitas[key]];
                                    }

                                    dataIdentitas[key].push(value);
                                } else {
                                    dataIdentitas[key] = value;
                                }
                            }
                        });
                    }

                    // Seluruh data pengajuan
                    const dataPengajuan = {
                        identitas: dataIdentitas,

                        pembayaran: {
                            pembayaran_bulan: bulan,
                            biaya_sewa_per_bulan: BIAYA_SEWA_PER_BULAN,
                            total_sewa: totalSewa,
                            total_pembayaran: totalPembayaran,

                            // metode_pembayaran: {
                            //     bank_id: bank.val(),
                            //     nama_bank: namaBank,
                            //     nomor_rekening: nomorRekening,
                            //     nama_pemilik: namaPemilik
                            // }
                        }
                    };

                    // Kirim data ke Laravel menggunakan AJAX
                    const formData = new FormData();

                    // Data pengajuan
                    formData.append('data_pengajuan', JSON.stringify(dataPengajuan));

                    // File KTP
                    const fotoKtp = $('#foto_ktp')[0].files[0];
                    if (fotoKtp) {
                        formData.append('foto_ktp', fotoKtp);
                    }

                    // File Selfie
                    const fotoSelfi = $('#foto_selfi')[0].files[0];
                    if (fotoSelfi) {
                        formData.append('foto_selfi', fotoSelfi);
                    }

                    $.ajax({
                        url: "{{ route('pengguna.register') }}",
                        method: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.status == 200) {
                                Swal.fire({
                                    title: "Success",
                                    icon: response.icon,
                                    text: response.message,
                                    timer: 5000,
                                    showConfirmButton: false,
                                    didClose: () => {
                                        location.reload();
                                    }
                                });
                            } else {
                                Swal.fire({
                                    icon: response.icon,
                                    text: response.message
                                });
                            }
                        },
                    });
                });
            }
        });

        function showCardPayment(v) {
            if (v == 1) {
                $("#labelcardpayment").empty()
                $("#labelcardpayment").append(`
                    <div class="alert alert-success small mb-3">
                        <i class="fa fa-info-circle me-1"></i>
                        Bertahap: Bayar 1 bln di muka. Sisa 5 bln (Rp2,5 jt) ditagihkan berkala via portal asrama
                    </div>
                `)
            } else if (v == 2) {
                $("#labelcardpayment").empty()
                $("#labelcardpayment").append(`
                    <div class="alert alert-success small mb-3">
                        <i class="fa fa-info-circle me-1"></i>
                       Bertahap: Bayar 2 bln di muka. Sisa 4 bln (Rp2 jt) ditagihkan berkala via portal asrama
                    </div>
                `)
            } else if (v == 3) {
                $("#labelcardpayment").empty()
                $("#labelcardpayment").append(`
                    <div class="alert alert-success small mb-3">
                        <i class="fa fa-info-circle me-1"></i>
                        Bertahap: Bayar 3 bln di muka. Sisa 3 bln (Rp1,5 jt) ditagihkan berkala via portal asrama
                    </div>
                `)
            } else if (v == 4) {
                $("#labelcardpayment").empty()
                $("#labelcardpayment").append(`
                    <div class="alert alert-success small mb-3">
                        <i class="fa fa-info-circle me-1"></i>
                        Bertahap: Bayar 4 bln di muka. Sisa 3 bln (Rp2 jt) ditagihkan berkala via portal asrama
                    </div>
                `)
            } else if (v == 5) {
                $("#labelcardpayment").empty()
                $("#labelcardpayment").append(`
                    <div class="alert alert-success small mb-3">
                        <i class="fa fa-info-circle me-1"></i>
                        Lunas: Bayar 6 bln di muka. Bebas tagihan berkala selama kontrak
                    </div>
                `)
            } else if (v == 6) {
                $("#labelcardpayment").empty()
                $("#labelcardpayment").append(`
                    <div class="alert alert-success small mb-3">
                        <i class="fa fa-info-circle me-1"></i>
                        Lunas: Bayar 12 bln di muka. Bebas tagihan berkala selama kontrak
                    </div>
                `)
            } else {
                $("#labelcardpayment").empty()
            }
        }

        getKabupaten();

        function getKabupaten() {
            const provinsi = $("#provinsi").val();

            $.ajax({
                url: "{{ route('pilihkabupaten') }}",
                type: "POST",
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    prov_id: provinsi,
                    kab_id: "{{ $penyewa['kota'] }}"
                },
                success: function(response) {
                    if (response.message == "success") {
                        $("#kabupaten").empty();
                        $("#kabupaten").append(
                            '<option value="">-- Pilih --</option>'
                        );
                        $("#kabupaten").append(response.dataHTML.trim());
                    }
                },
            });
        }
    </script>
@endpush
