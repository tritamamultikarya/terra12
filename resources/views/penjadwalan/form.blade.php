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


    /* .select2-container {
        z-index: 9999 !important;
    } */

</style>
<form id="form">
    {!! html()->hidden('id')->id('id') !!}
    {!! html()->hidden('idproject')->id('idproject') !!}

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
                    {{-- {{ html()->checkbox('cktanggalkemarin', false, 'yes')->id('cktanggalkemarin') }} Ambil data dari tanggal kemarin<br> --}}
                    <div class="form-group">
                        {!! html()->label('Ambil data dari tanggal kemarin: *') !!}
                        <div class="input-group date" data-target-input="nearest">
                            {!! html()->text('daritanggal', date('d-m-Y'))->class("form-control datetimepicker-input daritanggal")->id('daritanggal')->data('target', '#daritanggal')->data('toggle', 'datetimepicker') !!}
                            <div class="input-group-append" data-target="#daritanggal" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>
                    </div>
                    <hr>

                    <div class="form-group">
                        {!! html()->label('Tanggal: *') !!}
                        <div class="input-group date" data-target-input="nearest">
                            {!! html()->text('stanggal', date('d-m-Y'))->class("form-control datetimepicker-input stanggal")->id('stanggal')->data('target', '#stanggal')->data('toggle', 'datetimepicker') !!}
                            <div class="input-group-append" data-target="#stanggal" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive" id="load-form">  
                        {{-- <div class="form-group">
                            {!! html()->label('Pembuka: *') !!}
                            {!! html()->textarea('label_header')->class("form-control rows=3") !!}
                        </div> --}}

                        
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
                                <tr>  
                                     {{-- <td width="5%" class="bg-secondary">
                                        <div class="input-group date" id="i" data-target-input="nearest">
                                            {!! html()->text('stanggalpekerjaan[0]', date('d-m-Y'))->class("form-control datetimepicker-input selectedtanggalpekerjaan")->id('stanggalpekerjaan0')->data('target', '#stanggalpekerjaan0')->data('toggle', 'datetimepicker')->data('val', '0') !!}
                                            <div class="input-group-append" data-target="#stanggalpekerjaan0" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>

                                        <span class="text-danger" id="stanggalpekerjaan_0"></span>
                                    </td> --}}
                                    <td class="bg-secondary" colspan="2" id="clienttd0">
                                        {!! html()->select('sclient[0]')
                                                ->options($dataclient)
                                                ->placeholder("Client")
                                                ->class('form-control custom-select selectclient')
                                                ->id('nclient0')
                                                ->style('width:100%')
                                                ->data('val', '0') !!}
                                            <span class="text-danger" id="sclient_0"></span>
                                    </td>
                                    <td class="bg-secondary" id="daerahprojecttd0">
                                        {!! html()->select('sdaerahproject[0]')
                                                ->options($datadaerahproject)
                                                ->placeholder("Daerah Project")
                                                ->class('form-control custom-select selectdaerahproject')
                                                ->id('ndaerahproject0')
                                                ->style('width:100%')
                                                ->data('val', '0') !!}
                                            <span class="text-danger" id="sdaerahproject_0"></span>
                                    </td>
                                    <td class="bg-secondary" id="waktutd0">
                                        {!! html()->select('swaktu[0]')
                                            ->options(['00:00' => '00:00', '01:00' => '01:00', '02:00' => '02:00', '03:00' => '03:00', '04:00' => '04:00', '05:00' => '05:00', '06:00' => '06:00', '07:00' => '07:00', '08:00' => '08:00', '09:00' => '09:00', '10:00' => '10:00', '11:00' => '11:00', '12:00' => '12:00', '13:00' => '13:00', '14:00' => '14:00', '15:00' => '15:00', '16:00' => '16:00', '17:00' => '17:00', '18:00' => '18:00', '19:00' => '19:00', '20:00' => '20:00', '21:00' => '21:00', '22:00' => '22:00', '23:00' => '23:00'])
                                            ->placeholder("09:00")
                                            ->class('form-control custom-select selectwaktu')
                                            ->style('color:black;')
                                            ->id('nwaktu0')
                                            ->data('val', '0') !!}
                                        <span class="text-danger" id="swaktu_0"></span>
                                    </td>
                                    {{-- <td class="bg-secondary" id="waktutd0">
                                        <div class="input-group date" data-target-input="nearest">
                                            {!! html()->text('swaktu[0]', '09:00')->class("form-control datetimepicker-input swaktu")->id('swaktu0')->data('target', '#swaktu0')->data('toggle', 'datetimepicker')->data('val', '0') !!}
                                            <div class="input-group-append" data-target="#swaktu0" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </td> --}}
                                    <td colspan="2" align="center"><button type="button" name="add" id="add" class="btn btn-success">+</button></td>  
                                </tr>  
                                
                                <tbody id="dynamic_field_des0">
                                    <tr>
                                        <td colspan="5">
                                            {!! html()->text('sketerangan[]')->class("form-control")->placeholder('Keterangan')->data('val', '0')->id('sketerangan0') !!}
                                        </td>
                                    </tr>
                                    <tr class="borderless penjadwalan0">

                                        {!! html()->hidden('arrval[]', "0")->id('arrval0') !!}
                                        {!! html()->hidden('waktu[]', '09:00')->id('waktu0')->class('hwaktu0') !!}
                                        {!! html()->hidden('client[]')->id('client0')->class('hclient0') !!}
                                        {!! html()->hidden('daerahproject[]')->id('daerahproject0')->class('hdaerahproject0') !!}
                                        {!! html()->hidden('keterangan[]')->id('keterangan0')->class('hketerangan0') !!}
                                        {!! html()->hidden('tanggal[]')->id('tanggal0')->class('htanggal') !!}

                                        <td id="personiltd0" width="35%">
                                            {!! html()->select('personil[]')
                                                ->options($datapersonil)
                                                ->placeholder("Personil")
                                                ->class('form-control custom-select')
                                                ->style('width:100%')
                                                ->id('personil0') !!}
                                            <span class="text-danger" id="personil_0"></span>
                                        </td>
                                        <td width="25%" id="pekerjaantd0">
                                            {!! html()->select('pekerjaan[]')
                                                ->options($datapekerjaan)
                                                ->placeholder("Pekerjaan")
                                                ->class('form-control custom-select')
                                                ->style('width:100%')
                                                ->id('pekerjaan0') !!}
                                            <span class="text-danger" id="pekerjaan_0"></span>
                                        </td>
                                        
                                        <td colspan="3"><button type="button" name="adddes" id="0" class="btn btn-success btn_add">+</button></td>
                                        {{-- <td width="5%">&nbsp;</td> --}}
                                    </tr>
                                    
                                </tbody>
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

    $('#nclient0').select2({ dropdownParent: $("#clienttd0"),  });
    $('#ndaerahproject0').select2({ dropdownParent: $("#daerahprojecttd0") });
    $('#personil0').select2({ dropdownParent: $("#personiltd0") });
    $('#pekerjaan0').select2({ dropdownParent: $("#pekerjaantd0") });
    $('#nwaktu0').select2({ dropdownParent: $("#waktutd0") });
    $('#nwaktu0').val('09:00');

    $('#stanggalpekerjaan0').datetimepicker({
        format: 'DD-MM-YYYY'
    });

    // $('#swaktu0').datetimepicker({
    //     use24hours: true,
    //     format: 'HH:mm'    
    // });

    $('#daritanggal').datetimepicker({
       format: 'DD-MM-YYYY'
    });


    // $(document).on('change.datetimepicker', '.selectedtanggalpekerjaan', function(){
    //     alert("test");
    // });

    $("#stanggalpekerjaan0").on('change.datetimepicker', function(e) {
        var select_id = $("#stanggalpekerjaan0").data("val");
        $('.pekerjaan0').find('.htanggalpekerjaan').val($('#stanggalpekerjaan0').val());
    //    alert($('.pekerjaan0').find('.htanggalpekerjaan').val());
    });

    // $("#swaktu0").on('change.datetimepicker', function(e) {
    //     var select_id = $("#swaktu0").data("val");
    //     $('.penjadwalan0').find('.hwaktu0').val($('#swaktu0').val());
    //     // alert($('.penjadwalan0').find('input[type="text"]').val());
    // });

    var postURL = "<?php echo url('addmore'); ?>";
    var i=1;  

    // $('#cktanggalkemarin').change(function() {
    //     alert('tes');

    // });

    $("#daritanggal").on('change.datetimepicker', function(e) {
        $('#load-form').html("<span class='text-danger h5 text-center'>Loading...</span>");
            let tanggal = $('#daritanggal').val();
            // alert(tanggal);
            // $('#btnsimpan').show();
            
            $.get("{{ url('penjadwalan') }}" +'/' + tanggal +'/edittanggal', function (data) {
                // $('.modal-title').html("Edit Jadwal Pekerjaan# "+id);
                $('#load-form').load("{{ url('penjadwalan/update-multiple') }}", function(){
                    
                    // $('#id').val(id);  

                    $('#mtanggal').val(tanggal);
                    // console.log(data);

                    // console.log(data.data.tanggal);


                    const arrdataclient = [...new Set(data.dataclient.map(item => item.idclient))];
                    // const arrtanggalpekerjaan = [...new Set(data[0].invoicedetail.map(item => item.tanggal_pekerjaan))];

                    for (let h = 0; h < data.dataclient.length; h++) {
                        const index = data.datapersonil.findIndex(obj => obj.idclient === arrdataclient[h]);
                        //    console.log(index);
                        
                        $('#dynamic_field').append(`
                            <tbody id="row`+h+`">
                            `+(h==0?``:`<tr><td colspan="4" style="border:none; !important"><hr style="border: none; height: 3px; background-color: #000;"></td></tr>`+``)+`
                            <tr>
                                <td class="bg-secondary" colspan="2" id="clienttd`+h+`">
                                    {!! html()->select('sclient[`+h+`]')
                                            ->options($dataclient)
                                            ->placeholder("Client")
                                            ->class('form-control custom-select selectclient')
                                            ->id('nclient`+h+`')
                                            ->data('val', '`+h+`') !!}
                                        <span class="text-danger" id="sclient_`+h+`"></span>
                                </td>
                                <td class="bg-secondary" id="daerahprojecttd`+h+`">
                                    {!! html()->select('sdaerahproject[`+h+`]')
                                            ->options($datadaerahproject)
                                            ->placeholder("Daerah Project")
                                            ->class('form-control custom-select selectdaerahproject')
                                            ->id('ndaerahproject`+h+`')
                                            ->data('val', '`+h+`') !!}
                                        <span class="text-danger" id="sdaerahproject_`+h+`"></span>
                                </td>
                                <td class="bg-secondary" id="waktutd`+h+`">
                                    {!! html()->select('swaktu[`+h+`]')
                                            ->options(['00:00' => '00:00', '01:00' => '01:00', '02:00' => '02:00', '03:00' => '03:00', '04:00' => '04:00', '05:00' => '05:00', '06:00' => '06:00', '07:00' => '07:00', '08:00' => '08:00', '09:00' => '09:00', '10:00' => '10:00', '11:00' => '11:00', '12:00' => '12:00', '13:00' => '13:00', '14:00' => '14:00', '15:00' => '15:00', '16:00' => '16:00', '17:00' => '17:00', '18:00' => '18:00', '19:00' => '19:00', '20:00' => '20:00', '21:00' => '21:00', '22:00' => '22:00', '23:00' => '23:00'])
                                            ->placeholder("09:00")
                                            ->class('form-control custom-select selectwaktu')
                                            ->style('color:black;')
                                            ->id('nwaktu`+h+`')
                                            ->data('val', '`+h+`') !!}
                                        <span class="text-danger" id="swaktu_`+h+`"></span>
                                </td>
                                
                                <td>`+(h==0?`<button type="button" name="add" id="add" class="btn btn-success">+</button>`:`<button type="button" name="remove" id="`+h+`" class="btn btn-danger btn_remove">x</button>`)+`</td>
                            </tr>
                            <tbody id="dynamic_field_des`+h+`">
                                <tr>
                                    <td colspan="5">
                                        {!! html()->text('sketerangan[]')->class("form-control selectketerangan")->placeholder('Keterangan')->data('val', '`+h+`')->id('sketerangan`+h+`') !!}
                                    </td>
                                </tr>
                            </tbody>
                            <tbody class="formpenjadwalan"></tbody>
                        </tbody>`); 

                        // console.log(data.dataclient[0].idclient);
                        // console.log(data);
                        
                        for (let j = 0; j < data.datapersonil.length; j++) {
                            if(data.datapersonil[j].idclient==arrdataclient[h]){
                                const index = data.datapersonil.findIndex(obj => obj.idclient === data.datapersonil[j].idclient);
                                // console.log(index);
                                
                                // alert(nsubitem);
                                $('#dynamic_field_des'+h).append(`
                                    <tr id="rowdes`+h+``+j+`" class="borderless penjadwalan`+h+`">
                                        {!! html()->hidden('arrval[]', "`+nsubitem+`")->id('arrval`+h+`') !!}
                                        {!! html()->hidden('waktu[`+nsubitem+`]', '09:00')->id('waktu`+nsubitem+`')->class('hwaktu`+h+`') !!}
                                        {!! html()->hidden('client[`+nsubitem+`]','')->id('client`+nsubitem+`')->class('hclient`+h+`') !!}
                                        {!! html()->hidden('daerahproject[`+nsubitem+`]','')->id('daerahproject`+nsubitem+`')->class('hdaerahproject`+h+`') !!}
                                        {!! html()->hidden('keterangan[`+nsubitem+`]')->id('keterangan`+nsubitem+`')->class('hketerangan`+h+`') !!}
                                        {!! html()->hidden('tanggal[`+nsubitem+`]')->id('tanggal`+nsubitem+`')->class('htanggal') !!}
                                        
                                        <td id="personiltd`+nsubitem+`" width="35%">
                                            {!! html()->select('personil[`+nsubitem+`]')
                                                ->options($datapersonil)
                                                ->placeholder("Personil")
                                                ->class('form-control custom-select')
                                                ->id('personil`+nsubitem+`') !!}
                                            <span class="text-danger" id="personil_`+nsubitem+`"></span>
                                        </td>

                                        <td width="25%" id="pekerjaantd`+nsubitem+`">
                                            {!! html()->select('pekerjaan[`+nsubitem+`]')
                                                ->options($datapekerjaan)
                                                ->placeholder("Pekerjaan")
                                                ->class('form-control custom-select')
                                                ->id('pekerjaan`+nsubitem+`') !!}
                                            <span class="text-danger" id="pekerjaan_`+nsubitem+`"></span>
                                        </td>
                                        
                                        <td>`+(j==index?`<button type="button" name="adddes" id="`+h+`" class="btn btn-success btn_add">+</button>`:`<button type="button" name="remove" id="`+h+``+j+`" class="btn btn-danger btn_removedes">x</button>`)+`</td>
                                        <td width="5%">&nbsp;</td>
                                    </tr>
                                `);

                                // $('#arrval'+nsubitem).val(data.datapersonil[j].idpekerjaan);
                                $('#client'+nsubitem).val(data.datapersonil[j].idclient);
                                $('#daerahproject'+nsubitem).val(data.datapersonil[j].iddaerahproject);
                                $('#waktu'+nsubitem).val(data.datapersonil[j].waktu);
                                $('#keterangan'+nsubitem).val(data.datapersonil[j].keterangan);
                                $('#personil'+nsubitem).val(data.datapersonil[j].idpersonil);
                                $('#pekerjaan'+nsubitem).val(data.datapersonil[j].idpekerjaan);
                                $('#tanggal'+nsubitem).val(data.datapersonil[j].tanggal);
                                // $('#total'+i+''+j).val(addCommas(data[0].invoicedetail[j].total_harga));
                                // $('#tanggalpekerjaan'+i+''+j).val(formatDate(data[0].invoicedetail[j].tanggal_pekerjaan));
                                $('#personil'+nsubitem).select2({ dropdownParent: $('#personiltd'+nsubitem) });
                                $('#pekerjaan'+nsubitem).select2({ dropdownParent: $('#pekerjaantd'+nsubitem) });
                                
                                nsubitem++;
                            }
                        }

                        $('#nclient'+h).val(data.dataclient[h].idclient);  
                        $('#ndaerahproject'+h).val(data.dataclient[h].iddaerahproject);
                        $('#swaktu'+h).val(data.dataclient[h].waktu);  
                        $('#sketerangan'+h).val(data.dataclient[h].keterangan);
                        
                        $('#swaktu'+h).datetimepicker({
                            use24hours: true,
                            format: 'HH:mm' 
                        });

                        $('#ndaerahproject'+h).select2({ dropdownParent: $('#daerahprojecttd'+h) });
                        $('#nclient'+h).select2({ dropdownParent: $('#clienttd'+h) });

                        $("#swaktu"+h).on('change.datetimepicker', function(e) {
                            var select_id = $("#swaktu"+h).data("val");
                            // alert(select_id+" - "+$('#swaktu'+h).val());
                            $('.penjadwalan'+select_id).find('.hwaktu'+select_id).val($('#swaktu'+h).val());
                        });

                        jumlahpekerjaan++;
                        
                        nitem++;
                        i++;
                        
                    }
                });
            });
    });

    $('#cktanggalkemarin').change(function() {
        if (this.checked) {
            // clearMessage();
            $('#load-form').html("<span class='text-danger h5 text-center'>Loading...</span>");
            let tanggal = $('#stanggal').val();
            // alert(tanggal);
            // $('#btnsimpan').show();
            
            $.get("{{ url('penjadwalan') }}" +'/' + tanggal +'/edittanggal', function (data) {
                // $('.modal-title').html("Edit Jadwal Pekerjaan# "+id);
                $('#load-form').load("{{ url('penjadwalan/update-multiple') }}", function(){
                    
                    // $('#id').val(id);  

                    $('#mtanggal').val(tanggal);
                    // console.log(data);

                    // console.log(data.data.tanggal);


                    const arrdataclient = [...new Set(data.dataclient.map(item => item.idclient))];
                    // const arrtanggalpekerjaan = [...new Set(data[0].invoicedetail.map(item => item.tanggal_pekerjaan))];

                    for (let h = 0; h < data.dataclient.length; h++) {
                    const index = data.datapersonil.findIndex(obj => obj.idclient === arrdataclient[h]);
                    //    console.log(index);
                    
                    $('#dynamic_field').append(`
                        <tbody id="row`+h+`">
                            `+(h==0?``:`<tr><td colspan="4" style="border:none; !important"><hr style="border: none; height: 3px; background-color: #000;"></td></tr>`+``)+`
                            <tr>
                                <td class="bg-secondary" colspan="2" id="clienttd`+h+`">
                                    {!! html()->select('sclient[`+h+`]')
                                            ->options($dataclient)
                                            ->placeholder("Client")
                                            ->class('form-control custom-select selectclient')
                                            ->id('nclient`+h+`')
                                            ->data('val', '`+h+`') !!}
                                        <span class="text-danger" id="sclient_`+h+`"></span>
                                </td>
                                <td class="bg-secondary" id="daerahprojecttd`+h+`">
                                    {!! html()->select('sdaerahproject[`+h+`]')
                                            ->options($datadaerahproject)
                                            ->placeholder("Daerah Project")
                                            ->class('form-control custom-select selectdaerahproject')
                                            ->id('ndaerahproject`+h+`')
                                            ->data('val', '`+h+`') !!}
                                        <span class="text-danger" id="sdaerahproject_`+h+`"></span>
                                </td>
                                <td class="bg-secondary" id="waktutd`+h+`">
                                    {!! html()->select('swaktu[`+h+`]')
                                            ->options(['00:00' => '00:00', '01:00' => '01:00', '02:00' => '02:00', '03:00' => '03:00', '04:00' => '04:00', '05:00' => '05:00', '06:00' => '06:00', '07:00' => '07:00', '08:00' => '08:00', '09:00' => '09:00', '10:00' => '10:00', '11:00' => '11:00', '12:00' => '12:00', '13:00' => '13:00', '14:00' => '14:00', '15:00' => '15:00', '16:00' => '16:00', '17:00' => '17:00', '18:00' => '18:00', '19:00' => '19:00', '20:00' => '20:00', '21:00' => '21:00', '22:00' => '22:00', '23:00' => '23:00'])
                                            ->placeholder("Waktu")
                                            ->class('form-control custom-select selectwaktu')
                                            ->style('color:black;')
                                            ->id('nwaktu`+h+`')
                                            ->data('val', '`+h+`') !!}
                                        <span class="text-danger" id="swaktu_`+h+`"></span>
                                </td>
                                
                                <td>`+(h==0?`<button type="button" name="add" id="add" class="btn btn-success">+</button>`:`<button type="button" name="remove" id="`+h+`" class="btn btn-danger btn_remove">x</button>`)+`</td>
                            </tr>
                            <tbody id="dynamic_field_des`+h+`">
                                <tr>
                                    <td colspan="5">
                                        {!! html()->text('sketerangan[]')->class("form-control selectketerangan")->placeholder('Keterangan')->data('val', '`+h+`')->id('sketerangan`+h+`') !!}
                                    </td>
                                </tr>
                            </tbody>
                            <tbody class="formpenjadwalan"></tbody>
                        </tbody>`); 

                        // console.log(data.dataclient[0].idclient);
                        // console.log(data);
                        
                        for (let j = 0; j < data.datapersonil.length; j++) {
                            if(data.datapersonil[j].idclient==arrdataclient[h]){
                                const index = data.datapersonil.findIndex(obj => obj.idclient === data.datapersonil[j].idclient);
                                // console.log(index);
                                
                                // alert(nsubitem);
                                $('#dynamic_field_des'+h).append(`
                                    <tr id="rowdes`+h+``+j+`" class="borderless penjadwalan`+h+`">
                                        {!! html()->hidden('arrval[]', "`+nsubitem+`")->id('arrval`+h+`') !!}
                                        {!! html()->hidden('waktu[`+nsubitem+`]', '09:00')->id('waktu`+nsubitem+`')->class('hwaktu`+h+`') !!}
                                        {!! html()->hidden('client[`+nsubitem+`]','')->id('client`+nsubitem+`')->class('hclient`+h+`') !!}
                                        {!! html()->hidden('daerahproject[`+nsubitem+`]','')->id('daerahproject`+nsubitem+`')->class('hdaerahproject`+h+`') !!}
                                        {!! html()->hidden('keterangan[`+nsubitem+`]')->id('keterangan`+nsubitem+`')->class('hketerangan`+h+`') !!}
                                        {!! html()->hidden('tanggal[`+nsubitem+`]')->id('tanggal`+nsubitem+`')->class('htanggal') !!}
                                        
                                        <td id="personiltd`+nsubitem+`" width="35%">
                                            {!! html()->select('personil[`+nsubitem+`]')
                                                ->options($datapersonil)
                                                ->placeholder("Personil")
                                                ->class('form-control custom-select')
                                                ->id('personil`+nsubitem+`') !!}
                                            <span class="text-danger" id="personil_`+nsubitem+`"></span>
                                        </td>

                                        <td width="25%" id="pekerjaantd`+nsubitem+`">
                                            {!! html()->select('pekerjaan[`+nsubitem+`]')
                                                ->options($datapekerjaan)
                                                ->placeholder("Pekerjaan")
                                                ->class('form-control custom-select')
                                                ->id('pekerjaan`+nsubitem+`') !!}
                                            <span class="text-danger" id="pekerjaan_`+nsubitem+`"></span>
                                        </td>
                                        
                                        <td>`+(j==index?`<button type="button" name="adddes" id="`+h+`" class="btn btn-success btn_add">+</button>`:`<button type="button" name="remove" id="`+h+``+j+`" class="btn btn-danger btn_removedes">x</button>`)+`</td>
                                        <td width="5%">&nbsp;</td>
                                    </tr>
                                `);

                                // $('#arrval'+nsubitem).val(data.datapersonil[j].idpekerjaan);
                                $('#client'+nsubitem).val(data.datapersonil[j].idclient);
                                $('#daerahproject'+nsubitem).val(data.datapersonil[j].iddaerahproject);
                                $('#waktu'+nsubitem).val(data.datapersonil[j].waktu);
                                $('#keterangan'+nsubitem).val(data.datapersonil[j].keterangan);
                                $('#personil'+nsubitem).val(data.datapersonil[j].idpersonil);
                                $('#pekerjaan'+nsubitem).val(data.datapersonil[j].idpekerjaan);
                                $('#tanggal'+nsubitem).val(data.datapersonil[j].tanggal);
                                // $('#total'+i+''+j).val(addCommas(data[0].invoicedetail[j].total_harga));
                                // $('#tanggalpekerjaan'+i+''+j).val(formatDate(data[0].invoicedetail[j].tanggal_pekerjaan));
                                $('#personil'+nsubitem).select2({ dropdownParent: $('#personiltd'+nsubitem) });
                                $('#pekerjaan'+nsubitem).select2({ dropdownParent: $('#pekerjaantd'+nsubitem) });
                                
                                nsubitem++;
                            }
                        }

                        $('#nclient'+h).val(data.dataclient[h].idclient);  
                        $('#ndaerahproject'+h).val(data.dataclient[h].iddaerahproject);
                        $('#nwaktu'+h).val(data.dataclient[h].waktu);  
                        $('#sketerangan'+h).val(data.dataclient[h].keterangan);
                        
                        // $('#swaktu'+h).datetimepicker({
                        //     use24hours: true,
                        //     format: 'HH:mm' 
                        // });

                        $('#ndaerahproject'+h).select2({ dropdownParent: $('#daerahprojecttd'+h) });
                        $('#nclient'+h).select2({ dropdownParent: $('#clienttd'+h) });

                        // $("#swaktu"+h).on('change.datetimepicker', function(e) {
                        //     var select_id = $("#swaktu"+h).data("val");
                        //     $('.penjadwalan'+select_id).find('.hwaktu'+select_id).val($('#swaktu'+h).val());
                        // });

                        jumlahpekerjaan++;
                        
                        nitem++;
                        i++;
                        
                    }
                });
            });
        } else {
            $('#load-form').html("<span class='text-danger h5 text-center'>Loading...</span>");
            $('#load-form').load("{{ url('penjadwalan/form-utama') }}");
        }
    });

    $('#add').click(function(){  
        i++;  
        nitem++;
        nsubitem++;

        $('.formpenjadwalan').last().after(`
            <tbody id="row`+i+`" style="border:none; !important">
                <tr><td colspan="4" style="border:none; !important"><hr style="border: none; height: 3px; background-color: #000;"></td></tr>
                <tr>
                    <td class="bg-secondary" colspan="2" id="clienttd`+i+`">
                        {!! html()->select('sclient[`+nitem+`]')
                                ->options($dataclient)
                                ->placeholder("Client")
                                ->class('form-control custom-select selectclient')
                                ->id('nclient`+i+`')
                                ->style('color:black;')
                                ->data('val', '`+i+`') !!}
                            <span class="text-danger" id="sclient_`+nitem+`"></span>
                    </td>
                    <td class="bg-secondary" id="daerahprojecttd`+i+`">
                        {!! html()->select('sdaerahproject[`+nitem+`]')
                                ->options($datadaerahproject)
                                ->placeholder("Daerah Project")
                                ->class('form-control custom-select selectdaerahproject')
                                ->style('color:black;')
                                ->id('ndaerahproject`+i+`')
                                ->data('val', '`+i+`') !!}
                            <span class="text-danger" id="sdaerahproject_`+nitem+`"></span>
                    </td>
                    <td class="bg-secondary" id="waktutd`+i+`">
                        {!! html()->select('swaktu[`+nitem+`]')
                                ->options(['00:00' => '00:00', '01:00' => '01:00', '02:00' => '02:00', '03:00' => '03:00', '04:00' => '04:00', '05:00' => '05:00', '06:00' => '06:00', '07:00' => '07:00', '08:00' => '08:00', '09:00' => '09:00', '10:00' => '10:00', '11:00' => '11:00', '12:00' => '12:00', '13:00' => '13:00', '14:00' => '14:00', '15:00' => '15:00', '16:00' => '16:00', '17:00' => '17:00', '18:00' => '18:00', '19:00' => '19:00', '20:00' => '20:00', '21:00' => '21:00', '22:00' => '22:00', '23:00' => '23:00'])
                                ->placeholder("09:00")
                                ->class('form-control custom-select selectwaktu')
                                ->style('color:black;')
                                ->id('nwaktu`+i+`')
                                ->data('val', '`+i+`') !!}
                            <span class="text-danger" id="swaktu_`+nitem+`"></span>
                    </td>
                    
                    <td colspan="2" align="center"><button type="button" name="remove" id="`+i+`" class="btn btn-danger btn_remove">x</button></td>
                </tr>
                <tbody id="dynamic_field_des`+i+`">
                    <tr>
                        <td colspan="5">
                            {!! html()->text('sketerangan[`+nsubitem+`]')->class("form-control selectketerangan")->placeholder('Keterangan')->data('val', '`+i+`')->id('sketerangan`+i+`') !!}
                        </td>
                    </tr>
                    <tr class="borderless penjadwalan`+i+`">
                        {!! html()->hidden('arrval[]', "`+nsubitem+`")->id('arrval`+i+`') !!}
                        {!! html()->hidden('waktu[`+nsubitem+`]')->id('waktu`+i+`')->class('hwaktu`+i+`') !!}
                        {!! html()->hidden('client[`+nsubitem+`]')->id('client`+i+`')->class('hclient`+i+`') !!}
                        {!! html()->hidden('daerahproject[`+nsubitem+`]')->id('daerahproject`+i+`')->class('hdaerahproject`+i+`') !!}
                        {!! html()->hidden('keterangan[`+nsubitem+`]')->id('keterangan`+i+`')->class('hketerangan`+i+`') !!}
                        {!! html()->hidden('tanggal[`+nsubitem+`]')->id('tanggal`+i+`')->class('htanggal') !!}
                        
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
                                ->class('form-control custom-select w-100')
                                ->style('width:100%')
                                ->id('pekerjaan`+nsubitem+`') !!}
                            <span class="text-danger" id="pekerjaan_`+nsubitem+`"></span>
                        </td>
                        <td><button type="button" name="adddes" id="`+i+`" class="btn btn-success btn_add">+</button></td>
                        <td width="5%" colspan="2">&nbsp;</td>
                    </tr>
                </tbody>
            </tbody>
            <tbody class="formpenjadwalan"></tbody>`); 

            $('#nclient'+i).select2({ dropdownParent: $("#clienttd"+i) });
            $('#ndaerahproject'+i).select2({ dropdownParent: $("#daerahprojecttd"+i) });
            $('#nwaktu'+i).select2({ dropdownParent: $("#waktutd"+i) });
            $('#nwaktu'+i).val('09:00');

            $('#personil'+nsubitem).select2({
                dropdownParent: $('#personiltd'+nsubitem)
            });

            $('#pekerjaan'+nsubitem).select2({
                dropdownParent: $('#pekerjaantd'+nsubitem)
            });

            $('#waktu'+i).val('09:00');
            $('#tanggal'+i).val($('#stanggal').val());
        
            // $('#swaktu'+i).datetimepicker({
            //     use24hours: true,
            //     format: 'HH:mm'
            // });

            // $("#sketerangan"+i).on("keyup", function(event) {
            //     var selectedValue = $(this).val();
            //     var select_id = $(this).data("val");
            //     $('.penjadwalan'+select_id).find('.hketerangan'+select_id).val(selectedValue);
            // });

            // $("#swaktu"+i).on('change.datetimepicker', function(e) {
            //     var select_id = $("#swaktu"+i).data("val");
            //     $('.penjadwalan'+select_id).find('.hwaktu'+select_id).val($('#swaktu'+i).val());
            //     console.log('Selected Value:', $('#swaktu'+i).val()+" - "+select_id);
            // });

            // $("#row"+i).on('change.datetimepicker', '.swaktu', function(e) {
            //     var select_id = $(this).data("val");
            //     $('.penjadwalan'+select_id).find('.hwaktu'+select_id).val($(this).val());
            //     console.log('Selected Value:', $(this).val()+" - "+select_id);
            // });

        // $("#tanggalpekerjaan"+nsubitem).val($('#stanggalpekerjaan'+i).val());

        // $("#stanggalpekerjaan"+i).on('change.datetimepicker', function(e) {
        //     var select_id = $("#stanggalpekerjaan"+i).data('val');
        //     $('.pekerjaan'+select_id).find('.htanggalpekerjaan').val($('#stanggalpekerjaan'+select_id).val());
        // });

        // $('#dynamic_field').append('<tr id="row'+i+'" class="dynamic-added"><td><input type="text" name="name[]" placeholder="Enter your Name" class="form-control name_list" /></td><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>');  
    });  

    // $(document).on('change.datetimepicker', '.swaktu', function(){
        
    //    var select_id = $(this).data("val");
    //     alert(select_id+" - "+$(this).val()+"jjjjjjjjjjjjjj");
    //     $('.penjadwalan'+select_id).find('.hwaktu'+select_id).val($('#swaktu'+select_id).val());
    //     // console.log('Selected Value:', selectedValue);
    // });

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
        $('#mtanggal').val($('#stanggal').val());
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

    // $(document).on('change.datetimepicker', '.datetimepicker-input', function (e) {
    //     // 'this' merujuk pada elemen yang memicu event
    //     var value = $(this).val(); 
    //     console.log("Nilai dari " + $(this).attr('id') + " adalah: " + value);
    // });

    // $(document).on('change.datetimepicker', '.swaktu', function(){
    //    var select_id = $(this).data("val");
    //    $('.penjadwalan'+select_id).find('.hwaktu'+select_id).val($(this).val());
    //    console.log('Selected Value:', $('#swaktu'+i).val()+" - "+select_id);
    // });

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