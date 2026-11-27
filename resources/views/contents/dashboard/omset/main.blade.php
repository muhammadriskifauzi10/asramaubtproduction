@extends('layouts.main')

@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">{{ $judul }}</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">{{ $judul }}</li>
        </ol>

        <div class="card mb-4 border-0" style="background-color: rgb(255 227 248)">
            <div class="card-body">
                <div class="row justify-content-center">
                    {{-- dari tanggal --}}
                    <div class="col-xl-3 mb-3">
                        <label for="dari_tanggal" class="form-label fw-bold">Dari Tanggal</label>
                        <input type="date" name="dari_tanggal" class="form-control" id="dari_tanggal">
                    </div>
                    {{-- sampai tanggal --}}
                    <div class="col-xl-3 mb-3">
                        <label for="sampai_tanggal" class="form-label fw-bold">Sampai Tanggal</label>
                        <input type="date" name="sampai_tanggal" class="form-control" id="sampai_tanggal">
                    </div>
                    {{-- penyewa --}}
                    <div class="col-xl-3 mb-3">
                        <label for="penyewa" class="form-label fw-bold">Penyewa</label>
                        <select class="form-select form-select-2" name="penyewa" id="penyewa" style="width: 100%;">
                            <option value="">Filter Penyewa</option>
                            @foreach (\App\Models\Penyewa::all() as $row)
                                <option value="{{ $row->id }}">{{ $row->namalengkap }} | {{ $row->jenis_penyewa }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-2 d-flex align-content-center justify-content-end gap-2">
            <a href="javascript:void(0)" class="btn btn-info" onclick="onRefresh()">
                <i class="fa-solid fa-arrows-rotate me-1"></i>
                Refresh
            </a>
        </div>

        <div class="card mb-4 border-0" style="background-color: rgb(227 255 230)">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-xl-12">
                        <table class="mb-3">
                            <tr>
                                <th scope="col" class="text-left">TOTAL OMSET</th>
                                <th scope="col" class="text-right">:</th>
                                <th scope="col" class="text-left" id="total_omset"></th>
                            </tr>
                        </table>

                        <table class="table m-0" id="datatableomset" style="width: 100%">
                            <thead class="bg-dark text-light">
                                <tr>
                                    <th scope="col"></th>
                                    <th scope="col">NO INVOICE</th>
                                    <th scope="col">JENIS PENYEWA</th>
                                    <th scope="col">NAMA</th>
                                    <th scope="col">NIM</th>
                                    <th scope="col">BILL TO</th>
                                    <th scope="col">OMSET</th>
                                    <th scope="col">POTONGAN</th>
                                    <th scope="col">NET OMSET</th>
                                </tr>
                            </thead>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('myscripts')
    <script>
        var table;

        $(document).ready(function() {

            // FORMAT RUPIAH
            function formatRupiah(angka) {
                return 'Rp. ' + Number(angka || 0).toLocaleString('id-ID', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 2
                });
            }

            // ESCAPE HTML
            function escapeHtml(value) {
                return $('<div>').text(value ?? '').html();
            }

            // DATATABLE MASTER
            table = $("#datatableomset").DataTable({
                processing: true,
                paging: false,
                autoWidth: false,
                ajax: {
                    url: "{{ route('omset.datatableomset') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function(d) {
                        d.dari_tanggal = $("#dari_tanggal").val();
                        d.sampai_tanggal = $("#sampai_tanggal").val();
                        d.penyewa = $("#penyewa").val();
                    },

                    dataSrc: function(json) {

                        let total_omset = Number(json.total_omset) || 0;

                        $("#total_omset").text(formatRupiah(total_omset));

                        return json.data || [];
                    },

                    error: function(xhr) {
                        console.error('Error master:', xhr.responseText);

                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: 'Gagal mengambil data omset.'
                        });
                    }
                },
                columns: [{
                        data: "aksi",
                        orderable: false,
                        searchable: false,
                        className: "text-center"
                    },
                    {
                        data: "no_invoice"
                    },
                    {
                        data: "jenis_penyewa"
                    },
                    {
                        data: "nama"
                    },
                    {
                        data: "nim"
                    },
                    {
                        data: "nama_bill_to"
                    },
                    {
                        data: "omset",
                        className: "text-end",
                        render: function(data) {
                            return formatRupiah(data);
                        }
                    },
                    {
                        data: "potongan",
                        className: "text-end",
                        render: function(data) {
                            return formatRupiah(data);
                        }
                    },
                    {
                        data: "net_omset",
                        className: "text-end fw-bold",
                        render: function(data) {
                            return formatRupiah(data);
                        }
                    }
                ],
                scrollX: true,
                dom: 'Bfrtip',
                buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="bi bi-file-earmark-excel"></i> Export Excel',
                    className: 'btn btn-success btn-sm',
                    title: 'LAPORAN OMSET',
                    filename: 'Laporan_Omset',
                    exportOptions: {
                        columns: ':visible'
                    },

                    customizeData: function(data) {
                        let body = [];

                        table.rows({
                            search: 'applied'
                        }).data().each(function(row) {

                            if (row.details && row.details.length > 0) {
                                row.details.forEach(function(detail) {
                                    body.push([
                                        row.no_invoice,
                                        row.jenis_penyewa,
                                        row.nama,
                                        row.nim,
                                        row.nama_bill_to,
                                        detail.jenis_sewa,
                                        Number(detail
                                            .jumlah_pembayaran) || 0,
                                        Number(detail.potongan) || 0,
                                        Number(detail.net_omset) || 0
                                    ]);
                                });
                            }
                        });

                        data.header = [
                            'NO INVOICE',
                            'JENIS PENYEWA',
                            'NAMA',
                            'NIM',
                            'BILL TO',
                            'JENIS TAGIHAN',
                            'OMSET',
                            'POTONGAN',
                            'NET OMSET'
                        ];

                        data.body = body;
                    }
                }]
            });

            // FILTER
            $("#dari_tanggal, #sampai_tanggal, #penyewa").change(function() {
                table.ajax.reload();
            });


            // DETAIL HANYA MUNCUL KETIKA TOMBOL DIKLIK
            window.onDetail = function(noInvoice) {

                table.rows().every(function() {

                    let row = this;
                    let data = row.data();

                    if (String(data.no_invoice) !== String(noInvoice)) {
                        return;
                    }

                    // Jika sudah terbuka, tutup detail
                    if (row.child.isShown()) {
                        row.child.hide();
                        return;
                    }

                    let html = `
                        <div class="p-3" style="background-color: #f5f5f5;">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm table-striped mb-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th width="40">NO</th>
                                            <th>JENIS TAGIHAN</th>
                                            <th>JUMLAH PEMBAYARAN</th>
                                            <th>POTONGAN</th>
                                            <th>NET OMSET</th>
                                        </tr>
                                    </thead>
                                    <tbody>`;

                    if (data.details && data.details.length > 0) {

                        data.details.forEach(function(item, index) {

                            html += `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>${escapeHtml(item.jenis_sewa)}</td>
                                    <td class="text-end">
                                        ${formatRupiah(item.jumlah_pembayaran)}
                                    </td>
                                    <td class="text-end">
                                        ${formatRupiah(item.potongan)}
                                    </td>
                                    <td class="text-end fw-bold">
                                        ${formatRupiah(item.net_omset)}
                                    </td>
                                </tr>`;

                        });

                    } else {

                        html += `
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    Tidak ada detail pembayaran.
                                </td>
                            </tr>
                        `;

                    }

                    html += `
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    `;

                    row.child(html).show();

                });

            };


        });

        // REFRESH
        function onRefresh() {
            table.ajax.reload();
        }
    </script>
@endpush
