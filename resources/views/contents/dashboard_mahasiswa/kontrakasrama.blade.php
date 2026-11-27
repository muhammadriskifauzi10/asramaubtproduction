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
                                <button class="nav-link text-secondary" id="tab-verifikasipembayaran" data-bs-toggle="tab"
                                    data-bs-target="#content-verifikasipembayaran" type="button" role="tab"
                                    aria-controls="content-verifikasipembayaran" aria-selected="false" disabled>
                                    3. Menunggu Verifikasi Pembayaran
                                </button>
                            </li>

                            {{-- Tab 4 --}}
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="tab-kontrak" data-bs-toggle="tab"
                                    data-bs-target="#content-kontrak" type="button" role="tab"
                                    aria-controls="content-kontrak" aria-selected="false">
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

                        <form id="formKontrakAsrama" enctype="multipart/form-data">
                            <div class="tab-content">
                                {{-- Isi Tab 5 --}}
                                <div class="tab-pane fade show active" id="content-pembayaran" role="tabpanel"
                                    aria-labelledby="tab-pembayaran" tabindex="0">

                                    <span class="tab-step">TAHAP 4</span>

                                    <h5 class="fw-bold mb-5">
                                        Kontrak Asrama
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
                                        <div class="card-header fw-bold">Kontrak Penghunian Asrama UBT</div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-xl-12">
                                                    <p>Pada hari ini, disepakati perjanjian sewa-menyewa dan
                                                        hak penghunian
                                                        fasilitas Asrama Universitas Bunda Thamrin antara:</p>

                                                    <ol>
                                                        <li>Pihak Pertama (Pengelola): UPT Asrama Universitas Bunda Thamrin
                                                            / Yayasan Gleni.</li>
                                                        <li>Pihak Kedua (Penghuni):
                                                            {{ $penyewa['namalengkap'] }} | NIM/NO
                                                            PENDAFTARAN SIMABA: |
                                                            {{ $penyewa['nim'] }}
                                                            Prodi: {{ $penyewa['prodi'] }}.</li>
                                                    </ol>

                                                    <p>
                                                        <b>Pasal 1:</b> Objek Kamar & Durasi Hunian
                                                    </p>

                                                    <p>
                                                        Pihak Pertama memberikan hak hunian kepada Pihak Kedua atas kamar
                                                        asrama:
                                                        <strong>{{ $pengajuan->tipe_asrama }}</strong> (Lantai 2) dengan
                                                        durasi
                                                        komitmen kontrak hunian minimal <strong>6 Bulan (1
                                                            Semester)</strong>.
                                                    </p>

                                                    <p>
                                                        <b>Pasal 2:</b> Biaya Sewa, Deposit, & Skema Pelunasan
                                                    </p>

                                                    <ol>
                                                        <li>
                                                            Total nilai kewajiban sewa kamar selama masa kontrak 6 bulan
                                                            adalah
                                                            sebesar <strong>Rp 3.000.000</strong> (Tarif @ Rp
                                                            500.000/bulan).
                                                        </li>
                                                        <li>
                                                            Skema pembayaran sewa:
                                                            <strong>Bayar Lunas di Muka (Rp 3.000.000 lunas penuh untuk 6
                                                                bulan)</strong>.
                                                        </li>
                                                        <li>
                                                            Ketentuan uang jaminan (deposit):
                                                            <strong>Rp 500.000 (Lunas di Muka)</strong>.
                                                        </li>
                                                        <li>
                                                            Biaya administrasi pendaftaran awal terdaftar sebesar
                                                            <strong>Rp 100.000</strong>.
                                                        </li>
                                                        <li>
                                                            Seluruh kewajiban pembayaran tahap registrasi awal dinyatakan
                                                            telah
                                                            lunas diverifikasi.
                                                        </li>
                                                    </ol>

                                                    <p>
                                                        <b>Pasal 3:</b> Berita Acara Serah Terima Kamar (BASTK F-03)
                                                    </p>

                                                    <p>Pihak Kedua wajib melakukan inspeksi fisik kamar dan menandatangani
                                                        Berita Acara Serah Terima Kamar (BASTK F-03) bersama staf asrama
                                                        saat kedatangan di loket. Kerusakan yang timbul selama masa sewa
                                                        akan dipotong dari uang deposit.</p>

                                                    <p>
                                                        <b>Pasal 4:</b> Ketentuan Keterlambatan Sewa, Pengakhiran & Sanksi
                                                    </p>

                                                    <ol>
                                                        <li>
                                                            <strong>Masa Toleransi Sewa:</strong>
                                                            Diberikan masa toleransi 5 (lima) hari kalender terhitung
                                                            setelah tanggal
                                                            jatuh tempo pembayaran sewa untuk melunasi tunggakan sewa secara
                                                            mandiri
                                                            tanpa sanksi denda keterlambatan (Denda Rp 0).
                                                        </li>
                                                        <li>
                                                            <strong>Pemanfaatan Deposit untuk Tunggakan:</strong>
                                                            Apabila lewat masa toleransi 5 hari sewa belum dilunasi, maka
                                                            saldo
                                                            deposit jaminan otomatis digunakan/dipotong untuk melunasi
                                                            tunggakan
                                                            sewa berjalan.
                                                        </li>
                                                        <li>
                                                            <strong>Masa Toleransi Pemenuhan (Top-Up) Deposit:</strong>
                                                            Penghuni diberikan tambahan toleransi selama 5 (lima) hari
                                                            kalender
                                                            berikutnya untuk menyetorkan kembali pemenuhan saldo deposit ke
                                                            nominal semula.
                                                        </li>
                                                        <li>
                                                            <strong>Wanprestasi & Denda Keterlambatan:</strong>
                                                            Apabila lewat batas toleransi kedua tersebut penghuni tetap
                                                            tidak
                                                            melakukan pemenuhan setoran deposit, maka penghuni dikenakan
                                                            denda
                                                            keterlambatan sebesar <strong>Rp 500.000,- (lima ratus ribu
                                                                rupiah)</strong>
                                                            serta <strong>kontrak tinggal berakhir</strong> (wajib melakukan
                                                            pengosongan kamar).
                                                        </li>
                                                        <li>
                                                            Penghuni yang mengundurkan diri sebelum masa kontrak berakhir
                                                            tanpa
                                                            persetujuan resmi tidak berhak atas pengembalian sisa uang sewa
                                                            dan
                                                            uang deposit dinyatakan hangus.
                                                        </li>
                                                    </ol>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card border-2 border-dark mb-3"
                                        style="background-color: rgb(227 255 230)">
                                        <div class="card-header fw-bold">Fakta Integritas Tata Tertib & Disiplin Asrama
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-xl-12">
                                                    <p>Dalam rangka mewujudkan lingkungan hunian kampus yang beradab, aman,
                                                        dan kondusif bagi kegiatan akademik, saya yang bertanda tangan di
                                                        bawah ini:</p>

                                                    <p>Nama: {{ $penyewa['namalengkap'] }} | NIM:
                                                        | {{ $pengajuan->tipe_asrama }}</p>

                                                    <p>Menyatakan Dan Berjanji Dengan Sungguh-Sungguh Untuk:</p>
                                                    <ol>
                                                        <li>Mematuhi seluruh Peraturan dan Petunjuk Pelaksanaan Tata Tertib
                                                            Asrama UBT yang berlaku.</li>
                                                        <li>Menjunjung tinggi kejujuran, etika kesusilaan, dan ketertiban
                                                            umum dalam kehidupan asrama.</li>
                                                        <li><strong>TIDAK MEMBAWA, MENYIMPAN, MENGGUNAKAN, ATAU MENGEDARKAN
                                                                NARKOBA</strong>, psikotropika, dan zat adiktif terlarang
                                                            lainnya.</li>
                                                        <li><strong>TIDAK MEMBAWA SENJATA TAJAM/API</strong> atau bahan
                                                            berbahaya yang mengancam keselamatan penghuni.</li>
                                                        <li><strong>TIDAK MENGONSUMSI MINUMAN BERALKOHOL / KERAS</strong> di
                                                            dalam maupun di sekitar lingkungan asrama.</li>
                                                        <li><strong>TIDAK MELAKUKAN KEKERASAN FISIK, PELECEHAN SEKSUAL,
                                                                BULLYING</strong>, atau intimidasi dalam bentuk apa pun.
                                                        </li>
                                                        <li>Tidak melakukan perjudian dalam bentuk apa pun di lingkungan
                                                            asrama.</li>
                                                        <li><strong>TIDAK MEROKOK ATAU MENGGUNAKAN ROKOK ELEKTRONIK
                                                                (VAPE)</strong> di seluruh area asrama (Kawasan Tanpa
                                                            Rokok).</li>
                                                        <li>Mematuhi ketentuan <strong>Jam Malam (Pukul 22.00 WITA)</strong>
                                                            dan larangan menerima tamu lawan jenis di dalam kamar hunian.
                                                        </li>
                                                        <li>Dilarang keras mengizinkan orang yang bukan penghuni resmi
                                                            asrama untuk menginap di dalam kamar.</li>
                                                        <li>Menjaga kebersihan fasilitas bersama dan memelihara keutuhan
                                                            inventaris kamar yang dipinjamkan.</li>
                                                        <li>Tidak mengubah konstruksi fisik, instalasi kelistrikan secara
                                                            ilegal, atau memelihara hewan.</li>
                                                    </ol>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- checked pernyataan --}}
                                    <div class="card border-2 border-dark mb-3"
                                        style="background-color: rgb(227 255 230)">
                                        <div class="card-header fw-bold">
                                            Persetujuan Naskah Kontrak (F-19) & Pakta Integritas (F-02)
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-xl-12">
                                                    <div class="form-check">
                                                        <input type="checkbox" name="persetujuan_kontrak"
                                                            class="form-check-input" id="persetujuan_kontrak"
                                                            value="1" required>

                                                        <label for="persetujuan_kontrak" class="form-check-label">
                                                            Saya menyatakan telah membaca, memahami, dan menyetujui seluruh
                                                            klausul dalam F-19 Kontrak Penghunian Asrama dan F-02 Pakta
                                                            Integritas Tata Tertib Asrama di atas. Saya bersedia mematuhi
                                                            tata tertib dan menandatangani Lembar Ratifikasi Kolektif (F-22)
                                                            saat tiba di loket asrama sesuai ketentuan JUKLAK-02 &
                                                            JUKLAK-03.
                                                            <sup class="text-danger">*</sup>
                                                        </label>
                                                    </div>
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
        $(document).ready(function() {});



        async function onSave() {

            // 1. Validasi persetujuan kontrak
            if (!$('#persetujuan_kontrak').is(':checked')) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian!',
                    text: 'Silakan setujui kontrak terlebih dahulu.'
                });
                return;
            }

            // 2. Input nomor WhatsApp
            const inputNomor = await Swal.fire({
                title: 'Konfirmasi Nomor WhatsApp',
                text: 'Pastikan nomor WhatsApp Anda aktif',
                input: 'number',
                inputValue: '{{ $penyewa['nohp'] ?? '' }}',
                inputPlaceholder: 'Masukkan nomor WhatsApp',
                showCancelButton: true,
                reverseButtons: true,
                confirmButtonText: '<i class="fa fa-paper-plane"></i> Kirim Kode OTP',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                allowOutsideClick: false,
                inputValidator: (value) => {
                    if (!value) {
                        return 'Nomor WhatsApp wajib diisi!';
                    }
                }
            });

            if (!inputNomor.isConfirmed) return;

            const nomor_wa = inputNomor.value;

            // Fungsi AJAX kirim OTP
            function kirimOtp() {
                return $.ajax({
                    url: "{{ route('pengguna.kirimotp') }}",
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        no_pengajuan: '{{ $pengajuan->no_pengajuan }}',
                        nomor_wa: nomor_wa
                    }
                });
            }

            // 3. Kirim OTP pertama
            try {
                const response = await kirimOtp();

                if (response.status != 200) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: response.message
                    });
                    return;
                }

            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Gagal membuat OTP. Silakan coba lagi.'
                });
                return;
            }

            // 4. Popup verifikasi OTP
            let intervalOtp;

            const popupOtp = await Swal.fire({
                title: 'Verifikasi OTP',
                input: 'text',
                inputPlaceholder: 'Masukkan 6 digit kode OTP',
                inputAttributes: {
                    maxlength: 6,
                    inputmode: 'numeric',
                    autocomplete: 'one-time-code'
                },
                html: `
                    <p>Kode OTP berlaku selama 5 menit.</p>
                    <p>Sisa waktu: <b id="waktuOtp">05:00</b></p>

                    <button type="button" id="ulangiOtp"
                        class="swal2-styled"
                        style="background-color:#3085d6; margin:8px 0 0; color: white;">
                        <i class="fa fa-refresh"></i> Ulangi Pengiriman OTP
                    </button>
                `,
                showCancelButton: true,
                reverseButtons: true,
                confirmButtonText: 'Verifikasi',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                allowOutsideClick: false,
                didOpen: () => {

                    let sisaWaktu = 300;

                    const waktuElement = document.getElementById('waktuOtp');
                    const tombolUlangi = document.getElementById('ulangiOtp');

                    function mulaiTimer() {
                        clearInterval(intervalOtp);

                        sisaWaktu = 300;

                        function updateTimer() {
                            const menit = Math.floor(sisaWaktu / 60);
                            const detik = sisaWaktu % 60;

                            waktuElement.textContent =
                                String(menit).padStart(2, '0') + ':' +
                                String(detik).padStart(2, '0');

                            if (sisaWaktu <= 0) {
                                clearInterval(intervalOtp);
                                waktuElement.textContent = '00:00';
                                return;
                            }

                            sisaWaktu--;
                        }

                        updateTimer();
                        intervalOtp = setInterval(updateTimer, 1000);
                    }

                    mulaiTimer();

                    // Tombol ulangi pengiriman OTP
                    tombolUlangi.addEventListener('click', function() {

                        tombolUlangi.disabled = true;
                        tombolUlangi.textContent = 'Mengirim...';

                        kirimOtp()
                            .done(function(response) {

                                if (response.status == 200) {

                                    // Reset timer
                                    mulaiTimer();

                                    // Kosongkan input OTP
                                    Swal.getPopup().querySelector('input').value = '';

                                    Swal.showValidationMessage(
                                        'OTP baru berhasil dibuat. Silakan masukkan kode terbaru.'
                                    );

                                } else {
                                    Swal.showValidationMessage(response.message);
                                }

                            })
                            .fail(function() {
                                Swal.showValidationMessage(
                                    'Gagal mengirim ulang OTP. Silakan coba lagi.'
                                );
                            })
                            .always(function() {
                                tombolUlangi.disabled = false;
                                tombolUlangi.textContent = 'Ulangi Pengiriman OTP';
                            });
                    });
                },

                willClose: () => {
                    clearInterval(intervalOtp);
                },

                // 5. Verifikasi OTP
                preConfirm: (kode_otp) => {

                    if (!kode_otp || kode_otp.length !== 6) {
                        Swal.showValidationMessage(
                            'Masukkan kode OTP 6 digit!'
                        );
                        return false;
                    }

                    return $.ajax({
                        url: "{{ route('pengguna.verifikasiotp') }}",
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            no_pengajuan: '{{ $pengajuan->no_pengajuan }}',
                            nomor_wa: nomor_wa,
                            kode_otp: kode_otp
                        }
                    }).then(function(response) {

                        if (response.status != 200) {
                            Swal.showValidationMessage(response.message);
                            return false;
                        }

                        return response;

                    }).catch(function(xhr) {

                        const response = xhr.responseJSON;

                        Swal.showValidationMessage(
                            response?.message || 'Verifikasi OTP gagal. Silakan coba lagi.'
                        );

                        return false;
                    });
                }
            });

            if (!popupOtp.isConfirmed) return;

            // 6. Konfirmasi pengajuan
            const konfirmasi = await Swal.fire({
                icon: 'question',
                title: 'Konfirmasi Pengajuan',
                text: 'Apakah Anda yakin ingin mengajukan kontrak asrama ini?',
                showCancelButton: true,
                reverseButtons: true,
                confirmButtonText: '<i class="fa fa-check"></i> Ya, Ajukan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                allowOutsideClick: false,
            });

            if (!konfirmasi.isConfirmed) return;

            // 7. Simpan pengajuan
            $.ajax({
                url: "{{ route('pengguna.kontrakasrama') }}",
                type: 'POST',
                data: $('#formKontrakAsrama').serialize() +
                    '&no_pengajuan={{ $pengajuan->no_pengajuan }}' +
                    '&nomor_wa=' + encodeURIComponent(nomor_wa),

                success: function(response) {

                    if (response.status == 200) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload();
                        });

                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message
                        });
                    }
                },

                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan saat menyimpan pengajuan.'
                    });
                }
            });
        }
    </script>
@endpush
