@extends('layouts.content')

@section('content')
<script>
     var table;
</script>

<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Tracking Project</h1>
            </div>
            <div class="col-sm-6">
            {{-- <ol class="breadcrumb float-sm-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-xl" id="btntambah">
                    <i class="fa fa-plus"> </i> Tambah Invoice
                </button>
            </ol>  --}}
            </div>
        </div>
    </div><!-- /.container-fluid -->
</section>

<div class="card">
    <div class="card-header">
    <h3 class="card-title">Daftar Invoice</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <div class="form-inline col-sm-7 mb-2">
            <div class="" style="width:150px;">Pencarian:</div>
            <div class="input-group date" data-target-input="nearest">
            {!! html()->select('pencarian')
                ->options(["sedang berlangsung" => "Sedang Berlangsung", "dokumen_complete"=>"Dokumen Complete", "telat" => "Jatuh Tempo", "belum_bayar" => "Invoice Dikirim", "lunas" => "Lunas"])
                ->placeholder("Semua")
                ->class('form-control custom-select style="width: 300px;"')
                ->id('pencarian') !!}
            {{-- {!! html()->select('pencarian', ["telat" => "Jatuh Tempo", "belum_bayar" => "Belum Bayar", "lunas" => "Lunas"], null, ['placeholder' => 'Semua', 'class' => 'form-control custom-select', 'id'=>'pencarian']) !!} --}}
            </div>
        </div>

        <div class="form-inline col-sm-7 mb-2">
            <div class="" style="width:150px;">Dari Tanggal:</div>
            <div class="input-group date" id="tanggal_awal" data-target-input="nearest">
                {!! html()->text('tanggal_awal', '01-'.date('m-Y'))->class("form-control datetimepicker-input data-target='#tanggal_awal'")->id('tanggal_awal')->placeholder("Dari Tanggal")->data('target', '#tanggal_awal')->data('toggle', 'datetimepicker') !!}
                <div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                </div>
            </div>
        </div>

        <div class="form-inline col-sm-7 mb-2">
            <div class="" style="width:150px;">Sampai Tanggal:</div>
            <div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
                {!! html()->text('tanggal_akhir', date('d-m-Y'))->class("form-control datetimepicker-input data-target='#tanggal_akhir'")->id('tanggal_akhir')->placeholder("Sampai Tanggal")->data('target', '#tanggal_akhir')->data('toggle', 'datetimepicker') !!}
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

        <table id="data-table" class="data-table table table-bordered table-striped" style="width: 100%; font-size:10pt;">
            <thead>
                <tr>
                    <th>ID</th>
                    {{-- <th width="3%"></th> --}}
                    <th style="width: 15%;">Nomor Invoice</th>
                    <th style="width: 15%;">Nomor PO</th>
                    <th>Client</th>
                    <th>Pekerjaan</th>
                    <th style="width: 8%;">Harga Project</th>
                    <th style="width: 8%;">Tanggal Pekerjaan</th>
                    <th style="width: 8%;">Tanggal Invoice</th>
                    <th style="width: 8%;">Tanggal Kadaluarsa</th>
                    <th style="width: 5%;">Jatuh Tempo</th>
                    <th style="width: 8%;">Tanggal Pelunasan</th>
                    <th style="width: 6%;">Status</th>
                    <th style="width:5%">Aksi</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
            <tfoot>
                <tr>
                    <th></th>
                    
                    <th colspan="4">Total:</th>
                    {{-- <th></th>
                    <th></th>
                    <th></th> --}}
                    <th></th>
                    <th colspan="7"></th>
                    {{-- <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th> --}}
                </tr>
            </tfoot>
        </table>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->

