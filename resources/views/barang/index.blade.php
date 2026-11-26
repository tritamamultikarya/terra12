@extends('layouts.content')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Barang</h1>
            </div>
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-xl" id="btntambah">
                    <i class="fa fa-plus"> </i> Tambah Barang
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
    <h3 class="card-title">Daftar Barang</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
    <table id="data-table" class="data-table table table-bordered table-striped">
        <thead>
            <tr>
            <th>ID</th>
            <th>Nama Barang</th>
            <th>Kategori Barang</th>
            <th>No. Seri</th>
            <th>Jumlah Stok</th>
            <th>Sisa Stok</th>
            <th>Satuan</th>
            <th>Habis Pakai</th>
            <th>Notif</th>
            <th>Keterangan</th>
            <th style="{{ Session::get('role')=="Manager Operasional" ? 'width:5%' : 'width:15%' }}">Aksi</th>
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
        responsive: true,
        lengthMenu: [100, 200, 500],
        ajax: "{{ url('barang') }}",
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'nama_barang', name: 'nama_barang'},
            {data: 'kategoribarang.0.nama_kategori', name: 'kategoribarang.0.nama_kategori', render: function(data, type, row){
                    if(data==null){
                        return "";
                    }else{
                        return data;
                    }
                    
                }
            },
            {data: 'no_seri', name: 'no_seri'},
            {data: 'stok_barang', name: 'stok_barang', className: "text-right"},
            {data: 'stok', name: 'stok', className: "text-right"},
            {data: 'satuan.0.nama', name: 'satuan.0.nama'},
            {data: 'habis_pakai', name: 'habis_pakai', render: function(data, type, row){
                    if(data==true){
                        return "Ya";
                    }else{
                        return "Tidak";
                    }
                    
                }
            },
            {data: 'tanggal_kalibrasi', name: '', render: function(data, type, row){
                    let hari = getDaysDifference(new Date(row.tanggal_kalibrasi), new Date(row.expired_kalibrasi));
                    if(isNaN(hari)){
                        return '<span class="badge badge-info p-2">Tanggal Belum Ditetapkan</span>';
                    }else{
                        if(hari <= 60){
                            return '<span class="badge badge-warning p-2">Segera Kalibrasi</span>';
                        }else if(hari <= 30){
                            return '<span class="badge badge-danger p-2">Segera Kalibrasi</span>';
                        }else if(hari <=0){
                            return '<span class="badge badge-danger p-2">Expired</span>';
                        }else{
                            return '<span class="badge badge-success p-2">Aman</span>';
                        }
                    }
                }
            },
            {data: 'keterangan', name: 'keterangan'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        columnDefs: [
            {
                targets: [2],
                render: $.fn.dataTable.render.number('.', ',', 0, '')
            }
        ],
    });
     
    $('#btntambah').click(function () {
        $('.modal-body').html("");
        clearMessage();
        $('.modal-title').html("Tambah Barang");
        $('.modal-body').load("{{ url('barang') }}/create", function(){
            $("#satuan").select2();
            $("#kategori_barang").select2();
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
        let url = "{{ url('barang/store') }}";
        if(id!=""){
            url = "{{ url('barang/update') }}";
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
                        $('#nama_barang').val("");
                        $('#jenis').val("");
                        $('#deskripsi').val("");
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
        $.get("{{ url('barang') }}" +'/' + id +'/edit', function (data) {
            $('.modal-title').html("Edit Barang# "+id);
            $('.modal-body').load("{{ url('barang') }}/create", function(){
                $('#id').val(data[0].id);
                $('#nama_barang').val(data[0].nama_barang);
                $('#kategori_barang').val(data[0].idkategoribarang);
                $('#no_seri').val(data[0].no_seri);
                $('#stok_barang').val(data[0].stok_barang);
                $('#jenis').val(data[0].habis_pakai);
                $('#satuan').val(data[0].idsatuan);
                $('#keterangan').val(data[0].keterangan);
                $('#tanggal_kalibrasi').val(data[0].tanggal_kalibrasi);
                $('#expired_kalibrasi').val(data[0].expired_kalibrasi);
            });
        })
    });

    $('body').on('click', '.detailData', function () {
        $('.modal-body').html("");
        let id = $(this).data('id');
        $('.modal-title').html("Detail Barang# "+id);
        $('.modal-body').load("{{ url('barang') }}/"+id+"/show", function () {
            $('#idbarang').val(id);
            
        });
        $('#btnsimpan').hide();
    });

    $('body').on('click', '.deleteData', function () {
      
        var id = $(this).data("id");
        let conf = confirm("Apakah Anda ingin menghapus data ini?");
        
        if(conf){
            $.ajax({
                type: "GET",
                url: "{{ url('barang') }}"+'/'+id+"/destroy",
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

function getDaysDifference(date1, date2) {
  const timeDiff = date2.getTime() - date1.getTime();
  const daysDiff = Math.round(timeDiff / (1000 * 60 * 60 * 24));
  return daysDiff;
}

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