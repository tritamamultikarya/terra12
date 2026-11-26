@extends('layouts.content')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Kirim Pesan</h1>
            </div>
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-xl" id="btntambah">
                    <i class="fa fa-plus"> </i> Tambah Pesan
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
    <h3 class="card-title">Daftar Pesan</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
    <table id="data-table" class="data-table table table-bordered table-striped">
        <thead>
            <tr>
            <th>ID</th>
            <th>Kirim Ke</th>
            <th>Pesan</th>
            <th>Tanggal</th>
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
        ajax: "{{ url('kotakmasuk') }}",
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'toko.0.nama', name: 'nama_toko', render: function(data, type, row){
                    if(data==null || data==""){
                        return "Semua";
                    }else{
                        return data;
                    }
                }
            },
            {data: 'pesan', name: 'pesan'},
            {data: 'created_at', name: 'created_at', render: function(data, type, row){
                    return moment(data).format("DD-MM-YYYY HH:mm:ss");
                }
            },
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });
     
    $('#btntambah').click(function () {
        $('.modal-body').html('');
        clearMessage();
        $('.modal-title').html("Tambah Pesan");
        $('.modal-body').load("{{ url('kotakmasuk/create') }}");
        $('#btnsimpan').show();
    });
    
    $('#btnsimpan').click(function (e) {
        e.preventDefault();
        $("#btnsimpan").html('Mengirim');
        let id = $('#id').val();
        let url = "{{ url('kotakmasuk/store') }}";

        if(id!=""){
            url = "{{ url('kotakmasuk/update') }}";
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
            error: function (data) {
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    console.log(err.responseJSON);
                    $('#success_message').fadeIn().html(err.responseJSON.message);
                    
                    // you can loop through the errors object and show it to the user
                    console.warn(err.responseJSON.errors);
                    // display errors on each form field
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="'+i+'"]');
                        el.after($('<span style="color: red;">'+error[0]+'</span>'));
                    });
                }
                console.log('Error:', data);
                $('#btnsimpan').html('Simpan');
            }
        });
    });

    $('body').on('click', '.editData', function () {
        $('.modal-body').html('');
        clearMessage();
        let id = $(this).data('id');
        $.get("{{ url('kotakmasuk') }}" +'/' + id +'/edit', function (data) {
            $('.modal-title').html("Edit Pesan# "+id);
            $('.modal-body').load("{{ url('kotakmasuk/create') }}", function(){
                $('#id').val(data[0].id);
                $('#pesan').val(data[0].pesan);
                $('#toko').val(data[0].idtoko);
                // $('select[name="toko"]').append('<option value="'+ data[0].idtoko +'">' + data[0].nama+ '</option>');
            });
        });
        $('#btnsimpan').show();
    });

    $('body').on('click', '.detailData', function () {
        $('.modal-body').html('');
        clearMessage();
        let id = $(this).data('id');
        $('.modal-title').html("Detail Pesan# "+id);
        $('.modal-body').load("{{ url('kotakmasuk') }}/"+id+"/show");
        $('#btnsimpan').hide();
    });

    $('body').on('click', '.deleteData', function () {
      
        var id = $(this).data("id");
        let conf = confirm("Apakah Anda ingin menghapus data ini?");
        
        if(conf){
            $.ajax({
                type: "GET",
                url: "{{ url('kotakmasuk') }}"+'/'+id+"/destroy",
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