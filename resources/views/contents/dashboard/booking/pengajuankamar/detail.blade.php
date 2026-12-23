@extends('layouts.main')

@section('mystyles')
    <style>
    </style>
@endsection

@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">{{ $judul }}</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="javascript:history.back()">Kembali</a></li>
            <li class="breadcrumb-item active">{{ $judul }}</li>
        </ol>

        @if ($pengajuan->status_pengajuan == 'Menunggu Verifikasi Pembayaran')
            <div class="my-2 d-flex align-content-center justify-content-end gap-2">
                <a href="javascript:void(0)" class="btn btn-success fw-bold d-flex align-items-center justify-content-center"
                    data-bs-toggle="tooltip" title="Validasi" style="width: 100px;" onclick="openModalApprove()">
                    <i class="fa fa-check me-1"></i> Validasi
                </a>
            </div>
        @endif

        <div class="card mb-4 border-0" style="background-color: rgb(255 227 248)">
            <div class="card-body">
                <div class="row justify-content-center">
                    <div class="col-xl-4 mb-3">
                        {{-- data pribadi --}}
                        <table>
                            <tbody>
                                <tr>
                                    <td>NAMA</td>
                                    <td width="20" class="text-right">:</td>
                                    <td>{{ $pengajuan->nama }}</td>
                                </tr>
                                <tr>
                                    <td>NO PENGAJUAN</td>
                                    <td width="20" class="text-right">:</td>
                                    <td>{{ $pengajuan->no_pengajuan }}</td>
                                </tr>
                                <tr>
                                    <td>ASAL PENDAFTARAN</td>
                                    <td width="20" class="text-right">:</td>
                                    <td>{{ $pengajuan->pendaftaran_dari }}</td>
                                </tr>
                                <tr>
                                    <td>NIM/NO PENDAFTARAN SIMABA</td>
                                    <td width="20" class="text-right">:</td>
                                    <td>{{ $pengajuan->nim ?? $pengajuan->nomor_pendaftaran }}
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
                                    <td>{!! nl2br(e($pengajuan->alamat)) !!}</td>
                                </tr>
                                <tr>
                                    <td>JENIS KELAMIN</td>
                                    <td width="20" class="text-right">:</td>
                                    <td>{{ $pengajuan->jenis_kelamin == 'L' ? 'Laki-laki' : ($pengajuan->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>AGAMA</td>
                                    <td width="20" class="text-right">:</td>
                                    <td>{{ $pengajuan->agama }}</td>
                                </tr>
                                <tr>
                                    <td>PRODI</td>
                                    <td width="20" class="text-right">:</td>
                                    <td>{{ $pengajuan->prodi }}</td>
                                </tr>
                                <tr>
                                    <td>NO HP</td>
                                    <td width="20" class="text-right">:</td>
                                    <td>{{ $pengajuan->no_hp }}</td>
                                </tr>
                                <tr>
                                    <td>FOTO KTP</td>
                                    <td width="20" class="text-right">:</td>
                                    <td>
                                        @if ($pengajuan->foto_ktp)
                                            <a href="{{ asset('/img/pengajuanasrama/' . $pengajuan->no_pengajuan . '/ktp/' . $pengajuan->foto_ktp) }}"
                                                target="_blank">
                                                Lihat File
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>FOTO SELFIE</td>
                                    <td width="20" class="text-right">:</td>
                                    <td>
                                        @if ($pengajuan->foto_selfi)
                                            <a href="{{ asset('/img/pengajuanasrama/' . $pengajuan->no_pengajuan . '/selfi/' . $pengajuan->foto_selfi) }}"
                                                target="_blank">
                                                Lihat File
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>STATUS PENGAJUAN</td>
                                    <td width="20" class="text-right">:</td>
                                    <td>
                                        @if ($pengajuan->status_pengajuan == 'Pengajuan Kamar Ditolak')
                                            <span class="badge bg-danger">{{ $pengajuan->status_pengajuan }}</span>
                                        @elseif (
                                            $pengajuan->status_pengajuan == 'Pengajuan Kamar Disetujui' ||
                                                $pengajuan->status_pengajuan == 'Kontrak Asrama Disetujui' ||
                                                $pengajuan->status_pengajuan == 'Sudah Cekin')
                                            <span class="badge bg-success">{{ $pengajuan->status_pengajuan }}</span>
                                        @else
                                            <span
                                                class="badge bg-warning text-dark">{{ $pengajuan->status_pengajuan }}</span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-xl-8 mb-3">
                        {{-- tarif --}}
                        <div class="table-responsive mb-3">
                            <h5 class="mb-3">Rincian Tarif Asrama</h5>
                            <table class="table m-0" style="width: 100%">
                                <thead class="bg-dark text-light">
                                    <tr>
                                        <th scope="col">NAMA TARIF</th>
                                        <th scope="col">NOMINAL</th>
                                        <th scope="col">QTY</th>
                                        <th scope="col">TOTAL NOMINAL</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $no = 1;
                                    @endphp
                                    @forelse ($pengajuantarifasrama as $row)
                                        <tr>
                                            <td>{{ $row->nama_tarif }}</td>
                                            <td>RP. {{ number_format($row->nominal, 0, '.', '.') }}</td>
                                            </td>
                                            <td>{{ $row->qty }}</td>
                                            </td>
                                            <td>RP. {{ number_format($row->total_nominal, 0, '.', '.') }}</td>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4">Tidak ada tarif</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-6 mb-3">
                        {{-- data orang tua 1 --}}
                        <div class="card border-2 border-dark" style="background-color: rgb(227 255 230)">
                            <div class="card-header fw-bold">Data Orang Tua/Wali 1</div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xl-12">
                                        <table>
                                            <tbody>
                                                <tr>
                                                    <td>NAMA</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td>{{ $pengajuan->nama_orangtua1 }}</td>
                                                </tr>
                                                <tr>
                                                    <td>HUBUNGAN</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td>{{ $pengajuan->hubungan_orangtua1 }}</td>
                                                </tr>
                                                <tr>
                                                    <td>NO HP</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td>{{ $pengajuan->no_hp_orangtua1 }}</td>
                                                </tr>
                                                <tr>
                                                    <td>ALAMAT</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td>{!! nl2br(e($pengajuan->alamat_orangtua1)) !!}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-6 mb-3">
                        {{-- data orangtua 2 --}}
                        <div class="card border-2 border-dark" style="background-color: rgb(227 255 230)">
                            <div class="card-header fw-bold">Data Orang Tua/Wali 2</div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xl-12">
                                        <table>
                                            <tbody>
                                                <tr>
                                                    <td>NAMA</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td>{{ $pengajuan->nama_orangtua2 }}</td>
                                                </tr>
                                                <tr>
                                                    <td>HUBUNGAN</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td>{{ $pengajuan->hubungan_orangtua2 }}</td>
                                                </tr>
                                                <tr>
                                                    <td>NO HP</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td>{{ $pengajuan->no_hp_orangtua2 }}</td>
                                                </tr>
                                                <tr>
                                                    <td>ALAMAT</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td>{!! nl2br(e($pengajuan->alamat_orangtua2)) !!}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-6 mb-3">
                        {{-- rincian pembayaran --}}
                        <div class="card border-2 border-dark" style="background-color: rgb(227 255 230)">
                            <div class="card-header fw-bold">Rincian Pembayaran</div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xl-12">
                                        <table>
                                            <tbody>
                                                <tr>
                                                    <td>JANGKA PEMBAYARAN</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td>{{ $pengajuan->jangka_pembayaran }} bulan</td>
                                                </tr>
                                                <tr>
                                                    <td>PEMBAYARAN BULAN</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td>{{ $pengajuan->pembayaran_bulan }} bulan</td>
                                                </tr>
                                                <tr>
                                                    <td>BIAYA SEWA PER BULAN</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td>Rp
                                                        {{ number_format($pengajuan->biaya_sewa_per_bulan, 0, ',', '.') }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>TOTAL SEWA</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td>Rp {{ number_format($pengajuan->total_sewa, 0, ',', '.') }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>TOTAL TARIF</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td>Rp {{ number_format($pengajuan->total_tarif, 0, ',', '.') }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>KODE UNIK</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td>Rp {{ number_format($pengajuan->kode_unik, 0, ',', '.') }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>TOTAL PEMBAYARAN</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td><strong>Rp
                                                            {{ number_format($pengajuan->total_pembayaran, 0, ',', '.') }}</strong>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>BANK TUJUAN</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td>{{ $pengajuan->nama_bank }}</td>
                                                </tr>
                                                <tr>
                                                    <td>NOMOR REKENING TUJUAN</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td>{{ $pengajuan->nomor_rekening }}</td>
                                                </tr>
                                                <tr>
                                                    <td>NAMA PEMILIK REKENING TUJUAN</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td>{{ $pengajuan->nama_pemilik }}</td>
                                                </tr>
                                                <tr>
                                                    <td>TANGGAL PEMBAYARAN</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td>
                                                        {{ $pengajuan->tanggal_pembayaran ? date('d-m-Y H:i', strtotime($pengajuan->tanggal_pembayaran)) : '-' }}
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
                    <div class="col-xl-6 mb-3">
                        {{-- data asrama --}}
                        <div class="card border-2 border-dark" style="background-color: rgb(227 255 230)">
                            <div class="card-header fw-bold">Data Asrama</div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xl-12">
                                        <table>
                                            <tbody>
                                                <tr>
                                                    <td>TIPE ASRAMA</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td>{{ $pengajuan->tipe_asrama }}</td>
                                                </tr>
                                                <tr>
                                                    <td>KEBUTUHAN KHUSUS</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td>{!! nl2br(e($pengajuan->kebutuhan_khusus ?: '-')) !!}</td>
                                                </tr>
                                                <tr>
                                                    <td>METODE PERSETUJUAN</td>
                                                    <td width="20" class="text-right">:</td>
                                                    <td>
                                                        @if ($pengajuan->metode_persetujuan == 'dokumen_fisik_f20')
                                                            Dokumen Fisik F-20 (Dicetak,
                                                            ditandatangani basah, dan diserahkan saat check-in)
                                                        @elseif ($pengajuan->metode_persetujuan == 'persetujuan_elektronik')
                                                            Persetujuan Elektronik via
                                                            Portal (Kode OTP dikirim langsung ke WhatsApp Wali)
                                                        @elseif ($pengajuan->metode_persetujuan == 'verifikasi_jarak_jauh')
                                                            Verifikasi Jarak Jauh (Video
                                                            Call langsung dengan Petugas Asrama)
                                                        @elseif ($pengajuan->metode_persetujuan == 'penggunaan_kembali_kip')
                                                            Penggunaan Kembali Dokumen
                                                            KIP (Khusus Penerima Beasiswa KIP-Kuliah)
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
@endsection

@push('myscripts')
    <script>
        $(document).ready(function() {});

        function openModalApprove() {
            $("#universalModalContent").html(`
                <form class="modal-content" autocomplete="off">
                    <div class="modal-header">
                        <h5 class="modal-title">Validasi Pengajuan Kamar</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="kamar" class="fw-bold">Kamar</label>
                            <select class="form-select form-select-kamar" id="kamar" style="width: 100%">
                                <option value="">Pilih Kamar</option>
                               @foreach (\App\Models\Kamar::whereColumn('jumlah_penyewa', '<', 'kapasitas')->orderby('tipe_asrama_id', 'ASC')->orderby('lantai', 'ASC')->orderby('nomor_kamar', 'ASC')->get() as $row)
                                    <option value="{{ $row->id }}">
                                        Lokasi: {{ $row->type->nama ?? '' }} | Lantai: {{ $row->lantai }}
                                        | Kamar {{ $row->nomor_kamar }} (Tersedia
                                        {{ $row->kapasitas - $row->jumlah_penyewa }} Bed)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-danger w-100" onclick="onReject('{{ $pengajuan->no_pengajuan }}')">
                                <i class="fas fa-times"></i> Tolak
                            </button>

                            <button type="button" class="btn btn-success w-100" onclick="onApprove('{{ $pengajuan->no_pengajuan }}')">
                                <i class="fas fa-check"></i> Terima
                            </button>
                        </div>
                    </div>
                </form>
            `);

            $(".form-select-kamar").select2({
                dropdownParent: $("#universalModal"),
                theme: "bootstrap-5",
            });

            $("#universalModal").modal("show");
        }

        function onReject(no_pengajuan) {
            Swal.fire({
                title: "Tolak Pengajuan Kamar?",
                text: "Pengajuan kamar akan ditolak dari daftar!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, tolak!',
                cancelButtonText: 'Batal!',
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger'
                },
            }).then((result) => {

                if (!result.isConfirmed) return;

                var formData = new FormData();
                formData.append("_token", '{{ csrf_token() }}');
                formData.append("no_pengajuan", no_pengajuan);

                $.ajax({
                    url: "{{ route('booking.onreject') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Processing...',
                            text: 'Mohon tunggu...',
                            allowOutsideClick: false,
                            didOpen: () => Swal.showLoading()
                        });
                    },
                    success: function(response) {
                        Swal.close();

                        if (response.status == 200) {
                            Swal.fire({
                                title: "Success",
                                icon: response.icon,
                                text: response.message,
                                timer: 5000,
                                showConfirmButton: false
                            }).then((result) => {
                                if (result.isDismissed) {
                                    window.location.reload();
                                }
                            });

                        } else {
                            Swal.fire({
                                icon: response.icon,
                                text: response.message
                            });

                        }
                    },
                    error: function(xhr) {
                        Swal.close();

                        let message = 'Terjadi kesalahan';
                        let icon = 'error';

                        if (xhr.responseJSON) {
                            if (xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }

                            if (xhr.responseJSON.icon) {
                                icon = xhr.responseJSON.icon;
                            }
                        }

                        Swal.fire({
                            icon: icon,
                            text: message
                        });
                    }
                });
            });
        }

        function onApprove(no_pengajuan) {
            let kamar = $("#kamar").val()
            if (!kamar) {
                Swal.fire({
                    icon: "warning",
                    text: "Harap tentukan kamar terlebih dahulu!"
                });
                return;
            }

            Swal.fire({
                title: "Setujui Pengajuan Kamar?",
                text: "Pengajuan kamar akan disetujui dan akan masuk ke daftar Tagihan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, setuju!',
                cancelButtonText: 'Batal!',
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger'
                },
            }).then((result) => {

                if (!result.isConfirmed) return;

                var formData = new FormData();
                formData.append("_token", '{{ csrf_token() }}');
                formData.append("no_pengajuan", no_pengajuan);
                formData.append("kamar", kamar);

                $.ajax({
                    url: "{{ route('booking.onapprove') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Processing...',
                            text: 'Mohon tunggu...',
                            allowOutsideClick: false,
                            didOpen: () => Swal.showLoading()
                        });
                    },
                    success: function(response) {
                        Swal.close();

                        if (response.status == 200) {
                            Swal.fire({
                                title: "Success",
                                icon: response.icon,
                                text: response.message,
                                timer: 5000,
                                showConfirmButton: false
                            }).then((result) => {
                                if (result.isDismissed) {
                                    window.location.reload();
                                }
                            });

                        } else {
                            Swal.fire({
                                icon: response.icon,
                                text: response.message
                            });

                        }
                    },
                    error: function(xhr) {
                        Swal.close();

                        let message = 'Terjadi kesalahan';
                        let icon = 'error';

                        if (xhr.responseJSON) {
                            if (xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }

                            if (xhr.responseJSON.icon) {
                                icon = xhr.responseJSON.icon;
                            }
                        }

                        Swal.fire({
                            icon: icon,
                            text: message
                        });
                    }
                });
            });
        }
    </script>
@endpush
