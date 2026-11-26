@extends('layouts.content')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Perusahaan</h1>
            </div>
        </div>
    </div><!-- /.container-fluid -->
</section>

<div class="card">
    <div class="card-header">
    <h3 class="card-title">Daftar Perusahaan</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
    <table id="data-table" class="data-table table table-bordered table-striped">
        <thead>
            <tr>
            <th>ID</th>
            <th>Nama Perusahaan</th>
            <th>Lat</th>
            <th>Long</th>
            <th>Jarak Absensi</th>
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
        ajax: "{{ url('lokasi_perusahaan') }}",
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'nama_perusahaan', name: 'nama_perusahaan'},
            {data: 'lat', name: 'lat'},
            {data: 'long', name: 'long'},
            {data: 'jarak_absensi', name: 'jarak_absensi', render: function(data, type, row){
                    if(data!=null){
                        return data+" Km";
                    }else{
                        return "";
                    }
                    
                }
            },
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });
    
    $('#btnsimpan').click(function (e) {
        e.preventDefault();
        $("#btnsimpan").html('Mengirim');
        let id = $('#id').val();
        $.ajax({
            data: $('#form').serialize(),
            url: "{{ url('lokasi_perusahaan/store') }}",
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
        let id = $(this).data('id');
        $.get("{{ url('perusahaan') }}" +'/' + id +'/edit', function (data) {
            $('.modal-title').html("Edit Perusahaan# "+id);
            $('.modal-body').load('lokasi_perusahaan/create', function(){
                $('#id').val(data.id);
                $('#lat').val(data.lat);
                $('#long').val(data.long);
                $('#jarak_absensi').val(data.jarak_absensi);
            });
        })
    });
  });
</script>

@endsection