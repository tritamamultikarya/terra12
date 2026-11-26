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

        <table id="data-table" class="data-table table table-bordered table-striped" style="width: 100%; font-size:10pt;">
            <thead>
                <tr>
                    <th rowspan="2">ID</th>
                    <th rowspan="2" width="3%"></th>
                    <th rowspan="2" width="5%">No.</th>
                    <th rowspan="2">Klien</th>
                    <th rowspan="2">Project</th>
                    <th rowspan="2">Lokasi</th>
                    <th colspan="5" align="center" class="text-primary">Film Pendek (4x10")</th>
                    <th colspan="5" align="center" class="text-info">Film Panjang (4x15")</th>
                    <th rowspan="2">Tanggal</th>
                    {{-- <th rowspan="2">Personil</th> --}}
                    {{-- <th>Status</th>
                    <th style="width:5%">Aksi</th> --}}
                </tr>
                <tr>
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
                    
                    {{-- <th>Status</th>
                    <th style="width:5%">Aksi</th> --}}
                </tr>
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
                <tr>
                    <th colspan="6">Total Keseluruhan:</th>
                    <th class="text-primary"></th>
                    <th class="text-primary"></th>
                    <th class="text-primary"></th>
                    <th class="text-danger"></th>
                    <th class="text-success"></th>
                    <th class="text-info"></th>
                    <th class="text-info"></th>
                    <th class="text-info"></th>
                    <th class="text-danger"></th>
                    <th class="text-success"></th>
                    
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
            { visible: false, targets: groupColumn },
            // {
            //     className: 'dtr-control',
            //     orderable: false,
            //     target: 1
            // }
        ],
        // ajax: "{{ url('timesheet') }}",
        ajax: {
            "url": "{{ url('laporan-film') }}",
            "type": "GET",
            "data": function(d){
                d.tanggalawal = $('#tanggal_awal').data('date');
                d.tanggalakhir = $('#tanggal_akhir').data('date');
            }
        },
        columns: [
            {data: 'id', name: 'id', visible: false},
            {
                className: 'dt-control',
                orderable: false,
                data: null,
                defaultContent: ''
            },
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'client.0.nama_perusahaan', name: 'client.0.nama_perusahaan'},
            {data: 'nama_project', name: 'nama_project'},
            {data: 'lokasi', name: 'lokasi'},
            {data: 'ambil_film_pendek', name: 'ambil_film_pendek', render: function(data, type, row){
                    return '<b class="text-primary">'+data+'</b>';
                }
            },
            {data: 'produksi_film_pendek', name: 'produksi_film_pendek', render: function(data, type, row){
                    return '<b class="text-primary">'+data+'</b>';
                }
            },
            {data: 'kembali_film_pendek', name: 'kembali_film_pendek', render: function(data, type, row){
                    return '<b class="text-primary">'+data+'</b>';
                }
            },
            {data: 'gagal_film_pendek', name: 'gagal_film_pendek', render: function(data, type, row){
                    if(data!=null){
                        return '<b class="text-danger">'+data+'</b>';
                    }else{
                        return '<b class="text-danger">0</b>';
                    }
                    
                }
            },
            {data: 'aktual_film_pendek', name: 'aktual_film_pendek', render: function(data, type, row){
                    if(data!=null){
                        return '<b class="text-success">'+data+'</b>';
                    }else{
                        return '<b class="text-success">0</b>';
                    }
                    
                }
            },
            {data: 'ambil_film_panjang', name: 'ambil_film_panjang', render: function(data, type, row){
                    return '<b class="text-info">'+data+'</b>';
                }
            },
            {data: 'produksi_film_panjang', name: 'produksi_film_panjang', render: function(data, type, row){
                    return '<b class="text-info">'+data+'</b>';
                }
            },
            {data: 'kembali_film_panjang', name: 'kembali_film_panjang', render: function(data, type, row){
                    return '<b class="text-info">'+data+'</b>';
                }
            },
            {data: 'gagal_film_panjang', name: 'gagal_film_panjang', render: function(data, type, row){
                    if(data!=null){
                        return '<b class="text-danger">'+data+'</b>';
                    }else{
                        return '<b class="text-danger">0</b>';
                    }
                }
            },
            {data: 'aktual_film_panjang', name: 'aktual_film_panjang', render: function(data, type, row){
                    if(data!=null){
                        return '<b class="text-success">'+data+'</b>';
                    }else{
                        return '<b class="text-success">0</b>';
                    }
                }
            },
            {data: 'tanggal', name: 'tanggal', render: function(data, type, row){
                    return moment(data).format("DD-MM-YYYY");
                }
            },
            // {data: 'personiltimesheet', name: 'personiltimesheet', render: function(data, type, row){
            //     let personil = "";
            //         for (let index = 0; index < data.length; index++) {
            //             personil = personil+"<li>"+data[index].personil.nama+"</li>";
                        
            //         }

            //         return personil;
            //     }
            // },
            
        ],
        rowGroup: {
          endRender: function ( rows, group ) {
            var filteredData = $('.data-table').DataTable()
              .rows()
              .data()
              .filter( function ( data, index ) {
                return data[2] == group ? true : false;
              } )
              .pluck(6)
              .sum();
            return group +' ('+rows.count()+' rows on page, $' + filteredData + ' salary total all pages)';
        },
            dataSrc: 2,
        },
        drawCallback: function (settings) {
            var api = this.api();
            var rows = api.rows({ page: 'current' }).nodes();
            var last = null;
    
            api.column(groupColumn, { page: 'current' })
                .data()
                .each(function (group, i) {
                    if (last !== group) {
                        $(rows)
                            .eq(i)
                            .before(
                                '<tr class="group bg-dark"><td colspan="15"><b>Tanggal: ' +
                                    moment(group).format("DD-MM-YYYY") +
                                    '</b></td></tr>'
                            );
    
                        last = group;
                    }
                });
        },
        footerCallback: function ( row, data, start, end, display ) {
            var api = this.api(), data; 
            var intVal = function ( i ) { return typeof i === 'string' ? i.replace(/[\$,]/g, '')*1 : typeof i === 'number' ? i : 0; }; 
            // Total over all pages
             dataambilfilmpendek = api.column( 6 ).data(); 
             totalambilfilmpendek = dataambilfilmpendek.length ? dataambilfilmpendek.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0; 

             dataproduksifilmpendek = api.column( 7 ).data(); 
             totalproduksifilmpendek = dataproduksifilmpendek.length ? dataproduksifilmpendek.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0; 

             datakembalifilmpendek = api.column( 8 ).data();
             totalkembalifilmpendek = datakembalifilmpendek.length ? datakembalifilmpendek.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0;

             datafilmpendekrs = api.column( 9 ).data(); 
             totalfilmpendekrs = datafilmpendekrs.length ? datafilmpendekrs.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0; 

             dataaktualfilmpendek = api.column( 10 ).data();
             totalaktualfilmpendek = dataaktualfilmpendek.length ? dataaktualfilmpendek.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0;

             
             dataambilfilmpanjang = api.column( 11 ).data(); 
             totalambilfilmpanjang = dataambilfilmpanjang.length ? dataambilfilmpanjang.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0;

             dataproduksifilmpanjang = api.column( 12 ).data(); 
             totalproduksifilmpanjang = dataproduksifilmpanjang.length ? dataproduksifilmpanjang.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0;

             datakembalifilmpanjang = api.column( 13 ).data(); 
             totalkembaliproduksifilmpanjang = datakembalifilmpanjang.length ? datakembalifilmpanjang.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0;

             datafilmpanjangrs = api.column( 14 ).data(); 
             totalfilmpanjangrs = datafilmpanjangrs.length ? datafilmpanjangrs.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0;

             dataaktualfilmpanjang = api.column( 15 ).data(); 
             totalaktualfilmpanjang = dataaktualfilmpanjang.length ? dataaktualfilmpanjang.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0;
             // Total over this page 
            //  data = api.column( 7, { page: 'current'} ).data(); 
            //  pageTotal = data.length ? data.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0; 
             // Update footer
            $( api.column(6).footer() ).html( addCommas(totalambilfilmpendek) );
            $( api.column(7).footer() ).html( addCommas(totalproduksifilmpendek) );
            $( api.column(8).footer() ).html( addCommas(totalkembalifilmpendek) );
            $( api.column(9).footer() ).html( addCommas(totalfilmpendekrs) );
            $( api.column(10).footer() ).html( addCommas(totalaktualfilmpendek) );

            $( api.column(11).footer() ).html( addCommas(totalambilfilmpanjang) );
            $( api.column(12).footer() ).html( addCommas(totalproduksifilmpanjang) );
            $( api.column(13).footer() ).html( addCommas(totalkembaliproduksifilmpanjang) );
            $( api.column(14).footer() ).html( addCommas(totalfilmpanjangrs) );
            $( api.column(15).footer() ).html( addCommas(totalaktualfilmpanjang) );
        },
        order: [[groupColumn, 'desc']]
    });

    function format(data) {
        // let personil = "<b><u>Personil</u></b><br>";
        let personil = "<table><tr><td><b>Personil</b></td><td><b>Reshoot Film Pendek</b></td><td><b>Reshoot Film Panjang</b></td></tr>";
        for (let index = 0; index < data.personiltimesheet.length; index++) {
            personil = personil+"<tr><td>"+data.personiltimesheet[index].personil.nama+"</td><td class='text-danger'>"+data.personiltimesheet[index].reshoot_film_pendek+"</td><td class='text-danger'>"+data.personiltimesheet[index].reshoot_film_panjang+"</td></tr>";
            
        }

        personil = personil+"</table>"

        personil=personil+'<br><a href="javascript:void(0)" data-toggle="modal" data-id="'+data.id+'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-info btn-sm editData">Approve</a>';

        return personil;
    }
    

    table.on('click', 'td.dt-control', function (e) {
        let tr = e.target.closest('tr');
        let row = table.row(tr);
    
        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
        }
        else {
            // Open this row
            row.child(format(row.data())).show();
        }
    });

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
        $('.modal-title').html("Detail Timesheet# "+id);
        $('.modal-body').load("{{ url('timesheet') }}/"+id+"/show", function () {
            $('#id').val(id);
        });
        $('#btnsimpan').text("Setuju");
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
     
  });
</script>

@endsection