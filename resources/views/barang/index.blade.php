@extends('layouts.admin')

@section('content_header')
    <h1>Daftar Inventaris Barang</h1>
@endsection

@section('content')

<div class="card">

    <div class="card-header">

        <a href="{{ route('barang.create') }}"
           class="btn btn-primary btn-sm">

            Tambah Barang

        </a>

        <a href="#" target="_blank" class="btn btn-success btn-sm">Cetak PDF</a>

    </div>

</div>

<div class="card">

    <div class="card-body">

        <table  id="datatables"
                class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                @foreach($data_barang as $b)

                <tr>

                    <td>{{ $b->nama_barang }}</td>

                    <td>{{ $b->kategori->nama_kategori }}</td>

                    <td>
                        Rp {{ number_format($b->harga, 0, ',', '.') }}
                    </td>

                    <td>

                        @if($b->stok > 0)

                            <span class="badge bg-success">
                                Tersedia
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Habis
                            </span>

                        @endif

                    </td>

                    <td>

                        <!-- Tombol Edit -->
                        <a href="{{ route('barang.edit', $b->id) }}"
                           class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <!-- Tombol Hapus -->
                        <button type="button"
                                class="btn btn-danger btn-sm"
                                data-toggle="modal"
                                data-target="#hapusModal{{ $b->id }}">

                            Hapus

                        </button>

                    </td>

                </tr>

                <!-- Modal Hapus -->
                <div class="modal fade"
                     id="hapusModal{{ $b->id }}"
                     tabindex="-1"
                     role="dialog"
                     aria-hidden="true">

                    <div class="modal-dialog"
                         role="document">

                        <div class="modal-content">

                            <div class="modal-header">

                                <h5 class="modal-title">
                                    Konfirmasi Hapus
                                </h5>

                                <button type="button"
                                        class="close"
                                        data-dismiss="modal">

                                    <span>&times;</span>

                                </button>

                            </div>

                            <div class="modal-body">

                                Yakin ingin menghapus barang
                                <b>{{ $b->nama_barang }}</b> ?

                            </div>

                            <div class="modal-footer">

                                <button type="button"
                                        class="btn btn-secondary"
                                        data-dismiss="modal">

                                    Batal

                                </button>

                                <form action="{{ route('barang.destroy', $b->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger">

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection


@push('styles')

<!-- DataTables -->
<link rel="stylesheet"
      href="{{ asset('adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">

<link rel="stylesheet"
      href="{{ asset('adminlte/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">

<link rel="stylesheet"
      href="{{ asset('adminlte/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">

@endpush


@push('scripts')

<!-- DataTables & Plugins -->
<script src="{{ asset('adminlte/plugins/datatables/jquery.dataTables.min.js') }}"></script>

<script src="{{ asset('adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>

<script src="{{ asset('adminlte/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>

<script src="{{ asset('adminlte/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>

<script src="{{ asset('adminlte/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>

<script src="{{ asset('adminlte/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>

<script src="{{ asset('adminlte/plugins/jszip/jszip.min.js') }}"></script>

<script src="{{ asset('adminlte/plugins/pdfmake/pdfmake.min.js') }}"></script>

<script src="{{ asset('adminlte/plugins/pdfmake/vfs_fonts.js') }}"></script>

<script src="{{ asset('adminlte/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>

<script src="{{ asset('adminlte/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>

<script src="{{ asset('adminlte/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>


<script>

$(function () {

    $("#datatables").DataTable({

        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,

        "buttons": [
            "copy",
            "csv",
            "excel",
            "pdf",
            "print",
            "colvis"
        ]

    }).buttons().container().appendTo('#datatables_wrapper .col-md-6:eq(0)');

});

</script>

@endpush