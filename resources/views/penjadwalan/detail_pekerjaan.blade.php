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
                <h1>Daftar Tracking Pekerjaan</h1>
            </div>
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modal-xl" data-backdrop="static" data-keyboard="false" id="btntambah">
                    <i class="fa fa-plus"> </i> Jadwal Personil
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
    <h3 class="card-title">Daftar Jadwal Personil</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        {{-- <div id="alertmodal">
        </div> --}}

        <div class="form-inline col-sm-7 mb-2">
            <div class="" style="width:150px;">Tanggal:</div>
            <div class="input-group date" id="tanggal_awal" data-target-input="nearest">
                {!! html()->text('tanggal_awal', date('d-m-Y'))->class("form-control datetimepicker-input data-target='#tanggal_awal'")->id('tanggal_awal')->placeholder("Dari Tanggal")->data('target', '#tanggal_awal')->data('toggle', 'datetimepicker') !!}
                <div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                </div>
            </div>
        </div>

        {{-- <div class="form-inline col-sm-7 mb-2">
            <div class="" style="width:150px;">Sampai Tanggal:</div>
            <div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
                {!! html()->text('tanggal_akhir', date('d-m-Y'))->class("form-control datetimepicker-input data-target='#tanggal_akhir'")->id('tanggal_akhir')->placeholder("Sampai Tanggal")->data('target', '#tanggal_akhir')->data('toggle', 'datetimepicker') !!}
                <div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                </div>
            </div>
        </div> --}}

        <button type="button" class="btn btn-primary mb-3" id="btncari">
            <i class="fas fa-search"></i> Cari
        </button>
        {{-- &nbsp;
        <button type="button" class="btn btn-success mb-3" id="btnexportexcel">
            <i class="fas fa-file"></i> Export Excel
        </button> --}}

        <table id="data-table" class="data-table table table-bordered table-striped display" style="font-size:12pt;" width="100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th width="5%">No</th>
                    <th>Personil</th>
                    <th>Client</th>
                    <th>Daerah Project</th>
                    <th>Waktu</th>
                    <th>Tanggal</th>
                    {{-- <th style="width: 15%">Aksi</th> --}}
                </tr>
            </thead>
            <tbody>
            </tbody>
            {{-- <tfoot>
                <tr>
                    <th></th>
                    <th colspan="5">Total:</th>
                    <th></th>
                    <th colspan="6"></th>
                </tr>
            </tfoot> --}}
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

    $('select').select2({ dropdownParent: "#modal-xl" });

    var formMessages = $('#form-messages');

    table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        orderCellsTop: true,
        lengthMenu: [100, 200, 500],
        ajax: {
            "url": "{{ url('detail-pekerjaan') }}",
            "type": "GET",
            "data": function(d){
                d.pencarian = $('#pencarian').val();
                d.tanggalawal = $('#tanggal_awal').data('date');
                // d.tanggalakhir = $('#tanggal_akhir').data('date');
            }
        },
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'nama', name: 'nama'},
            {data: 'nama_perusahaan', name: 'nama_perusahaan', render: function(data, type, row){
                    if(data!=null){
                        return data;
                    }else{
                        return '';
                    }
                    // if(row.detailpenjadwalan.length > 0){
                    //     if(row.detailpenjadwalan[0].client!==null){
                    //         return row.detailpenjadwalan[0].client.nama_perusahaan;
                    //     }else{
                    //         return '';
                    //     }
                    // }else{
                    //     return '';
                    // }
                }
            },
            {data: 'nama_daerah', name: 'nama_daerah', render: function(data, type, row){
                    if(data!=null){
                        return data;
                    }else{
                        return '';
                    }
                }
            },
            {data: 'waktu', name: 'waktu', render: function(data, type, row){
                    if(data!=null){
                        return data;
                    }else{
                        return '';
                    }
                
                    // return moment(data).format("DD-MM-YYYY");
                }
            },
            {data: 'tanggal', name: 'tanggal', render: function(data, type, row){
                    if(data!=null){
                        return moment(data).format("DD-MM-YYYY");
                    }else{
                        return '';
                    }
                }
            },
            // {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        order: [[0, 'asc']]
        
        // footerCallback: function( tfoot, data, start, end, display ) {
        //     var api = this.api(), data; 
        //     var numFormat = $.fn.dataTable.render.number( '\.', ',', 0, 'Rp ' ).display;

        //     var intVal = function ( i ) { return typeof i === 'string' ? i.replace(/[\$,]/g, '')*1 : typeof i === 'number' ? i : 0; }; 
        //     // Total over all pages
        //      dataharga = api.column( 6 ).data(); 
        //      totalharga = dataharga.length ? dataharga.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0; 

        //     $(api.column(6).footer()).html(numFormat(totalharga));
        //     $('#totalhargahead').html(numFormat(totalharga));
        // },
        // columnDefs: [
        //     {
        //         targets: [6],
        //         render: $.fn.dataTable.render.number( '.', ',', 0, 'Rp ' )
        //     }
        // ],
    });

    $('#btncari').click(function () {
        table.ajax.reload();
    });

    $('#btntambah').click(function () {
        clearMessage();
        $('.modal-body').html("<span class='text-danger h5 text-center'>Loading...</span>");
        $('.modal-title').html("Jadwal Personil");

        let tanggalawal = $('#tanggal_awal').data('date');
        
        $.get("{{ url('penjadwalan/data-personil') }}", {tanggalawal: tanggalawal}, function (data) {
            $('.modal-body').load("{{ url('penjadwalan/form-daftar-personil') }}", function(){
                // console.log(data.data);
                for (let index = 0; index < data.data.length; index++) {
                    const element = data.data[index];
                    
                    if(element.nama_perusahaan!=null){
                        $('#cpersonilaktif').prepend(`
                            <div class="col-md-3">
                                <div class="card shadow-sm">
                                    <div class="card-body bg-info text-center" style="height: 150px;">
                                        <div class="text-center" style="font-size: 12pt; line-height: 1;"><b>`+element.nama+`</b></div>
                                        <div style="height: 1px; background-color: #ccc;" class="my-2"></div>
                                        <div style="font-size: 10pt;">`+(element.nama_perusahaan)+`</div>
                                        <span class="badge bg-danger">Aktif</span>
                                    </div>
                                </div>
                            </div>
                        `);
                    }
                    else{
                        $('#cpersoniltidakaktif').append(`
                            <div class="col-md-3">
                                <div class="card shadow-sm">
                                    <div class="card-body bg-light text-center" style="height: 150px;">
                                        <div style="font-size: 12pt;"><b>`+element.nama+`</b></div>
                                        <div class="h-25"></div>
                                        <span class="badge bg-success">Kosong</span>
                                    </div>
                                </div>
                            </div>
                        `);
                    }
                }
                
            });
        });
        // $('.modal-body').load("{{ url('penjadwalan/form-jadwal-personil') }}")
        $('#btnsimpan').show();
    });

    $('#btnsimpan').click(function (e) {
        e.preventDefault();
        $( ".ferror" ).remove();
        
        $("#btnsimpan").html('Mengirim');
        let id = $('#id').val();
        let url = "{{ url('penjadwalan/store') }}";

        if(id!=""){
            url = "{{ url('penjadwalan/update') }}";
        }

        // alert($('#form').serialize());
        // console.log($('#form').serialize());
        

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
                        // $('#modal-xl').modal('hide');
                    }else{
                        showMessage(data.pesan, "error");
                    }
                }else{
                    if(data.success){
                        showMessage(data.pesan, "success");
                        table.draw(false);
                        $('#modal-xl').modal('hide');
                    }else{
                        showMessage(data.pesan, "error");
                    }
                }
                $("#btnsimpan").html('Simpan');
            },
            error: function (xhr, status, error) {
                if (xhr.status === 422) { // Unprocessable Entity status for validation errors
                    // $('#btnsimpan').html('Simpan');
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
                $('#btnsimpan').html('Simpan');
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
    
    $('body').on('click', '.detailData', function () {
        clearMessage();
        $('.modal-body').html("<span class='text-danger h5 text-center'>Loading...</span>");
        let id = $(this).data('id');
        $('.modal-title').html("Detail Penjadwalan");
        $('.modal-body').load("{{ url('penjadwalan') }}/"+id+"/show");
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
              url: "{{ url('penjadwalan') }}"+'/'+id+"/destroy",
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

    $(document).on('click', '.btn_remove', function(){  
        var button_id = $(this).attr("id");   
        $('#row'+button_id+'').remove();  
        $('#dynamic_field_des'+button_id+'').remove();
    }); 

    $(document).on('click', '.btn_removedes', function(){  
        var button_id = $(this).attr("id");   
        $('#rowdes'+button_id+'').remove();  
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