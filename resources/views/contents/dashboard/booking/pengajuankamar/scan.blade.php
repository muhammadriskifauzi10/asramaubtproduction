@extends('layouts.main')

@section('mystyles')
    <style>
        /* Area Scanner */
        .scanner-container {
            width: 100%;
            max-width: 450px;
            margin: 0 auto 12px auto;
            padding: 0;
            background: transparent;
            border: none;
            border-radius: 12px;
            overflow: hidden;
        }

        #reader {
            width: 100% !important;
            border: none !important;
        }

        #reader video {
            width: 100% !important;
            max-width: 100%;
            height: auto !important;
            border-radius: 10px;
            object-fit: cover;
        }

        #reader img {
            display: inline-block;
            max-width: 100%;
        }

        #reader__dashboard_section_csr button {
            margin: 5px;
        }

        #reader__status_span {
            font-weight: 600;
        }

        /* Responsive Tablet */
        @media (max-width: 768px) {
            .scanner-container {
                max-width: 100%;
                margin-bottom: 12px;
            }

            #reader {
                width: 100% !important;
            }

            #reader video {
                width: 100% !important;
                max-width: 100%;
                height: auto !important;
            }
        }

        /* Responsive Smartphone */
        @media (max-width: 576px) {
            .scanner-container {
                margin-bottom: 10px;
                border-radius: 8px;
            }

            #reader {
                width: 100% !important;
            }

            #reader video {
                width: 100% !important;
                height: auto !important;
                border-radius: 8px;
            }
        }
    </style>
@endsection

