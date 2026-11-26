@extends('layouts.content')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Stok Produk</h1>
            </div>
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-xl" id="btntambah">
                    <i class="fa fa-plus"> </i> Tambah Stok Produk
                </button>
            </ol>
            </div>
        </div>
    </div><!-- /.container-fluid -->
</section>

<div class="card">
    <div class="card-header">
    <h3 class="card-title">Daftar Stok Produk</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        {{-- <div class="form-group">
            {!! Form::label('toko', 'Toko: *') !!}
            {!! Form::select('toko', $datatoko, null, ['placeholder' => 'Pilih', 'class' => 'form-control custom-select', 'id'=>'toko']) !!}
        </div> --}}
        <div class="form-inline col-sm-7 mb-2">
            <div class="" style="width:150px;">Toko:</div>
            {!! Form::select('vtoko', $datatoko, null, ['placeholder' => 'Pilih', 'class' => 'form-control custom-select', 'id'=>'vtoko']) !!}
        </div>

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

        <table id="data-table" class="data-table table table-bordered table-striped">
            <thead>
                <tr>
                <th>ID</th>
                <th>Toko</th>
                <th>Nama Produk</th>
                <th>Jenis Entri</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
                <th>Tanggal</th>
                <th style="width:5%">Aksi</th>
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
    
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            "url": "{{ url('stokproduk') }}",
            "type": "GET",
            "data": function(d){
                d.toko = $('#vtoko').val();
                d.tanggalawal = $('#tanggal_awal').data('date');
                d.tanggalakhir = $('#tanggal_akhir').data('date');
            }
        },
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'nama_toko', name: 'nama_toko'},
            {data: 'nama_produk', name: 'nama_produk'},
            {data: 'jenis_entri', name: 'jenis_entri'},
            {data: 'jumlah', name: 'jumlah'},
            {data: 'keterangan', name: 'keterangan'},
            {data: 'tanggal', name: 'tanggal', render: function(data, type, row){
                    return moment(data).format("DD-MM-YYYY HH:mm:ss");
                }
            },
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
    });

    $('#btncari').click(function () {
        table.ajax.reload();
    });
     
    $('#btntambah').click(function () {
        clearMessage();
        $('.modal-title').html("Tambah Stok Produk");
        $('.modal-body').load("{{ url('stokproduk') }}/create");
        $('#btnsimpan').show();
    });
    
    $('#btnsimpan').click(function (e) {
        e.preventDefault();
        $("#btnsimpan").html('Mengirim');
        let id = $('#id').val();
        var form = $('#form')[0];
        var formData = new FormData(form);
        let url = "{{ url('stokproduk/store') }}";
        if(id!=""){
            url = "{{ url('stokproduk/update') }}";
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
        $.get("{{ url('stokproduk') }}" +'/' + id +'/edit', function (data) {
            $('.modal-title').html("Edit Stok Produk# "+id);
            $('.modal-body').load("{{ url('stokproduk') }}/create", function(){
                $('#id').val(data.id);
                $('#produk').val(data.idproduk);
                $('#jumlah_stok').val(data.jumlah);
            });
        })
    });

    $('body').on('click', '.detailData', function () {
        clearMessage();
        let id = $(this).data('id');
        $('.modal-title').html("Detail Stok Produk# "+id);
        $('.modal-body').load("{{ url('stokproduk') }}/"+id+"/show");
        $('#btnsimpan').hide();
    });

    $('body').on('click', '.deleteData', function () {
        var id = $(this).data("id");
        let conf = confirm("Apakah Anda ingin menghapus data ini?");
        
        if(conf){
            $.ajax({
                type: "GET",
                url: "{{ url('stokproduk') }}"+'/'+id+"/destroy",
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