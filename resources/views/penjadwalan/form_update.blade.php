<style>
    .borderless td, .borderless th {
        border: none;
        padding: 5px;
    }   

    /* Input field */
    .select2-selection__rendered { color: #000; }
        
    /* Around the search field */
    .select2-search { color: #000; }
        
    /* Search field */
    .select2-search input { color: #000; }
        
    /* Each result */
    .select2-results { color: #000; }
        
    /* Higlighted (hover) result */
    .select2-results__option--highlighted { color: #000; }
        
    /* Selected option */
    .select2-results__option[aria-selected=true] { color: #000; }
</style>
<form id="form">
    {!! html()->hidden('id')->id('id') !!}

    <div class="card-body">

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
                        {{-- <div class="form-group">
                            {!! html()->label('Pembuka: *') !!}
                            {!! html()->textarea('label_header')->class("form-control rows=3") !!}
                        </div> --}}

                        <div class="form-group">
                            {!! html()->label('Tanggal: *') !!}
                            <div class="input-group date" data-target-input="nearest">
                                {!! html()->text('stanggal', date('d-m-Y'))->class("form-control datetimepicker-input stanggal")->id('stanggal')->data('target', '#stanggal')->data('toggle', 'datetimepicker') !!}
                                <div class="input-group-append" data-target="#stanggal" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>

                        <table class="table table-bordered" id="dynamic_field"> 
                            <thead>
                                <tr>
                                    <th width="35%">Personil</th>
                                    <th width="25%">Pekerjaan</th>
                                    <th width="20%">Lokasi</th>
                                    <th width="15%">Waktu</th>
                                    <th style="width:5%" colspan="2"></th>
                                </tr> 
                            </thead>
                            <tbody>
                            
                            </tbody>
                            <tbody class="formpenjadwalan"></tbody>
                            
                                
                                
                        </table>  
                        {{-- <hr>
                        <div class="form-group">
                            {!! html()->label('Penutup: *') !!}
                            {!! html()->textarea('label_footer')->class("form-control rows=3") !!}
                        </div> --}}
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

    $('#nclient0').select2({ dropdownParent: $("#clienttd0") });
    $('#personil0').select2({ dropdownParent: $("#personiltd0") });
    $('#ndaerahproject0').select2({ dropdownParent: $("#daerahprojecttd0") });

    $('#stanggalpekerjaan0').datetimepicker({
        format: 'DD-MM-YYYY'
    });

    $('#swaktu0').datetimepicker({
        use24hours: true,
        format: 'HH:mm'    
    });

    // $(document).on('change.datetimepicker', '.selectedtanggalpekerjaan', function(){
    //     alert("test");
    // });

    $("#stanggalpekerjaan0").on('change.datetimepicker', function(e) {
        var select_id = $("#stanggalpekerjaan0").data("val");
        $('.pekerjaan0').find('.htanggalpekerjaan').val($('#stanggalpekerjaan0').val());
    //    alert($('.pekerjaan0').find('.htanggalpekerjaan').val());
    });

    $("#swaktu0").on('change.datetimepicker', function(e) {
        var select_id = $("#swaktu0").data("val");
        $('.penjadwalan0').find('.hwaktu0').val($('#swaktu0').val());
        // alert($('.penjadwalan0').find('input[type="text"]').val());
    });

    var postURL = "<?php echo url('addmore'); ?>";
    var i=1;  

    $('#add').click(function(){  
        jumlahpekerjaan = jumlahpekerjaan+1;
        i++;  
        nitem++;
        nsubitem++;
        jumlahpekerjaan++;

        $('.formpenjadwalan').last().after(`
            <tbody id="row`+jumlahpekerjaan+`" style="border:none; !important">
                <tr><td colspan="4" style="border:none; !important"><hr style="border: none; height: 3px; background-color: #000;"></td></tr>
                <tr>
                    <td class="bg-secondary" colspan="2" id="clienttd`+jumlahpekerjaan+`">
                        {!! html()->select('sclient[`+nitem+`]')
                                ->options($dataclient)
                                ->placeholder("Client")
                                ->class('form-control custom-select selectclient')
                                ->id('nclient`+jumlahpekerjaan+`')
                                ->data('val', '`+jumlahpekerjaan+`') !!}
                            <span class="text-danger" id="sclient_`+nitem+`"></span>
                    </td>
                    <td class="bg-secondary" id="daerahprojecttd`+jumlahpekerjaan+`">
                        {!! html()->select('sdaerahproject[`+nitem+`]')
                                ->options($datadaerahproject)
                                ->placeholder("Daerah Project")
                                ->class('form-control custom-select selectdaerahproject')
                                ->id('ndaerahproject`+jumlahpekerjaan+`')
                                ->data('val', '`+jumlahpekerjaan+`') !!}
                            <span class="text-danger" id="sdaerahproject_`+nitem+`"></span>
                    </td>
                    <td class="bg-secondary" id="waktutd`+jumlahpekerjaan+`">
                        {!! html()->select('swaktu[`+nitem+`]')
                            ->options(['00:00' => '00:00', '01:00' => '01:00', '02:00' => '02:00', '03:00' => '03:00', '04:00' => '04:00', '05:00' => '05:00', '06:00' => '06:00', '07:00' => '07:00', '08:00' => '08:00', '09:00' => '09:00', '10:00' => '10:00', '11:00' => '11:00', '12:00' => '12:00', '13:00' => '13:00', '14:00' => '14:00', '15:00' => '15:00', '16:00' => '16:00', '17:00' => '17:00', '18:00' => '18:00', '19:00' => '19:00', '20:00' => '20:00', '21:00' => '21:00', '22:00' => '22:00', '23:00' => '23:00'])
                            ->placeholder("09:00")
                            ->class('form-control custom-select selectwaktu')
                            ->style('color:black;')
                            ->id('nwaktu`+jumlahpekerjaan+`')
                            ->data('val', '`+jumlahpekerjaan+`') !!}
                        <span class="text-danger" id="swaktu_`+nitem+`"></span>
                    </td>
                    <td colspan="2" align="center"><button type="button" name="remove" id="`+jumlahpekerjaan+`" class="btn btn-danger btn_remove">x</button></td>
                </tr>
                <tbody id="dynamic_field_des`+jumlahpekerjaan+`">
                    <tr>
                        <td colspan="5">
                            {!! html()->text('sketerangan[`+nsubitem+`]')->class("form-control selectketerangan")->placeholder('Keterangan')->data('val', '`+jumlahpekerjaan+`')->id('sketerangan`+jumlahpekerjaan+`') !!}
                        </td>
                    </tr>
                    <tr class="borderless penjadwalan`+jumlahpekerjaan+`">
                        {!! html()->hidden('arrval[]', "`+nsubitem+`")->id('arrval`+jumlahpekerjaan+`') !!}
                        {!! html()->hidden('waktu[`+nsubitem+`]')->id('waktu`+jumlahpekerjaan+`')->class('hwaktu`+jumlahpekerjaan+`') !!}
                        {!! html()->hidden('client[`+nsubitem+`]')->id('client`+jumlahpekerjaan+`')->class('hclient`+jumlahpekerjaan+`') !!}
                        {!! html()->hidden('daerahproject[`+nsubitem+`]')->id('daerahproject`+jumlahpekerjaan+`')->class('hdaerahproject`+jumlahpekerjaan+`') !!}
                        {!! html()->hidden('keterangan[`+nsubitem+`]')->id('keterangan`+jumlahpekerjaan+`')->class('hketerangan`+jumlahpekerjaan+`') !!}
                        {!! html()->hidden('tanggal[`+nsubitem+`]')->id('tanggal`+jumlahpekerjaan+`')->class('htanggal') !!}
                        
                        <td id="personiltd`+nsubitem+`" width="35%">
                            {!! html()->select('personil[`+nsubitem+`]')
                                ->options($datapersonil)
                                ->placeholder("Personil")
                                ->class('form-control custom-select')
                                ->style('width:100%')
                                ->id('personil`+nsubitem+`') !!}
                            <span class="text-danger" id="personil_`+nsubitem+`"></span>
                        </td>
                        <td id="pekerjaantd`+nsubitem+`" width="25%">
                            
                            {!! html()->select('pekerjaan[`+nsubitem+`]')
                                ->options($datapekerjaan)
                                ->placeholder("Pekerjaan")
                                ->class('form-control custom-select')
                                 ->style('width:100%')
                                ->id('pekerjaan`+nsubitem+`') !!}
                            <span class="text-danger" id="pekerjaan_`+nsubitem+`"></span>
                        </td>
                        <td><button type="button" name="adddes" id="`+jumlahpekerjaan+`" class="btn btn-success btn_add">+</button></td>
                        <td width="5%" colspan="2">&nbsp;</td>
                    </tr>
                </tbody>
            </tbody>
            <tbody class="formpenjadwalan"></tbody>`); 

            $('#nclient'+jumlahpekerjaan).select2({ dropdownParent: $('#clienttd'+jumlahpekerjaan) });
            $('#ndaerahproject'+jumlahpekerjaan).select2({ dropdownParent: $('#daerahprojecttd'+jumlahpekerjaan) });
            $('#personil'+nsubitem).select2({ dropdownParent: $('#personiltd'+nsubitem) });
            $('#pekerjaan'+nsubitem).select2({ dropdownParent: $('#pekerjaantd'+nsubitem) });
            $('#nwaktu'+jumlahpekerjaan).select2({ dropdownParent: $("#waktutd"+jumlahpekerjaan) });
            $('#nwaktu'+jumlahpekerjaan).val('09:00');
        
            $('#waktu'+jumlahpekerjaan).val('09:00');
            $('#tanggal'+jumlahpekerjaan).val($('#stanggal').val());
        
            // $('#swaktu'+jumlahpekerjaan).datetimepicker({
            //     use24hours: true,
            //     format: 'HH:mm'
            // });

            $("#sketerangan"+jumlahpekerjaan).on("keyup", function(event) {
                var selectedValue = $(this).val();
                var select_id = $(this).data("val");
                $('.penjadwalan'+select_id).find('.hketerangan'+select_id).val(selectedValue);
            });

            // $("#swaktu"+jumlahpekerjaan).on('change.datetimepicker', function(e) {
            //     var select_id = $("#swaktu"+jumlahpekerjaan).data("val");
            //     $('.penjadwalan'+select_id).find('.hwaktu'+select_id).val($('#swaktu'+jumlahpekerjaan).val());
            // });

        // $("#tanggalpekerjaan"+nsubitem).val($('#stanggalpekerjaan'+i).val());

        // $("#stanggalpekerjaan"+i).on('change.datetimepicker', function(e) {
        //     var select_id = $("#stanggalpekerjaan"+i).data('val');
        //     $('.pekerjaan'+select_id).find('.htanggalpekerjaan').val($('#stanggalpekerjaan'+select_id).val());
        // });

        // $('#dynamic_field').append('<tr id="row'+i+'" class="dynamic-added"><td><input type="text" name="name[]" placeholder="Enter your Name" class="form-control name_list" /></td><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>');  
    });  

    // let j = 0;
    // $('#addlainnya').click(function(){  
    //     j++;  

    //     $('#lain_field_des').append(`
    //         <tr class="borderless lainnya`+j+`">
    //             <td colspan="2">                
    //                 {!! html()->select('deskripsilainnya[]')
    //                     ->options($datadeskripsilainnya)
    //                     ->placeholder("Pilih")
    //                     ->class('form-control custom-select')
    //                     ->id('deskripsilainnya`+j+`') !!}
    //                 <span class="text-danger" id="deskripsilainnya_`+j+`"></span>
    //             </td>
    //             <td>{!! html()->select('jenis[]')
    //                 ->options(['diskon' => 'Diskon', 'nominal' => 'Nominal'])
    //                 ->placeholder("Pilih")
    //                 ->class('form-control custom-select')
    //                 ->id('jenis`+j+`') !!}
    //                 <span class="text-danger" id="jenis_`+j+`"></span>
    //             <td width="15%">
    //                 {!! html()->text('hargalainnya[]')->class('form-control texthargalainnya')->id("hargalainnya`+j+`")->data('val', '`+j+`') !!}
    //                 <span class="text-danger" id="hargalainnya_`+j+`"></span>
    //             </td>
    //             <td width="15%">
    //                 {!! html()->text('totallainnya[]')->class('form-control texttotallainnya')->id("totallainnya`+j+`")->data('val', '`+j+`')->attribute('readonly', 'readonly') !!}
    //                 <span class="text-danger" id="totallainnya_`+j+`"></span>
    //             </td>
    //             <td width="5%"><button type="button" name="removelainnya" id="`+j+`" class="btn btn-danger btn_removelainya">x</button></td>
    //         </tr>
    //     `); 

    //     // $('#dynamic_field').append('<tr id="row'+i+'" class="dynamic-added"><td><input type="text" name="name[]" placeholder="Enter your Name" class="form-control name_list" /></td><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>');  
    // });  

    $("#stanggal").on('change.datetimepicker', function(e) {
        $('.htanggal').val($('#stanggal').val());
    });

    $(document).on('click', '.btn_removelainya', function(){  
        var button_id = $(this).attr("id");   
        $('.lainnya'+button_id+'').remove();  
    }); 

    $(document).on('change', '.selectclient', function(){
        
        var selectedValue = $(this).val();
        var select_id = $(this).data("val");
        $('.penjadwalan'+select_id).find('.hclient'+select_id).val(selectedValue);
        // console.log('Selected Value:', selectedValue);
    });

    $(document).on('change', '.selectdaerahproject', function(){
        var selectedValue = $(this).val();
        var select_id = $(this).data("val");
        $('.penjadwalan'+select_id).find('.hdaerahproject'+select_id).val(selectedValue);
        // console.log('Selected Value:', selectedValue);
    });

    $(document).on('change', '.selectwaktu', function(){
        var selectedValue = $(this).val();
        var select_id = $(this).data("val");
        $('.penjadwalan'+select_id).find('.hwaktu'+select_id).val(selectedValue);
        // console.log('Selected Value:', selectedValue);
    });

    $("#sketerangan0").on("keyup", function(event) {
        var selectedValue = $(this).val();
        var select_id = $(this).data("val");
        $('.penjadwalan'+select_id).find('.hketerangan'+select_id).val(selectedValue);
    });

    $(document).on('keyup', '.selectketerangan', function(){
        var selectedValue = $(this).val();
        var select_id = $(this).data("val");
        $('.penjadwalan'+select_id).find('.hketerangan'+select_id).val(selectedValue);
        console.log('Selected Value:', selectedValue);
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


    $('#stanggal').datetimepicker({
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
});
</script>