@extends('layouts.content')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Laporan Timesheet</h1>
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
    <h3 class="card-title">Daftar Laporan Timesheet</h3>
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
            <button type="button" class="btn btn-primary mb-3" id="btncari">
                <i class="fas fa-search"></i> Cari
            </button>
            &nbsp;
            <button type="button" class="btn btn-success mb-3" id="btnexportexcel">
                <i class="fas fa-file"></i> Export Excel
            </button>
        </div>

        <table id="data-table" class="data-table table table-bordered table-striped" width="100%">
            <thead>
                <tr>
                <th>ID</th>
                <th>Klien</th>
                <th>Project</th>
                <th>Lokasi</th>
                <th>Pekerjaan</th>
                <th>Shift</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th style="width:11%">Aksi</th>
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

    var groupColumn = 6;

    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        lengthMenu: [100, 200, 500],
        // columnDefs: [{ visible: false, targets: groupColumn }],
        // ajax: "{{ url('timesheet') }}",
        ajax: {
            "url": "{{ url('timesheet') }}",
            "type": "GET",
            "data": function(d){
                d.tanggalawal = $('#tanggal_awal').data('date');
                d.tanggalakhir = $('#tanggal_akhir').data('date');
            }
        },
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'client.0.nama_perusahaan', name: 'client.0.nama_perusahaan'},
            {data: 'nama_project', name: 'nama_project'},
            {data: 'lokasi', name: 'lokasi'},
            {data: 'pekerjaan.0.nama_pekerjaan', name: 'pekerjaan.0.nama_pekerjaan'},
            {data: 'shift', name: 'shift'},
            {data: 'tanggal', name: 'tanggal', render: function(data, type, row){
                    return moment(data).format("DD-MM-YYYY");
                }
            },
            {data: 'status', name: 'status', render: function(data, type, row){
                    if(data=="diperiksa"){
                        return '<span class="badge badge-warning p-2">Diperiksa</span>';
                    }else if(data=="disetujui"){
                        return '<span class="badge badge-success p-2">Disetujui</span>';
                    }else{
                        return '<span class="badge badge-dark p-2">Perubahan</span>';
                    }
                }
            },
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        drawCallback: function (settings) {
            var api = this.api();
            var rows = api.rows({ page: 'current' }).nodes();
            var last = null;
    
            api.column(groupColumn, { page: 'current' })
                .data()
                .each(function (group, i) {
                    if (last !== group) {
                        $(rows)
                            .eq(i)
                            .before(
                                '<tr class="group bg-dark"><td colspan="8"><b>Tanggal: ' +
                                    moment(group).format("DD-MM-YYYY") +
                                    '</b></td></tr>'
                            );
    
                        last = group;
                    }
                });
        },
        order: [[groupColumn, 'desc']]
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
                        table.draw(false);
                        
                    }else{
                        showMessage(data.pesan, "error");
                    }
                }else{
                    if(data.success){
                        showMessage(data.pesan, "success");
                        $('#modal-xl').modal('hide');
                        table.draw(false);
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
        $('.modal-body').load("{{ url('timesheet') }}/"+id+"/show", function () {
            $('#id').val(id);
        });
        $('#btnsimpan').text("Setuju");
    });

    $('body').on('click', '.deleteData', function () {
      
        var id = $(this).data("id");
        let conf = confirm("Apakah Anda ingin menghapus data ini?");
        
        if(conf){
            $.ajax({
                type: "GET",
                url: "{{ url('timesheet') }}"+'/'+id+"/destroy",
                success: function (data) {
                    $('#modal-xl').modal('hide');
                    table.draw(false);
                },
                error: function (data) {
                    console.log('Error:', data);
                }
            });
        }
        
    });

    $('#btnexportexcel').click(function (e) {
        let tanggalawal = $('#tanggal_awal').data('date');
        let tanggalakhir = $('#tanggal_akhir').data('date');

        window.open(
            "{{ url('timesheet/laporan') }}/"+tanggalawal+"/"+tanggalakhir,
            '_blank' // <- This is what makes it open in a new window.
        );
    });
     
  });
</script>

@endsection