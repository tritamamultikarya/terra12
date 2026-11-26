@extends('layouts.content')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Perhitungan Timesheet</h1>
            </div>
            <div class="col-sm-6">
            {{-- <ol class="breadcrumb float-sm-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-xl" id="btntambah">
                    <i class="fa fa-plus"> </i> Timesh
                </button>
                <!-- <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">DataTables</li> -->
            </ol> --}}
            </div>
        </div>
    </div><!-- /.container-fluid -->
</section>

<div class="card">
    <div class="card-header">
    <h3 class="card-title">Daftar Perhitungan Timesheet</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <div class="form-inline col-sm-7 mb-2">
            <div class="" style="width:150px;">Dari Tanggal:</div>
            <div class="input-group date" id="tanggal_awal" data-target-input="nearest">
                {!! html()->text('tanggal_awal', '27-'.((date('m')-1)==0? '12': (date('m') < 10 ? (date('m')-1):(date('m')-1))).'-'.((date('m')-1)==0?(date('Y')-1):date('Y')))->class("form-control datetimepicker-input data-target='#tanggal_awal'")->id('tanggal_awal')->placeholder("Dari Tanggal")->data('target', '#tanggal_awal')->data('toggle', 'datetimepicker') !!}
                <div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                </div>
            </div>
        </div>

        <div class="form-inline col-sm-7 mb-2">
            <div class="" style="width:150px;">Sampai Tanggal:</div>
            <div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
                {!! html()->text('tanggal_akhir', '26-'.date('m-Y'))->class("form-control datetimepicker-input data-target='#tanggal_akhir'")->id('tanggal_akhir')->placeholder("Sampai Tanggal")->data('target', '#tanggal_akhir')->data('toggle', 'datetimepicker') !!}
                <div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                </div>
            </div>
        </div>

        <div class="form-inline col-sm-7 mb-2">
            <div class="" style="width:150px;">Shift</div>
            {!! html()->select('shift')
                ->options(['non shift' => 'Non Shift', 'pagi' => 'Pagi', 'malam' => 'Malam', 'standby'=>'Stan By'])
                ->placeholder("Pilih")
                ->class('form-control custom-select')
                ->id('shift') !!}
        </div>

        <button type="button" class="btn btn-primary mb-3" id="btncari">
            <i class="fas fa-search"></i> Cari
        </button>

        <table id="data-table" class="data-table table table-bordered table-striped" width="100%">
            <thead>
                <tr>
                <th>ID</th>
                <th>Personil</th>
                <th style="width:15%">Jumlah Timesheet</th>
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

<!-- <script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
    //   "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    
  });
</script> -->

<script type="text/javascript">
  $(function () {
     
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#tanggal_awal').datetimepicker({
        format: 'DD-MM-YYYY'
    });

    $('#tanggal_akhir').datetimepicker({
        format: 'DD-MM-YYYY'
    });

    var formMessages = $('#form-messages');
    
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        lengthMenu: [100, 200, 500],
        // ajax: "{{ url('perhitungan-timesheet') }}",
        ajax: {
            "url": "{{ url('perhitungan-timesheet') }}",
            "type": "GET",
            "data": function(d){
                d.tanggalawal = $('#tanggal_awal').data('date');
                d.tanggalakhir = $('#tanggal_akhir').data('date');
                d.shift = $('#shift').val();
            }
        },
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'nama', name: 'nama'},
            {data: 'jumlah_timesheet', name: 'jumlah_timesheet', class: 'text-center font-weight-bold'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        order: [[0, 'desc']]
    });

    $('#btncari').click(function () {
        table.ajax.reload();
    });
     
    $('#btntambah').click(function () {
        clearMessage();
        $('.modal-title').html("Tambah Tipe Pekerja");
        $('.modal-body').load('tipepekerja/create');
    });
    
    $('#btnsimpan').click(function (e) {
        e.preventDefault();
        $("#btnsimpan").html('Mengirim');
        let id = $('#id').val();
        let url = "{{ url('timesheet/store') }}";

        if(id!=""){
            url = "{{ url('timesheet/update') }}";
        }

        $.ajax({
            data: $('#form').serialize(),
            url: url,
            type: "POST",
            dataType: 'json',
            success: function (data) {
                if(id==""){
                    if(data.success){
                        $('#form').trigger("reset");
                        showMessage(data.pesan, "success");
                        table.draw();
                    }else{
                        
                        showMessage(data.pesan, "error");
                    }
                }else{
                    if(data.success){
                        showMessage(data.pesan, "success");
                        // $('#modal-xl').modal('hide');
                        table.draw();
                    }else{
                        showMessage(data.pesan, "error");
                    }
                }
                $("#btnsimpan").html('Setuju');
            },
            error: function (err) {
                $( ".ferror" ).remove();
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="'+i+'"]');
                        el.after($('<span style="color: red;" class= "ferror">'+error[0]+'</span>'));
                    });
                }
                $('#btnsimpan').html('Simpan');
            }
        });
    });

    $('body').on('click', '.editData', function () {
        clearMessage();
        let id = $(this).data('id');
        $.get("{{ url('tipepekerja') }}" +'/' + id +'/edit', function (data) {
            $('.modal-title').html("Edit Tipe Pekerja# "+id);
            $('.modal-body').load("{ url('tipepekerja/create') }}", function(){
                $('#id').val(data.id);
                $('#nama_tipe').val(data.nama_tipe);
            });
        })
    });

    $('body').on('click', '.detailData', function () {
        let id = $(this).data('id');
        $('.modal-body').html('');
        $('.modal-title').html("Detail Timesheet# "+id);
        $('.modal-body').load("{{ url('perhitungan-timesheet') }}/show",{id:id, tanggalawal: $('#tanggal_awal').data('date'), tanggalakhir:$('#tanggal_akhir').data('date')}, function () {
            $('#id').val(id);
            $('#tanggalawal').val($('#tanggal_awal').data('date'));
            $('#tanggalakhir').val($('#tanggal_akhir').data('date'));
        });
        $('#btnsimpan').hide();
    });

    $('body').on('click', '.deleteData', function () {
      
        var id = $(this).data("id");
        let conf = confirm("Apakah Anda ingin menghapus data ini?");
        
        if(conf){
            $.ajax({
                type: "GET",
                url: "{{ url('tipepekerja') }}"+'/'+id+"/destroy",
                success: function (data) {
                    $('#modal-xl').modal('hide');
                    table.draw();
                },
                error: function (data) {
                    console.log('Error:', data);
                }
            });
        }
        
    });
     
  });
</script>

@endsection