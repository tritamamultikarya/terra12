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
                <h1>Invoice</h1>
            </div>
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-xl" id="btntambah">
                    <i class="fa fa-plus"> </i> Tambah Invoice
                </button>&nbsp;
                <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#modal-xl2" id="btntambahlangsung">
                    <i class="fa fa-plus"> </i> Invoice Langsung
                </button>&nbsp;
                <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modal-xl2" data-backdrop="static" data-keyboard="false" id="btnbuatinvoice">
                    <i class="fa fa-plus"> </i> Buat Invoice
                </button>
                {{-- <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">DataTables</li> --}}
            </ol> 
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
        {{-- <div id="alertmodal">
        </div> --}}

        <div class="form-inline col-sm-7 mb-2">
            <div class="" style="width:150px;">Pencarian:</div>
            <div class="input-group date" data-target-input="nearest">
            {!! html()->select('pencarian')
                ->options(["telat" => "Jatuh Tempo", "invoice_dikirim" => "Invoice Dikirim", "lunas" => "Lunas"])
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

        <table id="data-table" class="data-table table table-bordered table-striped display" style="font-size:10pt;" width="100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>No</th>
                    <th>No. Invoice</th>
                    <th>No. PO</th>
                    {{-- <th>Kwitansi Number</th> --}}
                    <th>Client</th>
                    <th>Pekerjaan</th>
                    <th style="width: 13%;">Harga Project</th>
                    <th style="width: 8%;">Tanggal Buat</th>
                    <th style="width: 8%;">Tanggal Kadaluarsa</th>
                    <th style="width: 5%;">Jatuh Tempo</th>
                    <th style="width: 8%;">Tanggal Pelunasan</th>
                    <th style="width: 6%;">Status</th>
                    <th style="width: 11%">Aksi</th>
                </tr>
                <tr>
                    <th></th>
                    <th colspan="5">Total:</th>
                    <th id="totalhargahead" style="text-align: right;"></th>
                    <th colspan="6"></th>
                </tr>
            </thead>
            <tbody>
            </tbody>
            <tfoot>
                <tr>
                    <th></th>
                    <th colspan="5">Total:</th>
                    <th></th>
                    <th colspan="6"></th>
                </tr>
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
        autoWidth: false,
        orderCellsTop: true,
        lengthMenu: [100, 200, 500],
        ajax: {
            "url": "{{ url('invoice') }}",
            "type": "GET",
            "data": function(d){
                d.pencarian = $('#pencarian').val();
                d.tanggalawal = $('#tanggal_awal').data('date');
                d.tanggalakhir = $('#tanggal_akhir').data('date');
            }
        },
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'nomor', name: 'nomor'},
            {data: 'no_po', name: 'no_po'},
            // {data: 'kwitansi_number', name: 'kwitansi_number'},
            {data: 'nama_perusahaan', name: 'nama_perusahaan'},
            {data: 'pekerjaan', name: 'pekerjaan', className: "text-uppercase"},
            {data: 'nominal', name: 'nominal', className: "text-right font-weight-bold"},
            {data: 'tanggal_buat', name: 'tanggal_buat', render: function(data, type, row){
                    return moment(data).format("DD-MM-YYYY");
                }
            },
            {data: 'tanggal_kadaluarsa', name: 'tanggal_kadaluarsa', render: function(data, type, row){
                    if(row.jumlah_hari>0 && row.status!='lunas'){
                        return '<span class="text-danger"><b>'+moment(data).format("DD-MM-YYYY")+'</b></span>';
                    }else{
                        return moment(data).format("DD-MM-YYYY");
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
                        return '<span class="badge badge-dark p-2">Sedang Berlangsung</span><br><font size="2">'+(row.keterangan_status==null?"":row.keterangan_status)+'</font>';
                    }else if(data=="pending"){
                        return '<span class="badge badge-warning p-2">Pending</span><br><font size="2">'+(row.keterangan_status==null?"":row.keterangan_status)+'</font>';
                    }else if(data=="dokumen_diproses"){
                        return '<span class="badge badge-warning p-2">Dokumen Diproses</span><br><font size="2">'+(row.keterangan_status==null?"":row.keterangan_status)+'</font>';
                    }else if(data=="dokumen_complete"){
                        return '<span class="badge badge-primary p-2">Dokumen Complete</span><br><font size="2">'+(row.keterangan_status==null?"":row.keterangan_status)+'</font>';
                    }else if(data=="invoice_dicetak"){
                        return '<span class="badge badge-secondary p-2">Invoice Dicetak</span><br><font size="2">'+(row.keterangan_status==null?"":row.keterangan_status)+'</font>';
                    }else if(data=="invoice_dibuat"){
                        return '<span class="badge badge-warning p-2">Invoice Dibuat</span><br><font size="2">'+(row.keterangan_status==null?"":row.keterangan_status)+'</font>';
                    }else if(data=="invoice_dikirim"){
                        return '<span class="badge badge-warning p-2">Invoice Dikirim</span><br><font size="2">'+(row.keterangan_status==null?"":row.keterangan_status)+'</font>';
                    }else if(data=="lunas"){
                        return '<span class="badge badge-success p-2">Lunas</span><br><font size="2">'+(row.keterangan_status==null?"":row.keterangan_status)+'</font>';
                    }
                }
            },
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        
        footerCallback: function( tfoot, data, start, end, display ) {
            var api = this.api(), data; 
            var numFormat = $.fn.dataTable.render.number( '\.', ',', 0, 'Rp ' ).display;

            var intVal = function ( i ) { return typeof i === 'string' ? i.replace(/[\$,]/g, '')*1 : typeof i === 'number' ? i : 0; }; 
            // Total over all pages
             dataharga = api.column( 6 ).data(); 
             totalharga = dataharga.length ? dataharga.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0; 

            $(api.column(6).footer()).html(numFormat(totalharga));
            $('#totalhargahead').html(numFormat(totalharga));
        },
        columnDefs: [
            {
                targets: [6],
                render: $.fn.dataTable.render.number( '.', ',', 0, 'Rp ' )
            }
        ],
    });

    $('#btncari').click(function () {
        table.ajax.reload();
    });

    $('#btntambah').click(function () {
        clearMessage();
        $('.modal-body').html("");
        $('.modal-title').html("Tambah Invoice");
        $('.modal-body').load("{{ url('invoice/create') }}");
        $('#btnsimpan').show();
    });

    $('#btntambahlangsung').click(function () {
        clearMessage2();
        $('.modal-body2').html("");
        $('.modal-title2').html("Tambah Invoice Langsung");
        $('.modal-body2').load("{{ url('invoice/create-langsung') }}");

        $('#btnsimpan2').show();
    });

    $('#btnbuatinvoice').click(function () {
        clearMessage2();
        $('.modal-body2').html("");
        $('.modal-title2').html("Buat Invoice");
        $('.modal-body2').load("{{ url('invoice/buat-invoice') }}");

        $('#btnsimpan2').show();
    });

    $('#btnsimpan').click(function (e) {
        e.preventDefault();
        $( ".ferror" ).remove();
        
        $("#btnsimpan").html('Mengirim');
        let id = $('#id').val();
        let url = "{{ url('invoice/store') }}";

        if(id!=""){
            url = "{{ url('invoice/update') }}";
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
                        table.draw(false);
                        tableproject.draw(false);
                        // $('#modal-xl').modal('hide');
                    }else{
                        showMessage(data.pesan, "error");
                    }
                }else{
                    if(data.success){
                        showMessage(data.pesan, "success");
                        table.draw(false);
                        tableproject.draw(false);
                        $('#modal-xl').modal('hide');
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

    $('#btnsimpan2').click(function (e) {
        e.preventDefault();
        $( ".ferror" ).remove();
        $('span').text('');

        $("#btnsimpan2").html('Mengirim');
        var formData = new FormData(form);
        let id = $('#id').val();
        // let url = "{{ url('invoice/store-langsung') }}";

        // if(id!=""){
        //     url = "{{ url('invoice/update') }}";
        // }

        let url = "{{ url('invoice/store-invoice') }}";

        if(id!=""){
            url = "{{ url('invoice/store-invoice') }}";
        }

        $.ajax({
            data: formData,
            url: url,
            type: "POST",
            dataType: 'json',
            cache:false,
            contentType: false,
            processData: false,
            success: function (data) {
                if(id==""){
                    if(data.success){
                        window.open(
                            "{{ url('invoice/cetakinvoice') }}?idproject="+data.idproject,
                            '_blank' // <- This is what makes it open in a new window.
                        );
                        $('#form').trigger("reset");
                        showMessage2(data.pesan, "success");
                        table.draw(false);
                        tableproject.draw(false);
                        
                        // $('#modal-xl').modal('hide');
                    }else{
                        showMessage2(data.pesan, "error");
                    }
                }else{
                    if(data.success){
                        showMessage2(data.pesan, "success");
                        table.draw(false);
                        tableproject.draw(false);
                        $('#modal-xl').modal('hide');
                    }else{
                        showMessage(data.pesan, "error");
                    }
                }
                $("#btnsimpan2").html('Simpan');
            },
            error: function (xhr) {
                if (xhr.status === 422) { // Unprocessable Entity status for validation errors
                    let errors = xhr.responseJSON.errors;
                    // Display errors to the user, e.g., next to the relevant input fields
                    // console.error('Validation errors:', errors);
                    // Example: Loop through errors and display them
                    $.each(errors, function(field, messages) {
                        var fieldId = field.replace(/\./g, '_');
                        console.error('Validation errors:', field);
                        // Find the input field and display the first error message

                        $(`[name="${field}"]`).after(`<span class="text-danger">${messages[0]}</span>`);
                        $(`#${fieldId}`).text(messages[0]);
                    });
                } else {
                    // Handle other error types
                    console.error('Error:', xhr);
                }
                $('#btnsimpan2').html('Simpan');
            }
        });
    });

    $('#btnproses').click(function (e) {
        e.preventDefault();
        $("#btnproses").html('Mengirim');
        let id = $('#id').val();
        let url = "{{ url('invoice/updatestatus') }}";

        $.ajax({
            data: $('#form-status').serialize(),
            url: url,
            type: "POST",
            dataType: 'json',
            success: function (data) {
                if(data.success){
                    $('#keterangan').val("");
                    showMessageStatus(data.pesan, "success");
                    table.draw(false);
                }else{
                    showMessageStatus(data.errors[0], "error");
                }

                $("#btnproses").html('Proses');
            },
            error: function (err) {
                $( ".ferror" ).remove();
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="'+i+'"]');
                        el.after($('<span style="color: red;" class= "ferror">'+error[0]+'</span>'));
                    });
                }
                $('#btnproses').html('Proses');
            }
        });
    });

    

    $('#btncetakkwitansi').click(function (e) {
        e.preventDefault();
        let idproject = $('#idproject').val();
        window.open(
            "{{ url('invoice/cetakkwitansi') }}?idproject="+idproject,
            '_blank' // <- This is what makes it open in a new window.
        );
    });

    $('#btnexportexcel').click(function (e) {
        let tanggalawal = $('#tanggal_awal').data('date');
        let tanggalakhir = $('#tanggal_akhir').data('date');
        let pencarian = $('#pencarian').val() !=""? $('#pencarian').val() : 'semua';
        // alert(pencarian);

        window.open(
            "{{ url('invoice/laporan') }}/"+tanggalawal+"/"+tanggalakhir+"/"+pencarian,
            '_blank' // <- This is what makes it open in a new window.
        );
    });

    $('body').on('click', '.cRadio', function (e) {
        let notelp = $(this).data('notelp');
        let pic = $(this).data('pic');
        $('#no_telp').val(notelp);
        $('#pic').val(pic);
    });

    $('body').on('click', '#btnsimpandetail', function (e) {
        // alert('tes');
        e.preventDefault();
        $("#btnsimpandetail").html('Mengirim');
        let id = $('#id').val();
        let url = "{{ url('detail-project/store') }}";

        if(id!=""){
            url = "{{ url('detail-project/update') }}";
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
                        showMessageInvoice(data.pesan, "success");
                        tabeldetailproject.draw(false);
                    }else{
                        showMessageInvoice(data.pesan, "error");
                    }
                }else{
                    if(data.success){
                        $('#form').trigger("reset");
                        showMessageInvoice(data.pesan, "success");
                        tabeldetailproject.draw(false);
                    }else{
                        showMessageInvoice(data.pesan, "error");
                    }
                }
                $("#btnsimpandetail").html('Simpan');
            },
            error: function (err) {
                $( ".ferror" ).remove();
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="'+i+'"]');
                        el.after($('<span style="color: red;" class= "ferror">'+error[0]+'</span>'));
                    });
                }
                $('#btnsimpandetail').html('Simpan');
            }
        });
    });

    $('body').on('click', '.editData', function () {
        clearMessage();
        $('.modal-body').html("");
        let id = $(this).data('id');
        $('#btnsimpan').show();
        
        $.get("{{ url('invoice') }}" +'/' + id +'/edit', function (data) {
            $('.modal-title').html("Edit Invoice# "+id);
            $('.modal-body').load("{{ url('invoice/update-invoice') }}", function(){
                $('#nomor').val(data[0].nomor);
                $('#pic').val(data[0].project[0].clients[0].pic_client);
                $('#no_telp').val(data[0].project[0].clients[0].no_telp_client);
                $('#status').val(data[0].project[0].status);
                $('#tanggal').val(data[0].project[0].tanggal_buat);
                $('#additional').val(data[0].additional);
                

                const arrperkerjaan = [...new Set(data[0].invoicedetail.map(item => item.idpekerjaan))];
                const arrtanggalpekerjaan = [...new Set(data[0].invoicedetail.map(item => item.tanggal_pekerjaan))];

                for (let i = 0; i < arrperkerjaan.length; i++) {
                   const index = data[0].invoicedetail.findIndex(obj => obj.idpekerjaan === arrperkerjaan[i]);
                   $('#dynamic_field').append(`
                    <tbody id="row`+i+`" style="border-top: 1px solid red;">
                        
                        <tr class="dynamic-added">
                            <td width="5%" class="bg-secondary">

                                <div class="input-group date" id="i" data-target-input="nearest">
                                    {!! html()->text('stanggalpekerjaan[`+i+`]', date('d-m-Y'))->class("form-control datetimepicker-input selectedtanggalpekerjaan")->id('stanggalpekerjaan`+i+`')->data('target', '#stanggalpekerjaan`+i+`')->data('toggle', 'datetimepicker')->data('val', '`+i+`') !!}
                                    <div class="input-group-append" data-target="#stanggalpekerjaan`+i+`" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>

                                <span class="text-danger" id="stanggalpekerjaan_0"></span>
                            </td>

                            <td colspan="6" class="bg-secondary">
                                {!! html()->select('spekerjaan[`+i+`]')
                                    ->options($datapekerjaan)
                                    ->placeholder("Pekerjaan")
                                    ->class('form-control custom-select selectpekerjaan')
                                    ->id('npekerjaan`+i+`')
                                    ->data('val', '`+i+`') !!}
                                    <span class="text-danger" id="spekerjaan_`+i+`"></span>
                            </td>
                            <td>`+(i==0?`<button type="button" name="add" id="add" class="btn btn-success">+</button>`:`<button type="button" name="remove" id="`+i+`" class="btn btn-danger btn_remove">x</button>`)+`</td>
                        </tr>
                        <tbody id="dynamic_field_des`+index+`">

                        </tbody>
                    </tbody>`); 

                    for (let j = 0; j < data[0].invoicedetail.length; j++) {
                        if(data[0].invoicedetail[j].idpekerjaan==arrperkerjaan[i]){
                            const index = data[0].invoicedetail.findIndex(obj => obj.idpekerjaan === data[0].invoicedetail[j].idpekerjaan);
                            // alert(nsubitem);
                            $('#dynamic_field_des'+index).append(`
                                <tr id="rowdes`+i+``+j+`" class="borderless pekerjaan`+i+`">
                                    {!! html()->hidden('arrval[]', '`+nsubitem+`')->id('arrval`+i+``+j+`') !!}
                                    {!! html()->hidden('tanggalpekerjaan[`+nsubitem+`]')->id('tanggalpekerjaan`+i+``+j+`')->class('htanggalpekerjaan') !!}
                                    <td>
                                        <div>
                                            {!! html()->hidden('pekerjaan[`+nsubitem+`]')->id('pekerjaan`+i+``+j+`') !!}
                                        </div>
                                        {!! html()->select('deskripsiitem[`+nsubitem+`]')
                                        ->options($datadeskripsiitem)
                                        ->placeholder("Pilih")
                                        ->class('form-control custom-select')
                                        ->id('deskripsiitem`+i+``+j+`') !!}
                                        <span class="text-danger" id="deskripsiitem_`+nsubitem+`"></span>
                                    </td>
                                    <td width="10%">
                                        {!! html()->text('qty[`+nsubitem+`]')->class('form-control textqty')->id('qty`+i+``+j+`')->data('val', '`+i+``+j+`') !!}
                                        <span class="text-danger" id="qty_`+nsubitem+`"></span>
                                    </td>
                                    <td>
                                        {!! html()->select('satuan[`+nsubitem+`]')
                                        ->options($datasatuan)
                                        ->placeholder("Pilih")
                                        ->class('form-control custom-select')
                                        ->id('satuan`+i+``+j+`') !!}
                                        <span class="text-danger" id="satuan_`+nsubitem+`"></span>
                                    </td>
                                    <td width="15%">
                                        {!! html()->text('harga[`+nsubitem+`]')->class('form-control textharga')->id('harga`+i+``+j+`')->data('val', '`+i+``+j+`') !!}
                                        <span class="text-danger" id="harga_`+nsubitem+`"></span>
                                    </td>
                                    <td width="15%">
                                        {!! html()->text('total[`+nsubitem+`]')->class('form-control texttotal')->id('total`+i+``+j+`')->data('val', '`+i+``+j+`0')->attribute('readonly', 'readonly') !!}
                                        <span class="text-danger" id="total_`+nsubitem+`"></span>
                                    </td>
                                    <td>`+(j==index?`<button type="button" name="adddes" id="`+j+`" class="btn btn-success btn_add">+</button>`:`<button type="button" name="remove" id="`+i+``+j+`" class="btn btn-danger btn_removedes">x</button>`)+`</td>
                                    <td width="5%">&nbsp;</td>
                                </tr>
                            `);

                            nsubitem++;
                        }

                        // $('#arrval'+i+''+j).val(data[0].invoicedetail[j].idpekerjaan);
                        $('#deskripsiitem'+i+''+j).val(data[0].invoicedetail[j].iddeskripsiitem);
                        $('#pekerjaan'+i+''+j).val(data[0].invoicedetail[j].idpekerjaan);
                        $('#qty'+i+''+j).val(addCommas(data[0].invoicedetail[j].qty));
                        $('#satuan'+i+''+j).val(data[0].invoicedetail[j].idsatuan);
                        $('#harga'+i+''+j).val(addCommas(data[0].invoicedetail[j].harga));
                        $('#total'+i+''+j).val(addCommas(data[0].invoicedetail[j].total_harga));
                        $('#tanggalpekerjaan'+i+''+j).val(formatDate(data[0].invoicedetail[j].tanggal_pekerjaan));
                    }

                    
                    $('#stanggalpekerjaan'+i).val(formatDate(arrtanggalpekerjaan[i]));  
                    $('#npekerjaan'+i).val(arrperkerjaan[i]);  
                    jumlahpekerjaan++;
                    
                }

                $('#subtotal').val(addCommas(data[0].harga_project));
                $('#ppn').val(addCommas(data[0].ppn));
                $('#pph23').val(addCommas(data[0].pph));
                $('#grandtotal').val(addCommas(data[0].total));
                
                if(data[0].pph>0){
                    $('#ckpph23').prop('checked', true);
                }else{
                    $('#ckpph23').prop('checked', false);
                }

                // alert(data[0].id);
                $('#id').val(data[0].id);
                $('#idproject').val(data[0].idproject);
                // $('#nomor').val(data[0].nomor);
                // // $('#po_number').val(data[0].po_number);
                // // $('#kwitansi_number').val(data[0].kwitansi_number);
                // $('#no_telp').val(data[0].no_telp_client);
                // $('#pic').val(data[0].pic_client);
                // $('#nominal').val(addCommas(data[0].harga_project));
                // $('#ppn').val(addCommas(data[0].ppn));
                // $('#pph23').val(addCommas(data[0].pph));
                // $('#tanggal').val(formatDate(data[0].tanggal_buat));
                // $('#status').val(data[0].status);
                // if(data[0].status=="lunas"){
                //     $('#stanggalpelunasan').show();
                //     $('#tanggal_pelunasan').val(formatDate(data[0].tanggal_pelunasan));
                // }
            });
        })
    });
    
    $('body').on('click', '.detailData', function () {
        clearMessage();
        $('.modal-body').html("");
        let id = $(this).data('id');
        $('.modal-body').html('');
        $('.modal-title').html("Detail Project");
        $('.modal-body').load("{{ url('invoice') }}/"+id+"/show");
        $('#btnsimpan').hide();
    });

    $('body').on('click', '.setDetailProjectData', function () {
        clearMessageInvoice();
        $('.modal-body').html("");
        let idproject = $(this).data('id');
        $('.modal-body-invoice').html('');
        $('.modal-title-invoice').html("Set Detail Project");
        $('.modal-body-invoice').load("{{ url('invoice/createdetail') }}", function(){
            $('#idproject').val(idproject);
        });
        $('#btnsimpan').hide();
    });

    $('body').on('click', '.setStatusData', function () {
        clearMessageStatus();
        $('.modal-body').html("");
        let idproject = $(this).data('id');
        $('.modal-body-status').html('');
        $('.modal-title-status').html("Set Status Project");
        $('.modal-body-status').load("{{ url('invoice/createstatus') }}", function(){
            $('#idproject').val(idproject);
        });
        $('#btnsimpan').hide();
    });

    $('body').on('click', '.editDetailData', function () {
        clearMessage();
        $('.modal-body').html("");
        let id = $(this).data('id');
        $.get("{{ url('detail-project') }}" +'/' + id +'/edit', function (data) {
            $('#id').val(data.id);
            $('#tanggal').val(formatDate(data.tanggal));
            $('#pekerjaan').val(data.nama);
            $('#keterangan').val(data.keterangan);
            $('#qty').val(addCommas(data.qty));
            $('#satuan').val(data.idsatuan);
            $('#harga').val(addCommas(data.harga));
            $('#amount').val(addCommas(data.amount));
        });
    });

    $('body').on('click', '.deleteData', function () {
      
      var id = $(this).data("id");
      let conf = confirm("Apakah Anda ingin menghapus data ini?");
      
      if(conf){
          $.ajax({
              type: "GET",
              url: "{{ url('invoice') }}"+'/'+id+"/destroy",
              success: function (data) {
                  showMessage(data.pesan, "success");
                  table.draw(false);
              },
              error: function (data) {
                  console.log('Error:', data);
              }
          });
      }
      
    });

    var j=0;
    $(document).on('click', '.btn_add', function(){  
        j++;
        nsubitem++;

        var button_id = $(this).attr("id");   
        // alert(button_id);
        // let tanggalpekerjaan = $('#stanggalpekerjaan'+button_id).val();

        $('#dynamic_field_des'+button_id).append(`
            
            <tr id="rowdes`+button_id+``+j+`" class="borderless pekerjaan`+button_id+`">
                {!! html()->hidden('arrval[]', "`+nsubitem+`")->id('arrval`+button_id+`') !!}
                {!! html()->hidden('tanggalpekerjaan[`+nsubitem+`]')->id('tanggalpekerjaan`+nsubitem+`')->class('htanggalpekerjaan') !!}
                
                <td>
                    <div>
                        {!! html()->hidden('pekerjaan[`+nsubitem+`]')->id('pekerjaan`+button_id+`') !!}
                        
                         {{-- {!! html()->text('v[]')->class('form-control')->id("v1") !!} --}}
                    </div>
                    {!! html()->select('deskripsiitem[`+nsubitem+`]')
                    ->options($datadeskripsiitem)
                    ->placeholder("Pilih")
                    ->class('form-control custom-select')
                    ->id('deskripsiitem') !!}
                    <span class="text-danger" id="deskripsiitem_`+nsubitem+`"></span>
                </td>
                <td width="10%">
                    {!! html()->text('qty[`+nsubitem+`]')->class('form-control textqty')->id('qty`+button_id+``+j+`')->data('val', '`+button_id+``+j+`') !!}
                    <span class="text-danger" id="qty_`+nsubitem+`"></span>
                </td>
                <td>{!! html()->select('satuan[`+nsubitem+`]')
                    ->options($datasatuan)
                    ->placeholder("Pilih")
                    ->class('form-control custom-select')
                    ->id('satuan') !!}
                    <span class="text-danger" id="satuan_`+nsubitem+`"></span>
                </td>
                <td width="15%">
                    {!! html()->text('harga[`+nsubitem+`]')->class('form-control textharga')->id('harga`+button_id+``+j+`')->data('val', '`+button_id+``+j+`') !!}
                    <span class="text-danger" id="harga_`+nsubitem+`"></span>
                </td>
                <td width="15%">
                    {!! html()->text('total[`+nsubitem+`]')->class('form-control texttotal')->id('total`+button_id+``+j+`')->data('val', '`+button_id+``+j+`')->attribute('readonly', 'readonly') !!}
                    <span class="text-danger" id="total_`+nsubitem+`"></span>
                </td>
                <td><button type="button" name="remove" id="`+button_id+``+j+`" class="btn btn-danger btn_removedes">x</button></td>
                <td width="5%">&nbsp;</td>
            </tr>
            
        `); 

        // $('.pekerjaan'+button_id).find('input[type="text"]').val($('#spekerjaan'+button_id).val());
        // alert($('#spekerjaan'+button_id).val());
        $("#tanggalpekerjaan"+nsubitem).val($('#stanggalpekerjaan'+button_id).val());
        // alert( $("#tanggalpekerjaan"+nsubitem).val());
        $('.pekerjaan'+button_id).find('td').find('div').find('input[type="hidden"]').val($('#npekerjaan'+button_id).val());
        // $('.pekerjaan'+button_id).find('.htanggalpekerjaan').val($('#stanggalpekerjaan'+button_id).val());
    }); 

    $(document).on('click', '.btn_remove', function(){  
        var button_id = $(this).attr("id");   
        $('#row'+button_id+'').remove();  
        $('#dynamic_field_des'+button_id+'').remove();
    }); 

    $(document).on('click', '.btn_removedes', function(){  
        var button_id = $(this).attr("id");   
        $('#rowdes'+button_id+'').remove();  
    }); 

    $(document).on('keyup', '.textqty', function() {
        if($(this).val()!=""){
            $(this).val(addCommas(parseFloat($(this).val().replaceAll('.', ''))));
            var textid = $(this).data("val");   
            var harga = $('#harga'+textid).val().replaceAll('.', '');
            var qty = $(this).val().replaceAll('.', '');
            var total = qty * harga;

            $('#total'+textid).val(addCommas(parseFloat(total)));
            sumSubTotal();
        }
    });

    $(document).on('keyup', '.textharga', function() {
        if($(this).val()!=""){
            $(this).val(addCommas(parseFloat($(this).val().replaceAll('.', ''))));
            var textid = $(this).data("val");
            var qty = $("#qty"+textid).val().replaceAll('.', '');
            var harga = $(this).val().replaceAll('.', '');
            var total = qty * harga;

            $('#total'+textid).val(addCommas(parseFloat(total)));
            sumSubTotal();  
        }
        
    });

    $(document).on('keyup', '.texthargalainnya', function() {
        if($(this).val()!=""){
            $(this).val(addCommas(parseFloat($(this).val().replaceAll('.', ''))));
            var textid = $(this).data("val");   
            var harga = $('#hargalainnya'+textid).val().replaceAll('.', '');
            var total = 0;

            if($('#jenis'+textid).val() == 'diskon'){
                total = (parseFloat($('#subtotal').val().replaceAll('.', '') * (parseFloat(harga) / 100))).toFixed(0);
            }
            if($('#jenis'+textid).val() == 'nominal'){
                total = parseFloat(harga).toFixed(0);
            }

            $('#totallainnya'+textid).val(addCommas(parseFloat(total)));
            sumSubTotal();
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

    function formatDate(dateStr) {
        const d = new Date(dateStr);
        return d.getDate().toString().padStart(2, '0') + '-' + ((d.getMonth() + 1)<10 ? "0"+(d.getMonth() + 1):(d.getMonth() + 1)) + '-' + d.getFullYear();
    }

    function sumSubTotal(){
        var subtotal = 0;
        var totallainnya = 0;

        $('.texttotallainnya').each(function() {
            totallainnya += Number($(this).val().replaceAll('.', '')); 
            // $('#subtotal').val(addCommas(parseFloat(totallainnya)));
        });

        $('.texttotal').each(function() {
            // Convert value to a number before adding
            subtotal += Number($(this).val().replaceAll('.', '')); 
            $('#subtotal').val(addCommas(parseFloat(subtotal)));

            if(!$('#ckppn').is(':checked')){
                $("#ppn").val(addCommas(((parseFloat($('#subtotal').val().replaceAll('.', '')) - totallainnya) *0).toFixed(0)));
            }else{
                $("#ppn").val(addCommas(((parseFloat($('#subtotal').val().replaceAll('.', '')) - totallainnya) *0.11).toFixed(0)));
            }

            if(!$('#ckpph23').is(':checked')){
                $("#pph23").val(addCommas(((parseFloat($('#subtotal').val().replaceAll('.', '')) - totallainnya)*0).toFixed(0)));
            }else{
                $("#pph23").val(addCommas(((parseFloat($('#subtotal').val().replaceAll('.', '')) - totallainnya) *0.02).toFixed(0)));
            }

            
        });

        $("#grandtotal").val(addCommas((parseFloat($('#subtotal').val().replaceAll('.', '')) - totallainnya + parseFloat($("#ppn").val().replaceAll('.', '')) - parseFloat($("#pph23").val().replaceAll('.', ''))).toFixed(0)));
    }

    function sumSubTotal2(){
        var subtotal = 0;
        $('.texttotal').each(function() {
            // Convert value to a number before adding
            subtotal += Number($(this).val().replaceAll('.', '')); 
            $('#subtotal').val(addCommas(parseFloat(subtotal)));

            if(!$('#ckppn').is(':checked')){
                $("#ppn").val(addCommas((parseFloat($('#subtotal').val().replaceAll('.', ''))*0).toFixed(0)));
            }else{
                $("#ppn").val(addCommas((parseFloat($('#subtotal').val().replaceAll('.', ''))*0.11).toFixed(0)));
            }

            if(!$('#ckpph23').is(':checked')){
                $("#pph23").val(addCommas((parseFloat($('#subtotal').val().replaceAll('.', ''))*0).toFixed(0)));
            }else{
                $("#pph23").val(addCommas((parseFloat($('#subtotal').val().replaceAll('.', ''))*0.02).toFixed(0)));
            }

            $("#grandtotal").val(addCommas((parseFloat($('#subtotal').val().replaceAll('.', '')) + parseFloat($("#ppn").val().replaceAll('.', '')) - parseFloat($("#pph23").val().replaceAll('.', ''))).toFixed(0)));
        });
    }
     
  });
</script>

@endsection