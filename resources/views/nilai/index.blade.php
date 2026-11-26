@extends('layouts.content')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Tipe Label Nilai</h1>
            </div>
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-xl" id="btntambah">
                    <i class="fa fa-plus"> </i> Tambah Label Nilai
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
    <h3 class="card-title">Daftar Label Nilai</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
    <table id="data-table" class="data-table table table-bordered table-striped">
        <thead>
            <tr>
            <th>ID</th>
            <th>Label Nilai</th>
            <th>Nilai</th>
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
        ajax: "{{ url('nilai') }}",
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'label', name: 'label'},
            {data: 'nilai', name: 'nilai'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });
     
    $('#btntambah').click(function () {
        clearMessage();
        $('.modal-title').html("Tambah Label Nilai");
        $('.modal-body').load("{{ url('nilai/create') }}");
    });
    
    $('#btnsimpan').click(function (e) {
        e.preventDefault();
        $("#btnsimpan").html('Mengirim');
        let id = $('#id').val();
        let url = "{{ url('nilai/store') }}";

        if(id!=""){
            url = "{{ url('nilai/update') }}";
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
    });

    $('body').on('click', '.editData', function () {
        clearMessage();
        let id = $(this).data('id');
        $.get("{{ url('nilai') }}" +'/' + id +'/edit', function (data) {
            $('.modal-title').html("Edit Label Nilai# "+id);
            $('.modal-body').load("{{ url('nilai/create') }}", function(){
                $('#id').val(data.id);
                $('#label').val(data.label);
                $('#nilai').val(data.nilai);
            });
        })
    });

    $('body').on('click', '.detailData', function () {
        let id = $(this).data('id');
        $('.modal-title').html("Detail Label Nilai# "+id);
        $('.modal-body').load("{{ url('nilai') }}/"+id+"/show");
        $('#btnsimpan').hide();
    });

    $('body').on('click', '.deleteData', function () {
      
        var id = $(this).data("id");
        let conf = confirm("Apakah Anda ingin menghapus data ini?");
        
        if(conf){
            $.ajax({
                type: "GET",
                url: "{{ url('nilai') }}"+'/'+id+"/destroy",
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