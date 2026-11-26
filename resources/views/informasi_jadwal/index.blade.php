@extends('layouts.content')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Informasi Jadwal</h1>
            </div>
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-xl" id="btntambah">
                    <i class="fa fa-plus"> </i> Tambah Informasi Jadwal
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
    <h3 class="card-title">Daftar Informasi Jadwal</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
    <table id="data-table" class="data-table table table-bordered table-striped" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Pembuka</th>
                <th>Penutup</th>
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
        ajax: "{{ url('informasi-jadwal') }}",
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'pembuka', name: 'pembuka'},
            {data: 'penutup', name: 'penutup'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
    });
     
    $('#btntambah').click(function () {
        $('.modal-body').html("<span class='text-danger h5 text-center'>Loading...</span>");
        clearMessage();
        $('.modal-title').html("Tambah Informasi Jadwal");
        $('.modal-body').load("{{ url('informasi-jadwal') }}/create", function(){
                $('#id').val("");
                $('#pembuka').val("");
                $('#penutup').val("");
        });
        $('#btnsimpan').show();

    });
    
    $('#btnsimpan').click(function (e) {
        e.preventDefault();
        $("#btnsimpan").html('Mengirim');
        let id = $('#id').val();
        var form = $('#form')[0];
        var formData = new FormData(form);
        let url = "{{ url('informasi-jadwal/store') }}";
        if(id!=""){
            url = "{{ url('informasi-jadwal/update') }}";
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
                        $('#btnsimpan').html('Simpan');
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
        $('.modal-body').html("");
        $('#btnsimpan').show();
        let id = $(this).data('id');
        $.get("{{ url('informasi-jadwal') }}" +'/' + id +'/edit', function (data) {
            $('.modal-title').html("Edit Informasi Jadwal# "+id);
            $('.modal-body').load("{{ url('informasi-jadwal') }}/create", function(){
                $('#id').val(data[0].id);
                $('#pembuka').val(data[0].pembuka);
                $('#penutup').val(data[0].penutup);
            });
        })
    });

    $('body').on('click', '.detailData', function () {
        $('.modal-body').html("<span class='text-danger h5 text-center'>Loading...</span>");
        let id = $(this).data('id');
        $('.modal-title').html("Detail Informasi Jadwal# "+id);
        $('.modal-body').load("{{ url('informasi-jadwal') }}/"+id+"/show");
        $('#btnsimpan').hide();
    });

    $('body').on('click', '.deleteData', function () {
      
        var id = $(this).data("id");
        let conf = confirm("Apakah Anda ingin menghapus data ini?");
        
        if(conf){
            $.ajax({
                type: "GET",
                url: "{{ url('informasi-jadwal') }}"+'/'+id+"/destroy",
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