<script type="text/javascript">
  $(function () {
    var personil = "<b><u>Personil</u></b><br>";
     
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#pencarian').select2();

    $('#tanggal_awal').datetimepicker({
        format: 'DD-MM-YYYY'
    });

    $('#tanggal_akhir').datetimepicker({
        format: 'DD-MM-YYYY'
    });

    var formMessages = $('#form-messages');

    table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        // responsive: true,
        lengthMenu: [100, 200, 500],
        // ajax: "{{ url('tracking') }}",
        ajax: {
            "url": "{{ url('tracking') }}",
            "type": "GET",
            "data": function(d){
                d.pencarian = $('#pencarian').val();
                d.tanggalawal = $('#tanggal_awal').data('date');
                d.tanggalakhir = $('#tanggal_akhir').data('date');
            }
        },
        columns: [
            {data: 'id', name: 'id', visible: false},
            // {
            //     className: 'dt-control',
            //     orderable: false,
            //     data: null,
            //     defaultContent: ''
            // },
            {data: 'nomor', name: 'nomor', render: function(data, type, row){
                    if(data!=null){
                        return data;
                    }else{
                        return "<b>-</b>";
                    }
                }
            },
            {data: 'no_po', name: 'no_po', render: function(data, type, row){
                    if(data!=null){
                        return data;
                    }else{
                        return "<b>-</b>";
                    }
                }
            },
            {data: 'nama_perusahaan', name: 'nama_perusahaan'},
            {data: 'pekerjaan', name: 'pekerjaan', render: function(data, type, row){
                    return data.toUpperCase();
                }
            },
            {data: 'nominal', name: 'nominal', className: "text-right", render: function(data, type, row){
                    if(data!=null){
                        return "<b>"+addCommas(data)+"</b>";
                    }else{
                        return "<b>-</b>";
                    }    
                
                }
            },
            {data: 'rentang_waktu_awal', name: 'rentang_waktu_awal', render: function(data, type, row){
                    if(data!=null){
                        return moment(data).format("DD-MM-YYYY");
                    }else{
                        return "<b>-</b>";
                    }
                }
            },
            {data: 'tanggal_buat', name: 'tanggal_buat', render: function(data, type, row){
                    if(data!=null){
                        return moment(data).format("DD-MM-YYYY");
                    }else{
                        return "<b>-</b>";
                    }
                }
            },
            {data: 'tanggal_kadaluarsa', name: 'tanggal_kadaluarsa', render: function(data, type, row){
                    if(row.jumlah_hari>0 && row.status!='lunas'){
                        return '<span class="text-danger"><b>'+moment(data).format("DD-MM-YYYY")+'</b></span>';
                    }else{
                        if(data!=null){
                            return moment(data).format("DD-MM-YYYY");
                        }else{
                            return "<b>-</b>";
                        }
                        
                    }
                }
            },
            {data: 'jumlah_hari', name: 'jumlah_hari', className: "text-right", render: function(data, type, row){
                    if(data>0 && row.status!='lunas'){
                        return '<span class="text-danger"><b>'+data+' Hari</b></span>';
                    }else{
                        return "<b>-</b>";
                    }
                }
            },
            {data: 'tanggal_pelunasan', name: 'tanggal_pelunasan', render: function(data, type, row){
                    if(data!=null){
                        return '<span class="text-success"><b>'+moment(data).format("DD-MM-YYYY")+'</b></span>';
                    }else{
                        return "<b>-</b>";
                    }
                }
            },
            {data: 'status', name: 'status', render: function(data, type, row){
                    if(data=="sedang berlangsung"){
                        return '<span class="badge badge-dark p-2">Sedang Berlangsung</span>';
                    }else if(data=="pending"){
                        return '<span class="badge badge-warning p-2">Pending</span>';
                    }else if(data=="dokumen_diproses"){
                        return '<span class="badge badge-warning p-2">Dokumen Diproses</span>';
                    }else if(data=="dokumen_complete"){
                        return '<span class="badge badge-primary p-2">Dokumen Complete</span>';
                    }else if(data=="invoice_dicetak"){
                        return '<span class="badge badge-secondary p-2">Invoice Dicetak</span>';
                    }else if(data=="invoice_dibuat"){
                        return '<span class="badge badge-warning p-2">Invoice Dibuat</span>';
                    }else if(data=="invoice_dikirim"){
                        return '<span class="badge badge-warning p-2">Invoice Dikirim</span>';
                    }else if(data=="lunas"){
                        return '<span class="badge badge-success p-2">Lunas</span>';
                    }
                }
            },
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        // columnDefs: [
        //     {
        //         targets: [6],
        //         render: $.fn.dataTable.render.number('.', ',', 0, '')
        //     }
        // ],
        footerCallback: function( tfoot, data, start, end, display ) {
            var api = this.api(), data; 
            var intVal = function ( i ) { return typeof i === 'string' ? i.replace(/[\$,]/g, '')*1 : typeof i === 'number' ? i : 0; }; 
            // Total over all pages
             dataharga = api.column( 4 ).data(); 
             totalharga = dataharga.length ? dataharga.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0; 

            $(api.column(4).footer()).html(addCommas(totalharga));
        },
        // initComplete: function(settings, json) {
        //     // calculate the sum when table is first created:
        //     doSum();
        // },
        order: [[0, 'asc']]
    });

    // $('.data-table').on( 'draw.dt', function () {
    //     // re-calculate the sum whenever the table is re-displayed:
    //     doSum();
    // } );

    $('#btncari').click(function () {
        table.ajax.reload();
    });

    $('#btnexportexcel').click(function (e) {
        let tanggalawal = $('#tanggal_awal').data('date');
        let tanggalakhir = $('#tanggal_akhir').data('date');
        let pencarian = $('#pencarian').val() !=""? $('#pencarian').val() : 'semua';

        window.open(
            "{{ url('tracking/laporan') }}/"+tanggalawal+"/"+tanggalakhir+"/"+pencarian,
            '_blank' // <- This is what makes it open in a new window.
        );
    });
    
    $('body').on('click', '.detailData', function () {
        clearMessage();
        let id = $(this).data('id');
        let client = $(this).data('client');
        $('.modal-body').html('');
        $('.modal-title').html("Tracking Project # <b>"+client+"</b>");
        $('.modal-body').load("{{ url('tracking') }}/"+id+"/show", function() {
            $('#id').val(id);
        });
        $('#btnsimpan').hide();
    });

    function format(data) {
        
        
        // for (let index = 0; index < data.personiltimesheet.length; index++) {
        //     personil = personil+"<tr><td>"+data.personiltimesheet[index].personil.nama+"</td><td class='text-danger'>"+data.personiltimesheet[index].reshoot_film_pendek+"</td><td class='text-danger'>"+data.personiltimesheet[index].reshoot_film_panjang+"</td></tr>";
            
        // }

        // personil = personil+"</table>"

        // personil=personil+'<br><a href="javascript:void(0)" data-toggle="modal" data-id="'+data.id+'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-info btn-sm editData">Approve</a>';
        // console.log(data);
        // $.ajax({
        //             data: {id:data.idprojectp},
        //             url: "{{ url('tracking') }}/"+data.idprojectp+"/edit",
        //             type: "GET",
        //             dataType: 'json',
        //             success: function (datas) {
        //                 personil = personil+"<table><tr><td><b>Status</b></td><td><b>PIC</b></td><td><b>Tanggal</b></td><td><b>Keterangan</b></td></tr>";
                            
        //             },
        //             error: function (err) {
                        
        //             }
        //         });

        // sleep(2000);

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

    function sleep(milliseconds) {
        var start = new Date().getTime();
        for (var i = 0; i < 1e7; i++) {
            if ((new Date().getTime() - start) > milliseconds){
            break;
            }
        }
    }

    function doSum() {
        // get the DataTables API object:
        var tablesum = $('.data-table').DataTable();
        // set up the initial (unsummed) data array for the footer row:
        var totals = ['','Total',0,0,0,0,0,0,0,''];
        // iterate all rows - use table.rows( {search: 'applied'} ).data()
        // if you want to sum only filtered (visible) rows:
        totals = tablesum.rows( ).data()
        // sum the amounts:
        .reduce( function ( sum, record ) {
            for (let i = 2; i <= tablesum.rows( ); i++) {
            sum[i] = sum[i] + numberFromString(record[i]);
            } 
            return sum;
        }, totals ); 
        // place the sum in the relevant footer cell:
        for (let i = 1; i <= 8; i++) {
            var column = tablesum.column( i );
            $( column.footer() ).html( formatNumber(totals[i]) );
        }
    }

    function numberFromString(s) {
        return typeof s === 'string' ?
        s.replace(/[\$,]/g, '') * 1 :
        typeof s === 'number' ?
        s : 0;
    }

    function formatNumber(n) {
        return n.toLocaleString(); // or whatever you prefer here
    }
     
  });
</script>

@endsection