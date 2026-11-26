@extends('layouts.content')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>User</h1>
            </div>
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-xl" id="btntambah">
                    <i class="fa fa-plus"> </i> Tambah User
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
    <h3 class="card-title">Daftar User</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">

        {{-- <div class="form-inline col-sm-7 mb-2">
            <div class="form-group">
                <div class="" style="width:50px;">Toko :</div>
                {!! Form::select('toko', $datatoko, null, ['placeholder' => 'Pilih Toko', 'class' => 'form-control custom-select', 'id'=>'toko']) !!}
            </div>
        </div>
        <button type="button" class="btn btn-primary mb-2" id="btncari">
            <i class="fas fa-search"></i> Cari
        </button> --}}

        <table id="data-table" class="data-table table table-bordered table-striped">
            <thead>
                <tr>
                <th>ID</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>No HP</th>
                <th>Jabatan</th>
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

    var formMessages = $('#form-messages');
    
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        ajax: {
            "url": "{{ url('karyawan') }}",
            "type": "GET",
            // "data": function(d){
            //     d.toko = $('#toko').val();
            // }
        },
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'nik', name: 'nik'},
            {data: 'nama', name: 'nama'},
            {data: 'jenis_kelamin', name: 'jenis_kelamin'},
            {data: 'no_hp', name: 'no_hp'},
            {data: 'jabatan', name: 'jabatan'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });
     
    $('#btntambah').click(function () {
        clearMessage();
        $('.modal-title').html("Tambah User");
        $('.modal-body').load("{{ url('karyawan') }}/create");
        $('#btnsimpan').show();

    });
    
    $('#btnsimpan').click(function (e) {
        e.preventDefault();
        $("#btnsimpan").html('Mengirim');
        let id = $('#id').val();
        var form = $('#form')[0];
        var formData = new FormData(form);
        let url = "{{ url('karyawan/store') }}";
        if(id!=""){
            url = "{{ url('karyawan/update') }}";
        }

        $.ajax({
            data: formData,
            url: url,
            type: "POST",
            // dataType: 'json',
            cache:false,
            contentType: false,
            processData: false,
            success: function (data) {
                if(id==""){
                    if(data.success){
                        $('#form').trigger("reset");
                        showMessage(data.pesan, "success");
                        table.draw();
                    }else{
                        $('#btnsimpan').html('Simpan');
                        showMessage(data.pesan, "error");
                    }
                }else{
                    if(data.success){
                        $('#modal-xl').modal('hide');
                        table.draw();
                    }else{
                        $('#btnsimpan').html('Simpan');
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
    });

    $('body').on('click', '.editData', function () {
        clearMessage();
        $('#btnsimpan').show();
        let id = $(this).data('id');
        $.get("{{ url('karyawan') }}" +'/' + id +'/edit', function (data) {
            $('.modal-title').html("Edit User# "+id);
            $('.modal-body').load("{{ url('karyawan') }}/create", function(){
                $('#id').val(data.id);
                $('#nik').val(data.nik);
                $('#nama').val(data.nama);
                $('#email').val(data.email);
                $('#jenis_kelamin').val(data.jenis_kelamin);
                $('#no_hp').val(data.no_hp);
                $('#jabatan').val(data.jabatan);
            });
        })
    });

    $('body').on('click', '.detailData', function () {
        let id = $(this).data('id');
        $('.modal-title').html("Detail Karyawan# "+id);
        $('.modal-body').load("{{ url('karyawan') }}/"+id+"/show");
        $('#btnsimpan').hide();
    });

    $('body').on('click', '.deleteData', function () {
        var id = $(this).data("id");
        let conf = confirm("Apakah Anda ingin menghapus data ini?");
        
        if(conf){
            $.ajax({
                type: "GET",
                url: "{{ url('karyawan') }}"+'/'+id+"/destroy",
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

    $('body').on('click', '.resetData', function () {
        var id = $(this).data("id");
        let conf = confirm("Apakah Anda ingin reset password data ini?");
        
        if(conf){
            $.ajax({
                type: "GET",
                url: "{{ url('karyawan') }}"+'/'+id+"/resetpassword",
                success: function (data) {
                    if(data.success==true){
                        alert(data.pesan);
                        $('#modal-xl').modal('hide');
                        table.draw();
                    }else{
                        alert(data.pesan);
                    }
                },
                error: function (data) {
                    console.log('Error:', data);
                }
            });
        }
        
    });

    $('#btncari').click(function () {
        table.ajax.reload();
    });
  
    function formatDate(date) {
        var d = new Date(date),
            month = '' + (d.getMonth() + 1),
            day = '' + d.getDate(),
            year = d.getFullYear();

        if (month.length < 2) 
            month = '0' + month;
        if (day.length < 2) 
            day = '0' + day;

        return [day, month, year].join('-');
    }
     
  });
</script>

@endsection