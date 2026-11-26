@extends('layouts.content')

@section('content')
<script>
     var table;
</script>

<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Cuti</h1>
            </div>
            <div class="col-sm-6">
            <!-- <ol class="breadcrumb float-sm-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-xl" id="btntambah">
                    <i class="fa fa-plus"> </i> Tambah Cuti
                </button>
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">DataTables</li>
            </ol> -->
            </div>
        </div>
    </div><!-- /.container-fluid -->
</section>

<div class="card">
    <div class="card-header">
    <h3 class="card-title">Daftar Cuti</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table id="data-table" class="data-table table table-bordered table-striped">
            <thead>
                <tr>
                <th>ID</th>
                <th>NIK</th>
                <th>Nama Karyawan</th>
                <th>Cuti yang Diambil</th>
                <th>Sisa Cuti</th>
                <th style="width:5%">Aksi</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
            <tfoot>
            </tfoot>
        </table>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->

<script type="text/javascript">
  $(function () {
     
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    var formMessages = $('#form-messages');

    table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ url('cuti') }}",
        columns: [
            {data: 'idpegawai', name: 'idpegawai', visible: false},
            {data: 'nik', name: 'nik'},
            {data: 'nama', name: 'nama'},
            {data: 'jumlah_cuti', name: 'jumlah_cuti'},
            {data: 'sisa_cuti', name: 'sisa_cuti'},
            // {data: 'jumlah', name: 'jumlah'},
            // {data: 'alasan_cuti', name: 'alasan_cuti'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
    });
     
    $('#btntambah').click(function () {
        clearMessage();
        $('.modal-title').html("Tambah Penilaian");
        $('.modal-body').load("{{ url('penilaian/create') }}");
    });
    
    $('body').on('click', '.detailData', function () {
        clearMessage();
        let id = $(this).data('id');
        let nama = $(this).data('nama');

        $('.modal-title').html("Detail Cuti# "+nama);
        $('.modal-body').load("{{ url('cuti/create') }}", function(){
            $('#idpegawai').val(id);
        });
        $('#btnsimpan').hide();
    });
     
  });
</script>

@endsection