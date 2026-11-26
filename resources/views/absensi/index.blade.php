@extends('layouts.content')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Absensi</h1>
            </div>
            <!-- <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-xl" id="btntambah">
                        <i class="fa fa-plus"> </i> Tambah Pegawai
                    </button>
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">DataTables</li>
                </ol>
            </div> -->
        </div>
    </div><!-- /.container-fluid -->
</section>
<div class="px-3">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Absensi</h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
            <div class="form-inline col-sm-7 mb-2">
                <div class="" style="width:150px;">Dari Tanggal:</div>
                <div class="input-group date" id="tanggal_awal" data-target-input="nearest">
                    {!! Form::text('tanggal_awal', date('d-m-Y'), ['class' => 'form-control datetimepicker-input', 'id'=>'tanggal_awal', 'data-target'=> '#tanggal_awal', 'placeholder' => 'Dari Tanggal']) !!}
                    <div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                    </div>
                </div>
            </div>

            <div class="form-inline col-sm-7 mb-2">
                <div class="" style="width:150px;">Sampai Tanggal:</div>
                <div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
                    {!! Form::text('tanggal_akhir', date('d-m-Y'), ['class' => 'form-control datetimepicker-input', 'id'=>'tanggal_akhir', 'data-target'=> '#tanggal_akhir', 'placeholder' => 'Sampai Tanggal']) !!}
                    <div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                    </div>
                </div>
            </div>

            <button type="button" class="btn btn-primary mb-3" id="btncari">
                <i class="fas fa-search"></i> Cari
            </button>

            <button type="button" class="btn btn-success mb-3" id="btnprint">
                <i class="fas fa-print"></i> Laporan
            </button>
            
            <table id="data-table" class="data-table table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NIK</th>
                        <th>Nama Pegawai</th>
                        <th>Hari</th>
                        <th>Datang</th>
                        <th>Pulang</th>
                        <th>Izin</th>
                        <th>Keterangan</th>
                        <th>Tanggal</th>
                        <th style="width:10%">Aksi</th>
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
     
    $('#tanggal_awal').datetimepicker({
        format: 'DD-MM-YYYY'
    });

    $('#tanggal_akhir').datetimepicker({
        format: 'DD-MM-YYYY'
    });

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    var formMessages = $('#form-messages');
    
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            "url": "{{ url('absensi') }}",
            "type": "GET",
            "data": function(d){
                d.tanggalawal = $('#tanggal_awal').data('date');
                d.tanggalakhir = $('#tanggal_akhir').data('date');
            }
        },
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'nik', name: 'nik'},
            {data: 'nama', name: 'nama'},
            {data: 'hari', name: 'hari'},
            {data: 'datang', name: 'datang', render: function(data, type, row){
                    if(data!=null){
                        return moment(data).format("HH:mm:ss");
                    }else{
                        return "";
                    }
                    
                }
            },
            {data: 'pulang', name: 'pulang', render: function(data, type, row){
                    if(data!=null){
                        return moment(data).format("HH:mm:ss");
                    }else{
                        return "";
                    }
                    
                }
            },
            {data: 'izin', name: 'izin'},
            {data: 'keterangan', name: 'keterangan'},
            {data: 'tanggal', name: 'tanggal', render: function(data, type, row){
                    if(data!=null){
                        return moment(data).format("DD-MM-YYYY");
                    }else{
                        return "";
                    }
                    
                }
            },
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });

    $('#btncari').click(function () {
        table.ajax.reload();
    });

    $('#btnprint').click(function () {
        window.open("{{ url('absensi') }}/"+$('#tanggal_awal').data('date')+"/"+$('#tanggal_akhir').data('date')+"/laporan", "_blank");
    });
     
//     $('#btntambah').click(function () {
//         // $('#savedata').val("create-post");
//         // $('#id').val('');
//         // $('#postForm').trigger("reset");
//         $('.modal-title').html("Tambah Pegawai");
//         $('.modal-body').load('pegawai/create');
//         // $('#ajaxModelexa').modal('show');
//     });
    
//     $('#btnsimpan').click(function (e) {
//         e.preventDefault();
//         $("#btnsimpan").html('Mengirim');
//         let id = $('#id').val();
//         $.ajax({
//             data: $('#form').serialize(),
//             url: "{{ url('pegawai/store') }}",
//             type: "POST",
//             dataType: 'json',
//             success: function (data) {
//                 if(id==""){
//                     if(data.success){
//                         $('#form').trigger("reset");
//                         showMessage(data.pesan, "success");
//                         table.draw();
//                     }else{
//                         showMessage(data.pesan, "error");
//                     }
//                 }else{
//                     if(data.success){
//                         $('#modal-xl').modal('hide');
//                         table.draw();
//                     }else{
//                         showMessage(data.pesan, "error");
//                     }
//                 }

//                 $("#btnsimpan").html('Simpan');
                
//             },
//             error: function (data) {
//                 if (err.status == 422) { // when status code is 422, it's a validation issue
//                     console.log(err.responseJSON);
//                     $('#success_message').fadeIn().html(err.responseJSON.message);
                    
//                     // you can loop through the errors object and show it to the user
//                     console.warn(err.responseJSON.errors);
//                     // display errors on each form field
//                     $.each(err.responseJSON.errors, function (i, error) {
//                         var el = $(document).find('[name="'+i+'"]');
//                         el.after($('<span style="color: red;">'+error[0]+'</span>'));
//                     });
//                 }
//                 console.log('Error:', data);
//                 $('#btnsimpan').html('Simpan');
//             }
//         });
//     });

    $('body').on('click', '.detailData', function () {
        let id = $(this).data('id');
        $('.modal-title').html("Detail Absensi# "+id);
        $('.modal-body').load('absensi/'+id+'/show');
        $('#btnsimpan').hide();
    });

//     $('body').on('click', '.deleteData', function () {
      
//         var id = $(this).data("id");
//         let conf = confirm("Apakah Anda ingin menghapus data ini?");
        
//         if(conf){
//             $.ajax({
//                 type: "GET",
//                 url: "{{ url('pegawai') }}"+'/'+id+"/destroy",
//                 success: function (data) {
//                     $('#modal-xl').modal('hide');
//                     table.draw();
//                 },
//                 error: function (data) {
//                     console.log('Error:', data);
//                 }
//             });
//         }
        
//   });

//     function formatDate(date) {
//         var d = new Date(date),
//             month = '' + (d.getMonth() + 1),
//             day = '' + d.getDate(),
//             year = d.getFullYear();

//         if (month.length < 2) 
//             month = '0' + month;
//         if (day.length < 2) 
//             day = '0' + day;

//         return [day, month, year].join('-');
//     }
     
  });
</script>

@endsection