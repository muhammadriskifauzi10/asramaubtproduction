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
                                <button class="nav-link active" id="tab-pembayaran" data-bs-toggle="tab"
                                    data-bs-target="#content-pembayaran" type="button" role="tab"
                                    aria-controls="content-pembayaran" aria-selected="false">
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

                        <form id="formPembayaran" enctype="multipart/form-data">
                            <div class="tab-content">
                                {{-- Isi Tab 3 --}}
                                <div class="tab-pane fade show active" id="content-pembayaran" role="tabpanel"
                                    aria-labelledby="tab-pembayaran" tabindex="0">

                                    <span class="tab-step">TAHAP 2</span>

                                    <h5 class="fw-bold mb-5">
                                        Pembayaran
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

                                    <div class="card border-2 border-dark mb-3"
                                        style="background-color: rgb(227 255 230)">
                                        <div class="card-header fw-bold">Rincian Pembayaran</div>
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
                                                            {{-- <tr>
                                                                <td>NAMA BANK</td>
                                                                <td width="20" class="text-right">:</td>
                                                                <td>{{ $pengajuan->nama_bank ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>NOMOR REKENING</td>
                                                                <td width="20" class="text-right">:</td>
                                                                <td>{{ $pengajuan->nomor_rekening ?? '-' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>NAMA PEMILIK</td>
                                                                <td width="20" class="text-right">:</td>
                                                                <td>{{ $pengajuan->nama_pemilik ?? '-' }}</td>
                                                            </tr> --}}
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- pembayaran --}}
                                    <div class="card border-2 border-dark mb-3"
                                        style="background-color: rgb(227 255 230)">
                                        <div class="card-header fw-bold"> Pilih Metode Pembayaran</div>
                                        <div class="card-body">
                                            <div class="bg-light rounded-3 p-3">
                                                <div class="mb-3">
                                                    <div id="bankLoading" class="bank-loading">
                                                        <div class="spinner-border spinner-border-sm text-success me-2"
                                                            role="status">
                                                        </div>
                                                        Memuat daftar rekening bank...
                                                    </div>

                                                    <div id="bankError" class="alert alert-danger d-none" role="alert">
                                                        Gagal memuat daftar rekening bank.
                                                        <button type="button" class="btn btn-sm btn-outline-danger ms-2"
                                                            id="btnReloadBank">
                                                            Coba Lagi
                                                        </button>
                                                    </div>

                                                    <div id="bankEmpty" class="alert alert-warning d-none">
                                                        Tidak ada rekening bank yang tersedia.
                                                    </div>

                                                    <div class="row g-3" id="bankList"></div>

                                                    <div class="invalid-feedback d-block d-none" id="bankValidation">
                                                        Silakan pilih metode pembayaran terlebih dahulu.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- upload --}}
                                    <div class="card border-2 border-dark mb-3"
                                        style="background-color: rgb(227 255 230)">
                                        <div class="card-header fw-bold">Upload Bukti Pembayaran</div>
                                        <div class="card-body">
                                            {{-- upload bukti pembayaran --}}
                                            <div class="row">
                                                <label for="bukti_pembayaran" class="col-xl-2 col-form-label fw-bold">
                                                    Bukti Pembayaran
                                                    <sup class="text-danger">*</sup>
                                                </label>
                                                <div class="col-xl-10">
                                                    <input type="file" name="bukti_pembayaran" class="form-control"
                                                        id="bukti_pembayaran"
                                                        accept=".jpg,.jpeg,.png,image/jpeg,image/png" />
                                                    <div class="invalid-feedback"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-end">
                                        <button type="button" class="btn btn-success" onclick="onSave()">
                                            <i class="fa fa-paper-plane me-1"></i> Simpan dan Ajukan
                                        </button>
                                    </div>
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
            const API_BANK = 'https://sia.ubtsu.ac.id/api/bank';

            // Render pilihan rekening bank
            function renderBank(banks) {
                const bankList = $('#bankList');

                bankList.empty();

                // Hanya tampilkan rekening aktif yang bisa menerima pembayaran
                const rekeningAktif = banks.filter(function(bank) {
                    if (bank.id == 1 || bank.id == 4) {
                        return false;
                    }

                    return bank.is_active === true &&
                        bank.can_receive === true;
                });

                if (rekeningAktif.length === 0) {
                    $('#bankEmpty').removeClass('d-none');
                    return;
                }

                $('#bankEmpty').addClass('d-none');

                rekeningAktif.forEach(function(bank) {
                    const id = String(bank.id);
                    const radioId = 'bank_' + id;

                    // Bangun elemen menggunakan jQuery agar data API
                    // dimasukkan sebagai teks, bukan HTML mentah.
                    const label = $('<label>', {
                        class: 'bank-option w-100',
                        for: radioId
                    });

                    const radio = $('<input>', {
                        type: 'radio',
                        class: 'bank-radio',
                        name: 'bank_id',
                        id: radioId,
                        value: id
                    });

                    const card = $('<div>', {
                        class: 'bank-card'
                    });

                    const header = $('<div>', {
                        class: 'd-flex justify-content-between align-items-start gap-2'
                    });

                    const bankName = $('<div>', {
                        class: 'bank-name'
                    }).text(bank.name || 'Nama bank tidak tersedia');

                    const checkIcon = $('<span>', {
                        class: 'bank-check-icon'
                    }).append(
                        $('<i>', {
                            class: 'fa fa-check'
                        })
                    );

                    const accountNumber = $('<div>', {
                        class: 'bank-account-number mt-3'
                    }).text(bank.account_number || '-');

                    const accountName = $('<div>', {
                        class: 'bank-account-name mt-1'
                    }).text('a.n. ' + (bank.account_name || '-'));

                    const badge = $('<span>', {
                        class: 'badge bg-success-subtle text-success mt-3'
                    }).text('Transfer Bank');

                    header.append(bankName, checkIcon);

                    card.append(
                        header,
                        accountNumber,
                        accountName,
                        badge
                    );

                    label.append(radio, card);

                    bankList.append(
                        $('<div>', {
                            class: 'col-lg-6'
                        }).append(label)
                    );
                });
            }

            // Ambil rekening bank dari API
            function loadBank() {
                $('#bankLoading').removeClass('d-none');
                $('#bankError').addClass('d-none');
                $('#bankEmpty').addClass('d-none');
                $('#bankList').empty();

                $.ajax({
                    url: API_BANK,
                    method: 'GET',
                    dataType: 'json',
                    timeout: 15000,

                    success: function(response) {
                        const banks = Array.isArray(response) ?
                            response :
                            (response.data || []);

                        renderBank(banks);
                    },

                    error: function(xhr, status, error) {
                        console.error('Gagal mengambil data bank:', error);

                        $('#bankError').removeClass('d-none');
                    },

                    complete: function() {
                        $('#bankLoading').addClass('d-none');
                    }
                });
            }

            // Muat ulang rekening bank
            $('#btnReloadBank').on('click', function() {
                loadBank();
            });

            // Inisialisasi
            loadBank();
        });

        function onSave() {
            const bank = $('input[name="bank_id"]:checked');
            let file = $('#bukti_pembayaran')[0].files[0];

            if (!bank.length) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian!',
                    text: 'Silakan pilih metode pembayaran',
                });
                return;
            }

            if (!file) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian!',
                    text: 'Silakan upload bukti pembayaran terlebih dahulu.',
                });
                return;
            }

            const bankCard = bank.closest('.bank-option');
            const namaBank = bankCard.find('.bank-name').text().trim();
            const nomorRekening = bankCard.find('.bank-account-number').text().trim();
            const namaPemilik = bankCard.find('.bank-account-name').text().trim();

            let form = $('#formPembayaran')[0];
            let formData = new FormData(form);

            formData.append('no_pengajuan', '{{ $pengajuan->no_pengajuan }}');
            formData.append('nama_bank', namaBank);
            formData.append('nomor_rekening', nomorRekening);
            formData.append('nama_pemilik', namaPemilik);

            // Konfirmasi penyimpanan
            Swal.fire({
                title: 'Konfirmasi Pengajuan',
                text: 'Apakah Anda yakin ingin menyimpan dan mengajukan pembayaran ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Simpan dan Ajukan',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('pengguna.pembayaran') }}",
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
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
                }
            });
        }
    </script>
@endpush
