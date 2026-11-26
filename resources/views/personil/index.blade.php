@extends('layouts.content')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Personil</h1>
            </div>
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-xl" id="btntambah">
                    <i class="fa fa-plus"> </i> Tambah Personil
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
    <h3 class="card-title">Daftar Personil</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
    <table id="data-table" class="data-table table table-bordered table-striped" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th style="width:40%">Nama Personil</th>
                <th>No. HP</th>
                <th style="width:10%">Film Pendek</th>
                <th style="width:10%">Film Panjang</th>
                <th style="width:10%">Film Gagal</th>
                <th style="width:22%">Aksi</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5">Total Film Gagal:</th>
                <th colspan>{{ $jumlahfilmgagal }}</th>
                <th></th>
            </tr>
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
        responsive: true,
        lengthMenu: [100, 200, 500],
        ajax: "{{ url('personil') }}",
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'nama', name: 'nama'},
            {data: 'nohp', name: 'nohp'},
            {data: 'saldo_film_pendek', name: 'saldo_film_pendek'},
            {data: 'saldo_film_panjang', name: 'saldo_film_panjang'},
            {data: 'reshoot', name: 'reshoot'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        order: [[3, 'desc'], [4, 'desc']]
    });
     
    $('#btntambah').click(function () {
        clearMessage();
        $('.modal-body').html('');
        $('.modal-title').html("Tambah Personil");
        $('.modal-body').load("{{ url('personil/create') }}");
        $('#btnsimpan').show();
    });
    
    $('#btnsimpan').click(function (e) {
        e.preventDefault();
        $("#btnsimpan").html('Mengirim');
        let id = $('#id').val();
        let url = "{{ url('personil/store') }}";

        if(id!=""){
            url = "{{ url('personil/update') }}";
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
        $('.modal-body').html('');
        let id = $(this).data('id');
        $.get("{{ url('personil') }}" +'/' + id +'/edit', function (data) {
            $('.modal-title').html("Edit Personil# "+id);
            $('.modal-body').load("{{ url('personil/create') }}", function(){
                $('#id').val(data.id);
                $('#nama').val(data.nama);
                $('#nohp').val(data.nohp);
                $('#saldo_film_pendek').val(data.saldo_film_pendek);
                $('#saldo_film_panjang').val(data.saldo_film_panjang);
            });
        })
    });

    $('body').on('click', '.detailData', function () {
        clearMessage();
        $('.modal-body').html('');
        let id = $(this).data('id');
        $('.modal-title').html("Detail Personil# "+id);
        $('.modal-body').load("{{ url('personil') }}/"+id+"/show");
        $('#btnsimpan').hide();
    });

    $('body').on('click', '.deleteData', function () {
      
        var id = $(this).data("id");
        let conf = confirm("Apakah Anda ingin menghapus data ini?");
        
        if(conf){
            $.ajax({
                type: "GET",
                url: "{{ url('personil') }}"+'/'+id+"/destroy",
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
        $.ajax({
            type: "GET",
            url: "{{ url('personil') }}"+'/'+id+"/reset",
            success: function (data) {
                alert(data.pesan);
            },
            error: function (data) {
                console.log('Error:', data);
            }
        });
    });
     
});
</script>

@endsection