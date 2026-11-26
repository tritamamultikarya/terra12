<style>
    .borderless td, .borderless th {
        border: none;
        padding: 5px;
    }   
</style>
<form id="form">
    {!! html()->hidden('id')->id('id') !!}
    {!! html()->hidden('idproject')->id('idproject') !!}

    <div class="card-body">
        <table id="data-table-project" class="data-table-project table table-bordered table-striped" width="100%">
            <thead>
                <tr>
                <th>ID</th>
                <th style="width:5%"></th>
                <th style="width:25%">Client</th>
                <th>Pekerjaan</th>
                <th style="width:15%">Tanggal Kerja</th>
                <th style="width:15%">Tanggal Selesai</th>
                <th style="width:15%">Keterangan</th>
                <th style="width:10%">Status</th>
                {{-- <th>Kelas Sebelumnya</th> --}}
                {{-- <th style="width:15%">Aksi</th> --}}
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>

        <hr>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    {!! html()->label('Nomor Invoice: *') !!}
                    {!! html()->text('nomor')->class('form-control')->id('nomor') !!}
                </div> 

                <div class="form-group">
                    {!! html()->label('Status: *') !!}
                    {!! html()->select('status')
                        ->options(["invoice_dicetak" => "Invoice Dicetak", "invoice_dikirim" => "Invoice Dikirim", "lunas" => "Lunas"])
                        ->placeholder("Pilih")
                        ->class('form-control custom-select')
                        ->id('status') !!}
                </div>

                <div class="form-group">
                    {!! html()->label('Additional:') !!}
                    {!! html()->textarea('additional')->class("form-control")->rows(4) !!}
                </div>


                {{-- <div class="form-group" id="stanggalpelunasan">
                    {!! html()->label('Tanggal Pelunasan: *') !!}
                    <div class="input-group date" data-target-input="nearest">
                        {!! html()->text('tanggal_pelunasan', date('d-m-Y'))->class("form-control datetimepicker-input")->id('tanggal_pelunasan')->data('target', '#tanggal_pelunasan')->data('toggle', 'datetimepicker') !!}
                        <div class="input-group-append" data-target="#tanggal_pelunasan" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div> --}}
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    {!! html()->label('PIC Client: *') !!}
                    {!! html()->text('pic')->class('form-control')->id('pic') !!}
                </div> 

                <div class="form-group">
                    {!! html()->label('No. Telp PIC: *') !!}
                    {!! html()->text('no_telp')->class('form-control')->id('no_telp') !!}
                </div> 

                <div class="form-group">
                    {!! html()->label('Tanggal Invoice: *') !!}
                    <div class="input-group date" id="tanggal" data-target-input="nearest">
                        {!! html()->text('tanggal', date('d-m-Y'))->class("form-control datetimepicker-input")->id('tanggal')->data('target', '#tanggal')->data('toggle', 'datetimepicker') !!}
                        <div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>

                <div class="form-group" id="stanggalpelunasan">
                    {!! html()->label('Tanggal Pelunasan: *') !!}
                    <div class="input-group date" data-target-input="nearest">
                        {!! html()->text('tanggal_pelunasan', date('d-m-Y'))->class("form-control datetimepicker-input")->id('tanggal_pelunasan')->data('target', '#tanggal_pelunasan')->data('toggle', 'datetimepicker') !!}
                        <div class="input-group-append" data-target="#tanggal_pelunasan" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <hr>

        <div class="container">
            {{-- <h2 align="center">Laravel - Dynamically Add or Remove input fields using JQuery</h2>   --}}
            <div class="form-group">
                <form name="add_name" id="add_name">  

                    <div class="alert alert-danger print-error-msg" style="display:none">
                    <ul></ul>
                    </div>

                    <div class="alert alert-success print-success-msg" style="display:none">
                    <ul></ul>
                    </div>

                    <div class="table-responsive">  
                        <table class="table table-bordered" id="dynamic_field"> 
                            <thead>
                                <tr>
                                    <th style="width:25%">Deskripsi</th>
                                    <th style="width:5%">Qty</th>
                                    <th style="width:20%">Satuan</th>
                                    <th style="width:15%">Harga</th>
                                    <th style="width:15%">Total</th>
                                    <th style="width:10%" colspan="2"></th>
                                </tr> 
                            <tbody>
                                {{-- <tr>  
                                    <td width="95%" colspan="6" class="bg-secondary">
                                        {!! html()->select('spekerjaan[0]')
                                            ->options($datapekerjaan)
                                            ->placeholder("Pekerjaan")
                                            ->class('form-control custom-select selectpekerjaan')
                                            ->id('npekerjaan1')
                                            ->data('val', '1') !!}
                                            <span class="text-danger" id="spekerjaan_0"></span>
                                        </td>  
                                    </td>
                                    <td><button type="button" name="add" id="add" class="btn btn-success">+</button></td>  
                                </tr>   --}}
                                
                                
                                {{-- <td colspan="2">
                                    <table border="0" id="dynamic_field_des1" class="table borderless">
                                        <tr>
                                            <td>{!! html()->select('deskripsiitem[]')
                                                ->options($datadeskripsiitem)
                                                ->placeholder("Pilih")
                                                ->class('form-control custom-select')
                                                ->id('deskripsiitem') !!}</td>
                                            <td width="10%">{!! html()->text('qty[]')->class('form-control textqty')->id("qty10")->data('val', '10') !!}</td>
                                            <td>{!! html()->select('satuan[]')
                                                ->options($datasatuan)
                                                ->placeholder("Pilih")
                                                ->class('form-control custom-select')
                                                ->id('satuan') !!}</td>
                                            <td width="15%">{!! html()->text('harga[]')->class('form-control textharga')->id("harga10")->data('val', '10') !!}</td>
                                            <td width="15%">{!! html()->text('total[]')->class('form-control texttotal')->id("total10")->data('val', '10') !!}</td>
                                            <td><button type="button" name="adddes" id="1" class="btn btn-success btn_add">+</button></td>
                                            <td width="5%">&nbsp;</td>
                                        </tr>
                                    </table>
                                </td> --}}
                            
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td align="right" colspan="4">
                                        <b>Subtotal :</b>
                                    </td>
                                    <td colspan="3" align="right">
                                        {!! html()->text('subtotal')->class('form-control text-right')->id('subtotal')->attribute('readonly', 'readonly') !!}
                                    </td>
                                </tr>
                                <tr>
                                    <td align="right" colspan="4">
                                        {{ html()->checkbox('ckppn', true, 'yes')->id('ckppn') }} <b>Ppn (11%) :</b>
                                    </td>
                                    <td colspan="3" align="right">
                                        {!! html()->text('ppn')->class('form-control text-right')->id('ppn')->id('ppn')->attribute('readonly', 'readonly') !!}
                                    </td>
                                </tr>
                                <tr>
                                    <td align="right" colspan="4">
                                        {{ html()->checkbox('ckpph23', true, 'yes')->id('ckpph23') }} <b>Pph23 (2%) :</b>
                                    </td>
                                    <td colspan="3" align="right">
                                        {!! html()->text('pph23')->class('form-control text-right')->id('pph23')->id('pph23')->attribute('readonly', 'readonly') !!}
                                    </td>
                                </tr>
                                <tr>
                                    <td align="right" colspan="4">
                                        <b>Grand Total :</b>
                                    </td>
                                    <td colspan="3" align="right">
                                        {!! html()->text('grandtotal')->class('form-control text-right')->id('grandtotal')->attribute('readonly', 'readonly') !!}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>  
                        {{-- <input type="button" name="submit" id="submit" class="btn btn-info" value="Submit" />   --}}
                    </div>

                </form>  
            </div> 
        </div>


        

        {{-- <div class="row"> --}}
            
            {{-- <div class="form-group col-md-8">
                {!! Form::label('po_number', 'PO Number: *') !!}
                {!! Form::text('po_number', null, ['class' => 'form-control']) !!}
            </div>  --}}
           
        {{-- </div> --}}
        {{-- <div class="row">
            <div class="form-group col-md-8">
                {!! Form::label('kwitansi_number', 'Kwitansi Number: *') !!}
                {!! Form::text('kwitansi_number', null, ['class' => 'form-control']) !!}
            </div> 
        </div> --}}
        
    </div>
