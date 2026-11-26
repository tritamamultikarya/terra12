@extends('layouts.content')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Kontrak Kerja</h1>
            </div>
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-xl" id="btntambah">
                    <i class="fa fa-plus"> </i> Tambah Kontrak Kerja
                </button>
                <!-- <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">DataTables</li> -->
            </ol>
            </div>
        </div>
    </div><!-- /.container-fluid -->
</section>

<div class="card">
    <div class="card-header">
    <h3 class="card-title">Daftar Kontrak Kerja</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
    <table id="data-table" class="data-table table table-bordered table-striped">
        <thead>
            <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Tipe Pekerja</th>
            <th>Lama Kontrak</th>
            <th>Tanggal Mulai</th>
            <th>Tanggal Selesai</th>
            <th style="width:15%">Aksi</th>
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

    var idpegawai;

    var formMessages = $('#form-messages');
    
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ url('kontrakkerja') }}",
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'nama', name: 'nama'},
            {data: 'nama_tipe', name: 'nama_tipe'},
            {data: 'lama_kontrak', name: 'lama_kontrak', render: function(data, type, row){
                    if(data!=null){
                        return data+" Bulan";
                    }else{
                        return "";
                    }
                    
                }
            },
            {data: 'tanggal_mulai', name: 'tanggal_mulai', render: function(data, type, row){
                    if(data!=null){
                        return moment(data).format("DD-MM-YYYY");
                    }else{
                        return "";
                    }
                    
                }
            },
            {data: 'tanggal_selesai', name: 'tanggal_selesai', render: function(data, type, row){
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
     
    $('#btntambah').click(function () {
        clearMessage();
        $('.modal-title').html("Tambah Kontrak Kerja");
        $('.modal-body').load('kontrakkerja/create');
    });
    
    $('#btnsimpan').click(function (e) {
        e.preventDefault();
        $("#btnsimpan").html('Mengirim');
        let id = $('#id').val();
        let url = "{{ url('kontrakkerja/store') }}";

        if($('#idpegawai').val()==""){
            showMessage("Karyawan masih kosong!", "error");
        }else{
            if(id!=""){
                url = "{{ url('kontrakkerja/update') }}";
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
                            $('#modal-xl').modal('hide');
                            table.draw();
                        }else{
                            showMessage(data.pesan, "error");
                        }
                    }
                    $("#btnsimpan").html('Simpan');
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
        }
    });

    $('body').on('click', '.editData', function () {
        clearMessage();
        let id = $(this).data('id');
        $.get("{{ url('kontrakkerja') }}" +'/' + id +'/edit', function (data) {
            $('.modal-title').html("Edit Kontrak Kerja# "+id);
            $('.modal-body').load('kontrakkerja/create', function(){
                $('#id').val(data[0].id);
                $('#idpegawai').val(data[0].idpegawai);
                $('#karyawan').val(data[0].nama);
                $('#lama_kontrak').val(data[0].lama_kontrak);
                $('#tanggal_mulai').datetimepicker({
                    date: new Date(data[0].tanggal_mulai),
                    format: 'DD-MM-YYYY'
                });
                $('#tanggal_selesai').datetimepicker({
                    date: new Date(data[0].tanggal_selesai),
                    format: 'DD-MM-YYYY'
                });
            });
        })
    });

    $('body').on('click', '.detailData', function () {
        let id = $(this).data('id');
        $('.modal-title').html("Detail Kontrak Kerja# "+id);
        $('.modal-body').load("{{ url('kontrakkerja') }}/"+id+"/show");
        $('#btnsimpan').hide();
    });

    $('body').on('click', '.deleteData', function () {
      
        var id = $(this).data("id");
        let conf = confirm("Apakah Anda ingin menghapus data ini?");
        
        if(conf){
            $.ajax({
                type: "GET",
                url: "{{ url('kontrakkerja') }}"+'/'+id+"/destroy",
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