@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">{{ $judul }}</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="javascript:history.back()">Kembali</a></li>
            <li class="breadcrumb-item active">{{ $judul }}</li>
        </ol>

        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-8 col-md-10">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-dark text-white">
                        <i class="fa-solid fa-qrcode me-2"></i>
                        Scan QR Code Pengajuan Kamar
                    </div>

                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <h5 class="fw-bold">Arahkan Kamera ke QR Code</h5>
                            <p class="text-muted mb-0">
                                Posisikan QR Code di dalam area pemindaian.
                            </p>
                        </div>

                        <div class="scanner-container">
                            <div id="reader"></div>
                        </div>

                        {{-- Tombol Scan --}}
                        <div class="d-flex justify-content-center gap-2 mb-4">
                            <button type="button" class="btn btn-dark px-4" id="btnMulaiScan">
                                <i class="fa-solid fa-camera me-1"></i>
                                Mulai Scan
                            </button>

                            <button type="button" class="btn btn-danger px-4" id="btnStopScan" style="display: none;">
                                <i class="fa-solid fa-stop me-1"></i>
                                Stop Scan
                            </button>
                        </div>

                        <div class="alert alert-info text-center mb-0">
                            <i class="fa-solid fa-circle-info me-1"></i>
                            Pastikan izin akses kamera sudah diberikan pada browser.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Pengajuan Kamar --}}
    <div class="modal fade" id="modalPengajuan" tabindex="-1" aria-labelledby="modalPengajuanLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" autocomplete="off" onsubmit="requestPengajuanKamar(event)" id="formpengajuankamar">
                <div class="modal-header">
                    <h5 class="modal-title">Pengajuan Kamar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        {{-- Tanggal Masuk --}}
                        <div class="col-xl-6 mb-3">
                            <label for="tanggal_masuk" class="form-label fw-bold">
                                Tanggal Masuk <sup class="text-danger">*</sup>
                            </label>

                            <input type="text" name="tanggal_masuk" class="form-control tanggal_flat" id="tanggal_masuk">
                        </div>

                        {{-- Jumlah Bulan --}}
                        <div class="col-xl-6 mb-3">
                            <label for="jumlah_bulan" class="form-label fw-bold">
                                Jumlah Bulan <sup class="text-danger">*</sup>
                            </label>

                            <div class="input-group">
                                <input type="number" name="jumlah_bulan" id="jumlah_bulan" class="form-control fw-bold"
                                    value="1" min="1">

                                <span class="input-group-text bg-success text-light">
                                    Bulan
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-end">
                        <input type="hidden" name="qr_code" id="qr_code">
                        <button type="submit" class="btn btn-success" id="btn-submit">
                            <i class="fa fa-paper-plane me-1"></i> Cek-In
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('myscripts')
    {{-- Library QR Code Scanner --}}
    <script src="https://unpkg.com/html5-qrcode"></script>

    <script>
        let html5QrCode = null;
        let isScanning = false;
        let isProcessing = false;

        function mulaiScan() {
            if (isScanning || isProcessing) {
                return;
            }

            html5QrCode = new Html5Qrcode("reader");

            Html5Qrcode.getCameras().then(function(devices) {
                if (devices && devices.length) {
                    let cameraId = devices[devices.length - 1].id;

                    html5QrCode.start(
                        cameraId, {
                            fps: 10,
                            qrbox: {
                                width: 250,
                                height: 250
                            },
                            aspectRatio: 1
                        },
                        function(decodedText) {
                            // QR berhasil terbaca
                            if (isProcessing) {
                                return;
                            }

                            isProcessing = true;

                            stopScan().then(function() {
                                cekQR(decodedText);
                            }).catch(function(error) {
                                console.error('Gagal menghentikan scanner:', error);
                                isProcessing = false;
                            });
                        },
                        function(errorMessage) {
                            // QR belum terbaca, abaikan
                        }
                    ).then(function() {
                        isScanning = true;
                        $('#btnMulaiScan').hide();
                        $('#btnStopScan').show();
                    }).catch(function(error) {
                        console.error('Gagal memulai scanner:', error);

                        Swal.fire({
                            icon: 'error',
                            title: 'Kamera Tidak Dapat Dibuka',
                            text: 'Pastikan izin kamera sudah diberikan.'
                        });
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Kamera Tidak Ditemukan',
                        text: 'Perangkat tidak memiliki kamera.'
                    });
                }
            }).catch(function(error) {
                console.error('Gagal mengakses kamera:', error);

                Swal.fire({
                    icon: 'error',
                    title: 'Akses Kamera Ditolak',
                    text: 'Izinkan akses kamera pada browser Anda.'
                });
            });
        }

        function stopScan() {
            if (!html5QrCode || !isScanning) {
                $('#btnMulaiScan').show();
                $('#btnStopScan').hide();
                return Promise.resolve();
            }

            return html5QrCode.stop().then(function() {
                isScanning = false;

                $('#btnMulaiScan').show();
                $('#btnStopScan').hide();
            });
        }

        function cekQR(qrCode) {
            $.ajax({
                url: "{{ route('pengajuankamar.scan.cekqr') }}",
                type: "POST",
                data: {
                    qr_code: qrCode,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.status == 200) {
                        $('#qr_code').val(response.qr);

                        $('#modalPengajuan').modal('show');
                    } else {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Pengajuan Tidak Valid',
                            text: 'QR Code tidak ditemukan!'
                        });
                    }
                },
                error: function(xhr) {
                    console.error('Error:', xhr.responseText);

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Terjadi kesalahan saat memeriksa QR Code.'
                    });
                },
                complete: function() {
                    isProcessing = false;
                }
            });
        }

        function requestPengajuanKamar(event) {
            event.preventDefault();

            let tanggalMasuk = $('#tanggal_masuk').val();
            let jumlahBulan = parseInt($('#jumlah_bulan').val());

            if (tanggalMasuk == '') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian',
                    text: 'Tanggal masuk wajib diisi!'
                });

                $('#tanggal_masuk').focus();
                return;
            }

            if (isNaN(jumlahBulan) || jumlahBulan < 1) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian',
                    text: 'Jumlah bulan minimal 1!'
                });

                $('#jumlah_bulan').focus();
                return;
            }

            let form = $('#formpengajuankamar');

            $.ajax({
                url: "{{ route('pengajuankamar.scan.post') }}",
                type: "POST",
                data: form.serialize(),
                beforeSend: function() {
                    $("#btn-submit").html(`
                        <div class="spinner-border spinner-border-sm text-light" role="status"></div>
                    `).prop("disabled", true);
                },
                success: function(response) {
                    if (response.status == 200) {
                        Swal.fire({
                            title: "Success",
                            icon: response.icon,
                            text: response.message,
                            timer: 5000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: response.icon,
                            text: response.message
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: "error",
                        text: "Terjadi kesalahan!"
                    });
                },
                complete: function() {
                    $("#btn-submit").html(`
                        <i class="fa fa-paper-plane me-1"></i> Cek-In
                    `).prop("disabled", false);
                }
            });
        }

        $('#btnMulaiScan').on('click', function() {
            mulaiScan();
        });

        $('#btnStopScan').on('click', function() {
            stopScan();
        });

        $('#modalPengajuan').on('hidden.bs.modal', function() {
            $('#formpengajuankamar')[0].reset();
            $('#qr_code').val('');
        });
    </script>
@endpush
