@extends('layouts.content')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Isotop</h1>
            </div>
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-xl" id="btntambah">
                    <i class="fa fa-plus"> </i> Tambah Isotop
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
    <h3 class="card-title">Daftar Isotop</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
    <table id="data-table" class="data-table table table-bordered table-striped" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>No</th>
                <th>Kode Isotop</th>
                <th>No. Seri Camera</th>
                <th>Tanggal Awal Isotop</th>
                <th class="text-right">Currie Awal</th>
                <th class="text-right">Currie Saat Ini</th>
                <th>Lokasi</th>
                <th>Decay Chart</th>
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
        // responsive: true, 
        lengthMenu: [25, 50, 100],
        ajax: "{{ url('isotop') }}",
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'kode_isotop', name: 'kode_isotop'},
            {data: 'no_seri_camera', name: 'no_seri_camera'},
            {data: 'tanggal_awal_isotop', name: 'tanggal_awal_isotop', render: function(data, type, row){
                    if(data!=null){
                        return '<span class="text-dark"><b>'+moment(data).format("DD-MM-YYYY")+'</b></span>';
                    }else{
                        return "<b>-</b>";
                    }
                }
            },
            {data: 'currie_awal', name: 'currie_awal', className: "text-right font-weight-bold"},
            {data: 'currie_saat_ini', name: 'currie_saat_ini', className: "text-right", render: function(data, type, row){
                    let start = new Date(row.tanggal_awal_isotop);
                    let end = new Date();
                    let diff = new Date(end - start);
                    var days = diff/1000/60/60/24;
                    let currie_saat_ini = row.currie_awal * Math.pow(0.5, (days/74));

                    if(currie_saat_ini<10){
                        return '<span class="text-warning"><b>'+currie_saat_ini.toFixed(2)+'</b></span>';
                    }else{
                        return '<span class="text-success"><b>'+currie_saat_ini.toFixed(2)+'</b></span>';
                    }
                }
            },
            {data: 'daerahproject.0.nama_daerah', name: 'daerahproject.0.nama_daerah', render: function(data, type, row){
                    if(data){
                        return '<span class="text-dark"><b>'+data+'</b></span>';
                    }else{
                        return "<b>-</b>";
                    }
                }
            },
            {data: 'decay_chart', name: 'decay_chart'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
    });
     
    $('#btntambah').click(function () {
        $('.modal-body').html("");
        clearMessage();
        $('.modal-title').html("Tambah Isotop");
        $('.modal-body').load("{{ url('isotop') }}/create", function(){
            $("#satuan").select2();
            // $('#satuan').select2();
        });
        $('#btnsimpan').show();

    });
    
    $('#btnsimpan').click(function (e) {
        e.preventDefault();
        $("#btnsimpan").html('Mengirim');
        let id = $('#id').val();
        var form = $('#form')[0];
        var formData = new FormData(form);
        let url = "{{ url('isotop/store') }}";
        if(id!=""){
            url = "{{ url('isotop/update') }}";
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
        $('.modal-body').html("");
        $('#btnsimpan').show();
        let id = $(this).data('id');
        $.get("{{ url('isotop') }}" +'/' + id +'/edit', function (data) {
            $('.modal-title').html("Edit Isotop# "+id);
            $('.modal-body').load("{{ url('isotop') }}/create", function(){
                $('#id').val(data.id);
                $('#kode_isotop').val(data.kode_isotop);
                $('#no_seri_camera').val(data.no_seri_camera);
                $('#tanggal_awal_isotop').val(formatDate(data.tanggal_awal_isotop));
                $('#currie_awal').val(data.currie_awal);
                $('#decay_chart').val(data.decay_chart);
                $('#lokasi').val(data.iddaerahproject);
                // $('#currie_saat_ini').val(data[0].currie_saat_ini);
            });
        })
    });

    $('body').on('click', '.detailData', function () {
        $('.modal-body').html("");
        let id = $(this).data('id');
        $('.modal-title').html("Detail Isotop# "+id);
        $('.modal-body').load("{{ url('isotop') }}/"+id+"/show");
        $('#btnsimpan').hide();
    });

    $('body').on('click', '.deleteData', function () {
      
        var id = $(this).data("id");
        let conf = confirm("Apakah Anda ingin menghapus data ini?");
        
        if(conf){
            $.ajax({
                type: "GET",
                url: "{{ url('isotop') }}"+'/'+id+"/destroy",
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

    function formatDate(dateStr) {
        const d = new Date(dateStr);
        return d.getDate().toString().padStart(2, '0') + '-' + ((d.getMonth() + 1)<10 ? "0"+(d.getMonth() + 1):(d.getMonth() + 1)) + '-' + d.getFullYear();
    }
});

</script>

@endsection