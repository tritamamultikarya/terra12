@extends('layouts.content')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Laporan Film RT</h1>
            </div>
            <div class="col-sm-6">
            {{-- <ol class="breadcrumb float-sm-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-xl" id="btntambah">
                    <i class="fa fa-plus"> </i> Timesh
                </button>
                <!-- <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">DataTables</li> -->
            </ol> --}}
            </div>
        </div>
    </div><!-- /.container-fluid -->
</section>

<div class="card">
    <div class="card-header">
    <h3 class="card-title">Daftar Laporan Film RT</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <div class="form-inline col-sm-7 mb-2">
            <div class="" style="width:150px;">Dari Tanggal:</div>
            <div class="input-group date" id="tanggal_awal" data-target-input="nearest">
                {!! html()->text('tanggal_awal', '27-'.((date('m')-1)==0? '12': (date('m') < 10 ? (date('m')-1):(date('m')-1))).'-'.((date('m')-1)==0?(date('Y')-1):date('Y')))->class("form-control datetimepicker-input data-target='#tanggal_awal'")->id('tanggal_awal')->placeholder("Dari Tanggal")->data('target', '#tanggal_awal')->data('toggle', 'datetimepicker') !!}
                <div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                </div>
            </div>
        </div>

        <div class="form-inline col-sm-7 mb-2">
            <div class="" style="width:150px;">Sampai Tanggal:</div>
            <div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
                {!! html()->text('tanggal_akhir', '26-'.date('m-Y'))->class("form-control datetimepicker-input data-target='#tanggal_akhir'")->id('tanggal_akhir')->placeholder("Sampai Tanggal")->data('target', '#tanggal_akhir')->data('toggle', 'datetimepicker') !!}
                <div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                </div>
            </div>
        </div>

        <button type="button" class="btn btn-primary mb-3" id="btncari">
            <i class="fas fa-search"></i> Cari
        </button>
        &nbsp;
        <button type="button" class="btn btn-success mb-3" id="btnexportexcel">
            <i class="fas fa-file"></i> Export Excel
        </button>

        <table id="data-table" class="data-table table table-bordered table-striped" style="width: 100%;">
            <thead>
                <tr>
                    <th colspan="3"></th>
                    <th colspan="2" class="text-primary text-center">Film Pendek</th>
                    <th colspan="2" class="text-primary text-center">Film Panjang</th>
                    <th colspan="3" class="text-info text-center">Total</th>
                </tr>
                <tr>
                    <th>ID</th>
                    <th width="5%">No.</th>
                    <th>Nama Personil</th>
                    <th width="10%" class="text-danger">Reshoot</th>
                    <th width="10%" class="text-primary">Produksi</th>
                    {{-- <th width="10%" class="text-primary">Pecentage</th> --}}
                    <th width="10%" class="text-danger">Reshoot</th>
                    <th width="10%" class="text-primary">Produksi</th>

                    <th width="10%" class="text-danger">Total Reshoot</th>
                    <th width="10%" class="text-primary">Total Film</th>
                    <th width="10%" class="text-info">Pecentage</th>
                    <th width="5%">Aksi</th>
                    {{-- <th rowspan="2">Personil</th> --}}
                    {{-- <th>Status</th>
                    <th style="width:5%">Aksi</th> --}}
                </tr>
                    
                {{-- <tr>
                    <th class="text-primary">Ambil</th>
                    <th class="text-primary">Produksi</th>
                    <th class="text-primary">Kembali</th>
                    <th class="text-danger">Reshoot</th>
                    <th class="text-success">Aktual</th>
                    <th class="text-info">Ambil</th>
                    <th class="text-info">Produksi</th>
                    <th class="text-info">Kembali</th>
                    <th class="text-danger">Reshoot</th>
                    <th class="text-success">Aktual</th>
                    
                    <th>Status</th>
                    <th style="width:5%">Aksi</th>
                </tr> --}}
                {{-- <tr>
                    <th colspan="5">Total</th>
                    <th class="text-primary"></th>
                    <th class="text-primary"></th>
                    <th class="text-primary"></th>
                    <th class="text-danger"></th>
                    <th class="text-success"></th>
                    <th class="text-success"></th>
                    <th class="text-success"></th>
                    <th class="text-danger"></th>
                    <th class="text-danger"></th>
                </tr> --}}
            </thead>
            <tbody>
            </tbody>
            <tfoot>
                <th class="text-primary" colspan="3">Total:</th>
                <th class="text-danger"></th>
                <th class="text-primary"></th>
                <th class="text-primary"></th>
                <th class="text-primary"></th>
                <th class="text-danger"></th>
                <th class="text-primary"></th>
                <th class="text-info"></th>
                <th class="text-info"></th>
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

    var groupColumn = 16;

    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        // responsive: true,
        lengthMenu: [500, 1000, 2000],
        columnDefs: [
            // { visible: false, targets: groupColumn },
            // {
            //     className: 'dtr-control',
            //     orderable: false,
            //     target: 1
            // }
        ],
        // ajax: "{{ url('timesheet') }}",
        ajax: {
            "url": "{{ url('laporan-reshoot-produksi') }}",
            "type": "GET",
            "data": function(d){
                d.tanggalawal = $('#tanggal_awal').data('date');
                d.tanggalakhir = $('#tanggal_akhir').data('date');
            }
        },
        columns: [
            {data: 'id', name: 'id', visible: false},
           
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'nama', name: 'nama'},
            {data: 'reshoot_film_pendek', name: 'reshoot_film_pendek', className: 'text-danger'},
            {data: 'produksi_film_pendek', name: 'produksi_film_pendek', render: function(data, type, row){
                if(data==null){
                    return 0;
                }else{
                    return data;
                }
            }},
            // {data: 'nama', name: 'percentage_film_pendek', render: function(data, type, row){
            //     let hasil = ((row.reshoot_film_pendek/row.produksi_film_pendek)*100);
            //         if(isNaN(hasil)){
            //             return " <b class='text-primary'>(0.00%)</b>";
            //         }else{
            //             return " <b class='text-primary'>("+hasil.toFixed(2)+"%)</b>";
            //         }
            //     }
            // },
            {data: 'reshoot_film_panjang', name: 'reshoot_film_panjang', className: 'text-danger'},
            {data: 'produksi_film_panjang', name: 'produksi_film_panjang', render: function(data, type, row){
                if(data==null){
                    return 0;
                }else{
                    return data;
                }
            }},
            {data: 'nama', name: 'percentage_reshoot', render: function(data, type, row){
                let hasil = parseFloat(row.reshoot_film_pendek) + parseFloat(row.reshoot_film_panjang);
                    if(isNaN(hasil)){
                        return " <b class='text-danger'>(0.00%)</b>";
                    }else{
                        return " <b class='text-danger'>"+hasil.toFixed(2)+"</b>";
                    }
                    // return (parseFloat(row.reshoot_film_pendek) + parseFloat(row.reshoot_film_panjang));
                }
            },
            {data: 'nama', name: 'percentage_film', render: function(data, type, row){
                let hasil = parseFloat(row.produksi_film_pendek) + parseFloat(row.produksi_film_panjang);
                    if(isNaN(hasil)){
                        return " <b class='text-primary'>(0.00%)</b>";
                    }else{
                        return " <b class='text-primary'>"+hasil.toFixed(2)+"</b>";
                    }
                }
            },
            {data: 'nama', name: 'percentage_total', render: function(data, type, row){
                let hasil = (parseFloat(row.reshoot_film_pendek) + parseFloat(row.reshoot_film_panjang)) / (parseFloat(row.produksi_film_pendek) + parseFloat(row.produksi_film_panjang)) * 100;
                    if(isNaN(hasil)){
                        return " <b class='text-info'>(0.00%)</b>";
                    }else{
                        return " <b class='text-info'>("+hasil.toFixed(2)+"%)</b>";
                    }
                }
            },
            {data: 'action', name: 'action', orderable: false, searchable: false},
            // {data: 'personiltimesheet', name: 'personiltimesheet', render: function(data, type, row){
            //     let personil = "";
            //         for (let index = 0; index < data.length; index++) {
            //             personil = personil+"<li>"+data[index].personil.nama+"</li>";
                        
            //         }

            //         return personil;
            //     }
            // },
            
        ],
        // rowGroup: {
        //   endRender: function ( rows, group ) {
        //     var filteredData = $('.data-table').DataTable()
        //       .rows()
        //       .data()
        //       .filter( function ( data, index ) {
        //         return data[2] == group ? true : false;
        //       } )
        //       .pluck(6)
        //       .sum();
        //     return group +' ('+rows.count()+' rows on page, $' + filteredData + ' salary total all pages)';
        // },
        //     dataSrc: 2,
        // },
        // drawCallback: function (settings) {
        //     var api = this.api();
        //     var rows = api.rows({ page: 'current' }).nodes();
        //     var last = null;
    
        //     api.column(groupColumn, { page: 'current' })
        //         .data()
        //         .each(function (group, i) {
        //             if (last !== group) {
        //                 $(rows)
        //                     .eq(i)
        //                     .before(
        //                         '<tr class="group bg-dark"><td colspan="15"><b>Tanggal: ' +
        //                             moment(group).format("DD-MM-YYYY") +
        //                             '</b></td></tr>'
        //                     );
    
        //                 last = group;
        //             }
        //         });
        // },
        footerCallback: function ( row, data, start, end, display ) {
            var api = this.api(), data; 
            var intVal = function ( i ) { return typeof i === 'string' ? i.replace(/[\$,]/g, '')*1 : typeof i === 'number' ? i : 0; }; 
            // Total over all pages
             let datafilmreshotpendek = api.column( 3 ).data(); 
             let totalfilmreshotpendek = datafilmreshotpendek.length ? datafilmreshotpendek.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0; 

             datafilmreshotpanjang = api.column( 5 ).data(); 
             totalfilmreshotpanjang = datafilmreshotpanjang.length ? datafilmreshotpanjang.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0;
             
             totaldatafilmreshot = api.column( 7 ).data(); 
             totalfilmreshot = totaldatafilmreshot.length ? totaldatafilmreshot.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0;



             datafilmpendekproduksi = api.column( 4 ).data(); 
             totalfilmpendekproduksi = datafilmpendekproduksi.length ? datafilmpendekproduksi.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0; 

             datafilmpanjangproduksi = api.column( 6 ).data(); 
             totalfilmpanjangproduksi = datafilmpanjangproduksi.length ? datafilmpanjangproduksi.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0; 

             totaldatafilproduksi = api.column( 8 ).data(); 
             totalfilmproduksi = totaldatafilproduksi.length ? totaldatafilproduksi.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0; 

            //  datafilmpanjangrs = api.column( 14 ).data(); 
            //  totalfilmpanjangrs = datafilmpanjangrs.length ? datafilmpanjangrs.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0;
             // Total over this page 
            //  data = api.column( 7, { page: 'current'} ).data(); 
            //  pageTotal = data.length ? data.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0; 
             // Update footer
            $( api.column(4).footer() ).html( totalfilmpendekproduksi.toFixed(1));
            $( api.column(6).footer() ).html( totalfilmpanjangproduksi.toFixed(1) );
            $( api.column(8).footer() ).html( (totalfilmpendekproduksi + totalfilmpanjangproduksi).toFixed(1) );

            $( api.column(3).footer() ).html( totalfilmreshotpendek.toFixed(1) );
            $( api.column(5).footer() ).html( totalfilmreshotpanjang.toFixed(1) );
            $( api.column(7).footer() ).html( (totalfilmreshotpendek + totalfilmreshotpanjang).toFixed(1) );

            $( api.column(9).footer() ).html( (((totalfilmreshotpendek + totalfilmreshotpanjang) / (totalfilmpendekproduksi + totalfilmpanjangproduksi)) * 100).toFixed(2)+"%" );
        },
        order: [[3, 'desc'], [6, 'desc']]
    });

    // function format(data) {
    //     // let personil = "<b><u>Personil</u></b><br>";
    //     let personil = "<table><tr><td><b>Personil</b></td><td><b>Reshoot Film Pendek</b></td><td><b>Reshoot Film Panjang</b></td></tr>";
    //     for (let index = 0; index < data.personiltimesheet.length; index++) {
    //         personil = personil+"<tr><td>"+data.personiltimesheet[index].personil.nama+"</td><td class='text-danger'>"+data.personiltimesheet[index].reshoot_film_pendek+"</td><td class='text-danger'>"+data.personiltimesheet[index].reshoot_film_panjang+"</td></tr>";
            
    //     }

    //     personil = personil+"</table>"

    //     personil=personil+'<br><a href="javascript:void(0)" data-toggle="modal" data-id="'+data.id+'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-info btn-sm editData">Approve</a>';

    //     return personil;
    // }
    

    // table.on('click', 'td.dt-control', function (e) {
    //     let tr = e.target.closest('tr');
    //     let row = table.row(tr);
    
    //     if (row.child.isShown()) {
    //         // This row is already open - close it
    //         row.child.hide();
    //     }
    //     else {
    //         // Open this row
    //         row.child(format(row.data())).show();
    //     }
    // });

    $('#btncari').click(function () {
        table.ajax.reload();
    });
     
    $('#btntambah').click(function () {
        clearMessage();
        $('.modal-title').html("Tambah Tipe Pekerja");
        $('.modal-body').load('tipepekerja/create');
    });
    
    $('#btnsimpan').click(function (e) {
        e.preventDefault();
        $("#btnsimpan").html('Mengirim');
        let id = $('#id').val();

        url = "{{ url('laporan-film/update') }}";
    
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
                        table.draw(false);
                        
                    }else{
                        showMessage(data.pesan, "error");
                    }
                }else{
                    if(data.success){
                        showMessage(data.pesan, "success");
                        $('#modal-xl').modal('hide');
                        table.draw(false);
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
        $.get("{{ url('laporan-film') }}" +'/' + id +'/edit', function (data) {
            $('.modal-title').html("Laporan Film# "+id);
            $('.modal-body').load("{{ url('laporan-film/create') }}", function(){
                $('#id').val(id);
                $('#aktual_film_pendek').val(data.aktual_film_pendek);
                $('#aktual_film_panjang').val(data.aktual_film_panjang);
            });
        });
    });
    
    $('body').on('click', '.detailData', function () {
        let id = $(this).data('id');
        $('.modal-body').html('');
        $('.modal-title').html("Detail Data# "+id);
        $('.modal-body').load("{{ url('laporan-reshoot-produksi') }}/show",{id:id, tanggalawal: $('#tanggal_awal').data('date'), tanggalakhir:$('#tanggal_akhir').data('date')}, function () {
            $('#id').val(id);
            $('#tanggalawal').val($('#tanggal_awal').data('date'));
            $('#tanggalakhir').val($('#tanggal_akhir').data('date'));
        });
        $('#btnsimpan').hide();
    });

    $('body').on('click', '.deleteData', function () {
      
        var id = $(this).data("id");
        let conf = confirm("Apakah Anda ingin menghapus data ini?");
        
        if(conf){
            $.ajax({
                type: "GET",
                url: "{{ url('tipepekerja') }}"+'/'+id+"/destroy",
                success: function (data) {
                    $('#modal-xl').modal('hide');
                    table.draw(false);
                },
                error: function (data) {
                    console.log('Error:', data);
                }
            });
        }
        
    });

    $('#btnexportexcel').click(function (e) {
        let tanggalawal = $('#tanggal_awal').data('date');
        let tanggalakhir = $('#tanggal_akhir').data('date');

        window.open(
            "{{ url('laporan-reshoot-produksi/laporan') }}/"+tanggalawal+"/"+tanggalakhir,
            '_blank' // <- This is what makes it open in a new window.
        );
    });
     
  });
</script>

@endsection