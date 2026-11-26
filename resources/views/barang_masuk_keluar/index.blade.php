@extends('layouts.content')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Barang Masuk/Keluar</h1>
            </div>
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-xl" id="btntambah">
                    <i class="fa fa-plus"> </i> Tambah Barang Masuk/Keluar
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
    <h3 class="card-title">Daftar Masuk/Keluar</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <div class="row form"> 
            <div class="col-md-4">
                <div class="form-inline col-sm-12 mb-2">
                    <div class="" style="width:120px;">Personil:</div>
                    <div class="input-group date" data-target-input="nearest">
                        {!! html()->select('pencarianpersonil')
                            ->options($datapersonil)
                            ->placeholder("Pilih")
                            ->class('form-control custom-select style=width:300px;')
                            ->id('pencarianpersonil') !!}
                    </div>
                    
                </div>
                <div class="form-inline col-sm-12 mb-2">
                    <div class="" style="width:120px;">Barang:</div>
                    <div class="input-group date" data-target-input="nearest">
                        {!! html()->select('pencarianbarang')
                            ->options($databarang)
                            ->placeholder("Pilih")
                            ->class('form-control custom-select style="width:300px;"')
                            ->id('pencarianbarang') !!}
                    </div>
                    {{-- <div style="width: 30px;"></div>

                     --}}

                    
                </div> 
                <div class="form-inline col-sm-10 mb-2">
                    <div class="" style="width:120px;">Jenis:</div>
                    <div class="input-group date" data-target-input="nearest">
                        {!! html()->select('jenis')
                            ->options(['keluar'=>'Keluar/Pinjam', 'kembali' => 'Pengembalian', 'masuk'=>'Masuk'])
                            ->placeholder("Pilih")
                            ->class('form-control custom-select style="width:300px;"')
                            ->id('jenis') !!}
                    </div>

                </div>
            </div>
            <div class="col-md-8">
                <div class="form-inline col-sm-10 mb-2">
                    <div class="" style="width:120px;">Dari Tanggal:</div>
                    <div class="input-group date">
                        {!! html()->text('tanggal_awal', '01-'.date('m-Y'))->class("form-control datetimepicker-input'")->id('tanggal_awal')->placeholder("Dari Tanggal")->data('target', '#tanggal_awal')->data('toggle', 'datetimepicker') !!}
                        <div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
                <div class="form-inline col-sm-10 mb-2">
                    <div class="" style="width:120px;">Sampai Tanggal:</div>
                    <div class="input-group date">
                        {!! html()->text('tanggal_akhir', date('d-m-Y'))->class("form-control datetimepicker-input'")->id('tanggal_akhir')->placeholder("Sampai Tanggal")->data('target', '#tanggal_akhir')->data('toggle', 'datetimepicker') !!}
                        <div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="row">
            <div class="form-inline col-sm-7 mb-2">
                <div class="" style="width:150px;">Dari Tanggal:</div>
                <div class="input-group date" id="tanggal_awal" data-target-input="nearest">
                    {!! Form::text('tanggal_awal', "01-".date('m-Y'), ['class' => 'form-control datetimepicker-input', 'id'=>'tanggal_awal', 'data-target'=> '#tanggal_awal', 'placeholder' => 'Dari Tanggal']) !!}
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
        </div> --}}
        

        

        <button type="button" class="btn btn-primary mb-3" id="btncari">
            <i class="fas fa-search"></i> Cari
        </button>

        <table id="data-table" class="data-table table table-bordered table-striped" width="100%">
            <thead>
                <tr>
                <th>ID</th>
                <th width="30%">Nama Barang</th>
                <th>No. Seri</th>
                <th>Jenis</th>
                <th style="width: 1%;">Jumlah</th>
                <th>Satuan</th>
                <th>Personil</th>
                <th>Daerah Project</th>
                {{-- <th>Keterangan</th> --}}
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
        format: 'DD-MM-YYYY',
        autoclose: true
    });

    $('#tanggal_akhir').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true
    });

    $('#pencarianbarang').select2();
    $('#pencarianpersonil').select2();

    var formMessages = $('#form-messages');
    
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        lengthMenu: [100, 200, 500],
        ajax: {
            "url": "{{ url('barang-masuk-keluar') }}",
            "type": "GET",
            "data": function(d){
                d.tanggalawal = $('#tanggal_awal').data('date');
                d.tanggalakhir = $('#tanggal_akhir').data('date');
                d.personil = $('#pencarianpersonil').val();
                d.barang = $('#pencarianbarang').val();
                d.jenis = $('#jenis').val();
            }
        },
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'nama_barang', name: 'nama_barang'},
            {data: 'no_seri', name: 'no_seri'},
            {data: 'jenis', name: 'jenis', render: function(data, type, row){
                    if(data=="masuk"){
                        return "Masuk";
                    }

                    if(data=="keluar"){
                        return "Keluar/Pinjam";
                    }

                    if(data=="kembali"){
                        return "Pengembalian";
                    }
                }
            },
            {data: 'jumlah', name: 'jumlah', className: "text-right"},
            {data: 'nama_satuan', name: 'nama_satuan'},
            {data: 'nama_personil', name: 'nama_personil'},
            {data: 'nama_daerah', name: 'nama_daerah'},
            // {data: 'keterangan', name: 'keterangan'},
            {data: 'tanggal', name: 'tanggal', render: function(data, type, row){
                    return moment(data).format("DD-MM-YYYY");
                }
            },
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        columnDefs: [
            {
                targets: [3],
                render: $.fn.dataTable.render.number('.', ',', 0, '')
            }
        ],
    });

    $('#btncari').click(function () {
        table.ajax.reload();
    });
     
    $('#btntambah').click(function () {
        $('.modal-body').html("");
        clearMessage();
        $('.modal-title').html("Tambah Barang Masuk/Keluar");
        $('.modal-body').load("{{ url('barang-masuk-keluar') }}/create", function(){
            $('#barang').select2();
            $('#personil').select2();
            $('#daerah_project').select2();
            $('#tanggal').datetimepicker({
                format: 'DD-MM-YYYY'
            });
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
        let url = "{{ url('barang-masuk-keluar/store') }}";
        if(id!=""){
            url = "{{ url('barang-masuk-keluar/update') }}";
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
                        // $('#barang').val("");
                        // $('#jumlah').val("");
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
        $.get("{{ url('barang-masuk-keluar') }}" +'/' + id +'/edit', function (data) {
            $('.modal-title').html("Edit Barang Masuk/Keluar# "+id);
            $('.modal-body').load("{{ url('barang') }}/create", function(){
                $('#id').val(data[0].id);
                $('#nama_barang').val(data[0].nama_barang);
                $('#kategori_barang').val(data[0].kategori_barang);
                $('#jenis').val(data[0].habis_pakai);
                $('#jumlah').val(addCommas(data[0].jumlah));
                $('#satuan').val(data[0].idsatuan);
                $('#keterangan').val(data[0].keterangan);
            });
        })
    });

    $('body').on('click', '.detailData', function () {
        $('.modal-body').html("");
        let id = $(this).data('id');
        $('.modal-title').html("Detail Barang Masuk/Keluar# "+id);
        $('.modal-body').load("{{ url('barang-masuk-keluar') }}/"+id+"/show");
        $('#btnsimpan').hide();
    });

    $('body').on('click', '.deleteData', function () {
        var id = $(this).data("id");
        let conf = confirm("Apakah Anda ingin menghapus data ini?");
        
        if(conf){
            $.ajax({
                type: "GET",
                url: "{{ url('barang-masuk-keluar') }}"+'/'+id+"/destroy",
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

function addCommas(nStr){
    nStr += '';
    x = nStr.split(',');
    x1 = x[0];
    x2 = x.length > 1 ? ',' + x[1] : '';
    var rgx = /(\d+)(\d{3})/;
    while (rgx.test(x1)) {
        x1 = x1.replace(rgx, '$1' + '.' + '$2');
    }
    return x1 + x2;
}
</script>

@endsection