</form>

<script>
$(function () {

    var postURL = "<?php echo url('addmore'); ?>";


    $('#add').click(function(){  
        jumlahpekerjaan++;  
        nitem++;
        nsubitem++;

        $('#dynamic_field').append(`
            <tbody id="row`+jumlahpekerjaan+`" style="border-top: 1px solid red;">
                <tr class="dynamic-added">
                    <td width="5%" class="bg-secondary">

                        <div class="input-group date" id="i" data-target-input="nearest">
                            {!! html()->text('stanggalpekerjaan[`+nitem+`]', date('d-m-Y'))->class("form-control datetimepicker-input selectedtanggalpekerjaan")->id('stanggalpekerjaan0')->data('target', '#stanggalpekerjaan`+jumlahpekerjaan+`')->data('toggle', 'datetimepicker')->data('val', `+jumlahpekerjaan+`) !!}
                            <div class="input-group-append" data-target="#stanggalpekerjaan`+jumlahpekerjaan+`" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>

                        <span class="text-danger" id="stanggalpekerjaan_`+jumlahpekerjaan+`"></span>
                    </td>
                    <td colspan="6" class="bg-secondary">
                        {!! html()->select('spekerjaan[`+nitem+`]')
                            ->options($datapekerjaan)
                            ->placeholder("Pekerjaan")
                            ->class('form-control custom-select selectpekerjaan')
                            ->id('npekerjaan`+jumlahpekerjaan+`')
                            ->data('val', '`+jumlahpekerjaan+`') !!}
                            <span class="text-danger" id="spekerjaan_`+nitem+`"></span>
                    </td>
                    <td><button type="button" name="remove" id="`+jumlahpekerjaan+`" class="btn btn-danger btn_remove">x</button></td>
                </tr>
                <tbody id="dynamic_field_des`+jumlahpekerjaan+`">
                    <tr class="borderless pekerjaan`+jumlahpekerjaan+`">
                        {!! html()->hidden('arrval[]', "`+nsubitem+`")->id('arrval`+jumlahpekerjaan+`') !!}
                        {!! html()->hidden('tanggalpekerjaan[`+nsubitem+`]')->id('tanggalpekerjaan`+jumlahpekerjaan+`')->class('htanggalpekerjaan') !!}
                        <td>
                            <div>
                                {!! html()->hidden('pekerjaan[`+nsubitem+`]')->id('pekerjaan`+jumlahpekerjaan+`') !!}
                                {{-- {!! html()->text('v[]')->class('form-control')->id("v1") !!} --}}
                                {{-- {!! html()->text('v[]')->class('form-control')->id("v2") !!}     --}}
                            </div>
                            {!! html()->select('deskripsiitem[`+nsubitem+`]')
                            ->options($datadeskripsiitem)
                            ->placeholder("Pilih")
                            ->class('form-control custom-select')
                            ->id('deskripsiitem') !!}
                            <span class="text-danger" id="deskripsiitem_`+nsubitem+`"></span>
                        </td>
                        <td width="10%">
                            {!! html()->text('qty[`+nsubitem+`]')->class('form-control textqty')->id('qty`+jumlahpekerjaan+`0')->data('val', '`+jumlahpekerjaan+`0') !!}
                            <span class="text-danger" id="qty_`+nsubitem+`"></span>
                        </td>
                        <td>
                            {!! html()->select('satuan[`+nsubitem+`]')
                            ->options($datasatuan)
                            ->placeholder("Pilih")
                            ->class('form-control custom-select')
                            ->id('satuan') !!}
                            <span class="text-danger" id="satuan_`+nsubitem+`"></span>
                        </td>
                        <td width="15%">
                            {!! html()->text('harga[`+nsubitem+`]')->class('form-control textharga')->id('harga`+jumlahpekerjaan+`0')->data('val', '`+jumlahpekerjaan+`0') !!}
                            <span class="text-danger" id="harga_`+nsubitem+`"></span>
                        </td>
                        <td width="15%">
                            {!! html()->text('total[`+nsubitem+`]')->class('form-control texttotal')->id('total`+jumlahpekerjaan+`0')->data('val', '`+jumlahpekerjaan+`0')->attribute('readonly', 'readonly') !!}
                            <span class="text-danger" id="total_`+nsubitem+`"></span>
                        </td>
                        <td><button type="button" name="adddes" id="`+jumlahpekerjaan+`" class="btn btn-success btn_add">+</button></td>
                        <td width="5%">&nbsp;</td>
                    </tr>
                </tbody>
            </tbody>`); 

        
        // $('#dynamic_field').append('<tr id="row'+i+'" class="dynamic-added"><td><input type="text" name="name[]" placeholder="Enter your Name" class="form-control name_list" /></td><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>');  
    });  

    $('#ckppn').change(function() {
        if (this.checked) {
            sumSubTotal();
        } else {
            sumSubTotalTanpaPpn();
        }
    });

    $('#ckpph23').change(function() {
        if (this.checked) {
            sumSubTotal();
        } else {
            sumSubTotalTanpaPph23();
        }
    });

    $(document).on('change', '.selectpekerjaan', function(){
        
        var selectedValue = $(this).val();
        var select_id = $(this).data("val");
        // alert(select_id);  
        $('.pekerjaan'+select_id).find('td').find('div').find('input[type="hidden"]').val(selectedValue);
        // console.log('Selected Value:', selectedValue);
    });

    // var j=0;
    // $(document).on('click', '.btn_add', function(){  
    //     j++;
    //     var button_id = $(this).attr("id");   
    //     // alert(button_id);
    //     $('#dynamic_field_des'+button_id).append(`
            
    //         <tr id="rowdes`+button_id+``+j+`" class="borderless">
    //             <td>{!! html()->select('deskripsiitem[]')
    //                 ->options($datadeskripsiitem)
    //                 ->placeholder("Pilih")
    //                 ->class('form-control custom-select')
    //                 ->id('deskripsiitem') !!}</td>
    //             <td width="10%">{!! html()->text('qty[]')->class('form-control textqty')->id('qty`+button_id+``+j+`')->data('val', '`+button_id+``+j+`') !!}</td>
    //             <td>{!! html()->select('satuan[]')
    //                 ->options($datasatuan)
    //                 ->placeholder("Pilih")
    //                 ->class('form-control custom-select')
    //                 ->id('satuan') !!}</td>
    //             <td width="15%">{!! html()->text('harga[]')->class('form-control textharga')->id('harga`+button_id+``+j+`')->data('val', '`+button_id+``+j+`') !!}</td>
    //             <td width="15%">{!! html()->text('total[]')->class('form-control texttotal')->id('total`+button_id+``+j+`')->data('val', '`+button_id+``+j+`') !!}</td>
    //             <td><button type="button" name="remove" id="`+button_id+``+j+`" class="btn btn-danger btn_removedes">x</button></td>
    //             <td width="5%">&nbsp;</td>
    //         </tr>
            
    //     `); 
    // }); 

    // $(document).on('click', '.btn_remove', function(){  
    //     var button_id = $(this).attr("id");   
    //     $('#row'+button_id+'').remove();  
    //     $('#dynamic_field_des'+button_id+'').remove();
    // }); 

    // $(document).on('click', '.btn_removedes', function(){  
    //     var button_id = $(this).attr("id");   
    //     $('#rowdes'+button_id+'').remove();  
    // }); 

    // $(document).on('keyup', '.textqty', function() {
    //     $(this).val(addCommas(parseFloat($(this).val().replaceAll('.', ''))));
    //     var textid = $(this).data("val");   
    //     var harga = $('#harga'+textid).val().replaceAll('.', '');
    //     var qty = $(this).val().replaceAll('.', '');
    //     var total = qty * harga;

    //     $('#total'+textid).val(addCommas(parseFloat(total)));
    //     sumSubTotal();
    // });

    // $(document).on('keyup', '.textharga', function() {
    //     $(this).val(addCommas(parseFloat($(this).val().replaceAll('.', ''))));
    //     var textid = $(this).data("val");
    //     var qty = $("#qty"+textid).val().replaceAll('.', '');
    //     var harga = $(this).val().replaceAll('.', '');
    //     var total = qty * harga;

    //     $('#total'+textid).val(addCommas(parseFloat(total)));
    //     sumSubTotal();  
    // });

    // $("#nominal").keyup(function(){
    //     if($(this).val()!=""){
    //         $(this).val(addCommas(parseFloat($(this).val().replaceAll('.', ''))));
    //         $("#ppn").val(addCommas((parseFloat($(this).val().replaceAll('.', ''))*0.11).toFixed(0)));
    //         $("#pph23").val(addCommas((parseFloat($(this).val().replaceAll('.', ''))*0.02).toFixed(0)));
    //     }
        
    // });

    $("#ppn").keyup(function(){
        if($(this).val()!=""){
            $(this).val(addCommas(parseFloat($(this).val().replaceAll('.', '')).toFixed(0)));
        }
        
    });

    $("#pph23").keyup(function(){
        if($(this).val()!=""){
            $(this).val(addCommas(parseFloat($(this).val().replaceAll('.', '')).toFixed(0)));
        }
        
    });

    $('#tanggal').datetimepicker({
        format: 'DD-MM-YYYY'
    });

    $('#stanggalpelunasan').hide();

    $('#tanggal_pelunasan').datetimepicker({
        format: 'DD-MM-YYYY'
    });

    $('#status').on('change', function() {
        if($(this).val()=="lunas"){
            $('#stanggalpelunasan').show();
        }else{
            $('#stanggalpelunasan').hide();
        }
    });

    var formMessages = $('#form-messages');

    tableproject = $('.data-table-project').DataTable({
        processing: true,
        serverSide: true,
        searching: true, 
        paging: true, 
        info: true,
        responsive: true,
        pageLength : 3,
        lengthMenu: [[3, 6, 18], [3, 6, 18]],
        ajax: {
            "url": "{{ url('invoice/dataproject') }}",
            "type": "GET",
            "data": function(d){
                d.idproject = $('#idproject').val();
            }
        },
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'select_orders', name: 'select_orders', orderable: false, searchable: false},
            {data: 'nama_perusahaan', name: 'nama_perusahaan'},
            {data: 'pekerjaan', name: 'pekerjaan'},
            {data: 'rentang_waktu_awal', name: 'rentang_waktu_awal', render: function(data, type, row){
                    return '<b>'+moment(data).format("DD-MM-YYYY")+'</b>';
                }
            },
            {data: 'rentang_waktu_akhir', name: 'rentang_waktu_akhir', render: function(data, type, row){
                    return '<b>'+moment(data).format("DD-MM-YYYY")+'</b>';
                }
            },
            {data: 'keterangan', name: 'keterangan'},
            {data: 'status', name: 'status', render: function(data, type, row){
                    if(data=="sedang berlangsung"){
                        return '<span class="badge badge-dark p-2">Sedang Berlangsung</span>';
                    }else if(data=="pending"){
                        return '<span class="badge badge-warning p-2">Pending</span>';
                    }else if(data=="dokumen_complete"){
                        return '<span class="badge badge-primary p-2">Dokumen Complete</span>';
                    }else{
                        return '';
                    }
                }
            },
        ],
        order: [[4, 'asc']]
    });

    $('#ckall').on('click', function(){
      var rows = tablesiswa.rows({ 'search': 'applied' }).nodes();
      $('input[type="checkbox"]', rows).prop('checked', this.checked);
    });

    function isNumber(evt) {
        evt = (evt) ? evt : window.event;
        var charCode = (evt.which) ? evt.which : evt.keyCode;
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
            return false;
        }
        return true;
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

    function sumSubTotal(){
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

    function sumSubTotalTanpaPpn(){
        var subtotal = 0;
        $('.texttotal').each(function() {
            // Convert value to a number before adding
            subtotal += Number($(this).val().replaceAll('.', '')); 
            $('#subtotal').val(addCommas(parseFloat(subtotal)));

            $("#ppn").val(addCommas((parseFloat($('#subtotal').val().replaceAll('.', ''))*0).toFixed(0)));
            $("#grandtotal").val(addCommas((parseFloat($('#subtotal').val().replaceAll('.', '')) + parseFloat($("#ppn").val().replaceAll('.', '')) - parseFloat($("#pph23").val().replaceAll('.', ''))).toFixed(0)));
        });
    }

    function sumSubTotalTanpaPph23(){
        var subtotal = 0;
        $('.texttotal').each(function() {
            // Convert value to a number before adding
            subtotal += Number($(this).val().replaceAll('.', '')); 
            $('#subtotal').val(addCommas(parseFloat(subtotal)));

            $("#pph23").val(addCommas((parseFloat($('#subtotal').val().replaceAll('.', ''))*0).toFixed(0)));
            $("#grandtotal").val(addCommas((parseFloat($('#subtotal').val().replaceAll('.', '')) + parseFloat($("#ppn").val().replaceAll('.', '')) - parseFloat($("#pph23").val().replaceAll('.', ''))).toFixed(0)));
        });
    }
});
</script>