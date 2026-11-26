@extends('layouts.content')

@section('content')

<style>
    /* .select2-container {
        z-index: 9999 !important;
    } */
</style>

<script>
     var table;
</script>

<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Penjadwalan Personil</h1>
            </div>
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modal-xl" data-backdrop="static" data-keyboard="false" id="btntambah">
                    <i class="fa fa-plus"> </i> Tambah Jadwal Personil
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
        {{-- &nbsp;
        <button type="button" class="btn btn-success mb-3" id="btnexportexcel">
            <i class="fas fa-file"></i> Export Excel
        </button> --}}

        <table id="data-table" class="data-table table table-bordered table-striped display" style="font-size:12pt;" width="100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th width="5%">No</th>
                    <th>Tanggal</th>
                    <th>Revisi</th>
                    <th style="width: 15%">Aksi</th>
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
            "url": "{{ url('penjadwalan') }}",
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
            {data: 'tanggal', name: 'tanggal_buat', render: function(data, type, row){
                    return moment(data).format("DD-MM-YYYY");
                }
            },
            {data: 'revisi', name: 'revisi'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        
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
        $('.modal-body').html("<span class='text-danger h5 text-center'><center>Loading...</center></span>");
        $('.modal-title').html("Tambah Penjadwalan");
        $('.modal-body').load("{{ url('penjadwalan/create') }}");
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
                        // $('#form').trigger("reset");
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
                        // console.error('Validation errors:', field);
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

    $('#cktanggalkemarin').change(function() {
        alert('tes');
        // if (this.checked) {
        //     $('#load-form').html("<span class='text-danger h5 text-center'>Loading...</span>");
        //     let id = $(this).data('id');
        //     $('#btnsimpan').show();
            
        //     $.get("{{ url('penjadwalan') }}" +'/' + id +'/edit', function (data) {
        //         // $('.modal-title').html("Edit Jadwal Pekerjaan# "+id);
        //         $('#load-form').load("{{ url('penjadwalan/update-jadwal') }}", function(){
                    
        //             $('#id').val(id);  

        //             $('#stanggal').val(formatDate(data.data.tanggal));
        //             // console.log(data);

        //             // console.log(data.data.tanggal);

                    

        //             const arrdataclient = [...new Set(data.dataclient.map(item => item.idclient))];
        //             // const arrtanggalpekerjaan = [...new Set(data[0].invoicedetail.map(item => item.tanggal_pekerjaan))];

        //             for (let i = 0; i < data.dataclient.length; i++) {
        //             const index = data.datapersonil.findIndex(obj => obj.idclient === arrdataclient[i]);
        //             //    console.log(index);
                    
        //             $('#dynamic_field').append(`
        //                 <tbody id="row`+i+`">
        //                     `+(i==0?``:`<tr><td colspan="4" style="border:none; !important"><hr style="border: none; height: 3px; background-color: #000;"></td></tr>`+``)+`
        //                     <tr>
        //                         <td class="bg-secondary" colspan="2">
        //                             {!! html()->select('sclient[`+index+`]')
        //                                     ->options($dataclient)
        //                                     ->placeholder("Client")
        //                                     ->class('form-control custom-select selectclient')
        //                                     ->id('nclient`+index+`')
        //                                     ->data('val', '`+index+`') !!}
        //                                 <span class="text-danger" id="sclient_`+index+`"></span>
        //                         </td>
        //                         <td class="bg-secondary">
        //                             {!! html()->select('sdaerahproject[`+index+`]')
        //                                     ->options($datadaerahproject)
        //                                     ->placeholder("Daerah Project")
        //                                     ->class('form-control custom-select selectdaerahproject')
        //                                     ->id('ndaerahproject`+index+`')
        //                                     ->data('val', '`+index+`') !!}
        //                                 <span class="text-danger" id="sdaerahproject_`+index+`"></span>
        //                         </td>
        //                         <td class="bg-secondary">
        //                             <div class="input-group date" data-target-input="nearest">
        //                                 {!! html()->text('swaktu[`+index+`]', "09:00")->class("form-control datetimepicker-input swaktu`+index+`")->id('swaktu`+index+`')->data('target', '#swaktu`+index+`')->data('toggle', 'datetimepicker')->data('val', '`+index+`') !!}
        //                                 <div class="input-group-append" data-target="#swaktu`+index+`" data-toggle="datetimepicker">
        //                                     <div class="input-group-text"><i class="fa fa-calendar"></i></div>
        //                                 </div>
        //                             </div>
        //                         </td>
        //                         <td>`+(i==0?`<button type="button" name="add" id="add" class="btn btn-success">+</button>`:`<button type="button" name="remove" id="`+i+`" class="btn btn-danger btn_remove">x</button>`)+`</td>
        //                     </tr>
        //                     <tbody id="dynamic_field_des`+i+`">
        //                         <tr>
        //                             <td colspan="5">
        //                                 {!! html()->text('sketerangan[]')->class("form-control selectketerangan")->placeholder('Keterangan')->data('val', '`+index+`')->id('sketerangan`+index+`') !!}
        //                             </td>
        //                         </tr>
        //                     </tbody>
        //                     <tbody class="formpenjadwalan"></tbody>
        //                 </tbody>`); 

        //                 // console.log(data.dataclient[0].idclient);
        //                 // console.log(data);
                        
        //                 for (let j = 0; j < data.datapersonil.length; j++) {
        //                     if(data.datapersonil[j].idclient==arrdataclient[i]){
        //                         const index = data.datapersonil.findIndex(obj => obj.idclient === data.datapersonil[j].idclient);
        //                         // console.log(index);
                                
        //                         // alert(nsubitem);
        //                         $('#dynamic_field_des'+i).append(`
        //                             <tr id="rowdes`+i+``+j+`" class="borderless penjadwalan`+index+`">
        //                                 {!! html()->hidden('arrval[]', "`+nsubitem+`")->id('arrval`+index+`') !!}
        //                                 {!! html()->hidden('waktu[`+nsubitem+`]', '09:00')->id('waktu`+nsubitem+`')->class('hwaktu`+index+`') !!}
        //                                 {!! html()->hidden('client[`+nsubitem+`]','')->id('client`+nsubitem+`')->class('hclient`+index+`') !!}
        //                                 {!! html()->hidden('daerahproject[`+nsubitem+`]','')->id('daerahproject`+nsubitem+`')->class('hdaerahproject`+index+`') !!}
        //                                 {!! html()->hidden('keterangan[`+nsubitem+`]')->id('keterangan`+nsubitem+`')->class('hketerangan`+index+`') !!}
        //                                 {!! html()->hidden('tanggal[`+nsubitem+`]')->id('tanggal`+nsubitem+`')->class('htanggal') !!}
                                        
        //                                 <td>
        //                                     {!! html()->select('personil[`+nsubitem+`]')
        //                                         ->options($datapersonil)
        //                                         ->placeholder("Personil")
        //                                         ->class('form-control custom-select')
        //                                         ->id('personil`+nsubitem+`') !!}
        //                                     <span class="text-danger" id="personil_`+nsubitem+`"></span>
        //                                 </td>

        //                                 <td>
        //                                     {!! html()->select('pekerjaan[`+nsubitem+`]')
        //                                         ->options($datapekerjaan)
        //                                         ->placeholder("Pekerjaan")
        //                                         ->class('form-control custom-select')
        //                                         ->id('pekerjaan`+nsubitem+`') !!}
        //                                     <span class="text-danger" id="pekerjaan_`+nsubitem+`"></span>
        //                                 </td>
                                        
        //                                 <td>`+(j==index?`<button type="button" name="adddes" id="`+index+`" class="btn btn-success btn_add">+</button>`:`<button type="button" name="remove" id="`+i+``+j+`" class="btn btn-danger btn_removedes">x</button>`)+`</td>
        //                                 <td width="5%">&nbsp;</td>
        //                             </tr>
        //                         `);

        //                         // $('#arrval'+nsubitem).val(data.datapersonil[j].idpekerjaan);
        //                         $('#client'+nsubitem).val(data.datapersonil[j].idclient);
        //                         $('#daerahproject'+nsubitem).val(data.datapersonil[j].iddaerahproject);
        //                         $('#waktu'+nsubitem).val(data.datapersonil[j].waktu);
        //                         $('#keterangan'+nsubitem).val(data.datapersonil[j].keterangan);
        //                         $('#personil'+nsubitem).val(data.datapersonil[j].idpersonil);
        //                         $('#pekerjaan'+nsubitem).val(data.datapersonil[j].idpekerjaan);
        //                         $('#tanggal'+nsubitem).val(data.datapersonil[j].tanggal);
        //                         // $('#total'+i+''+j).val(addCommas(data[0].invoicedetail[j].total_harga));
        //                         // $('#tanggalpekerjaan'+i+''+j).val(formatDate(data[0].invoicedetail[j].tanggal_pekerjaan));

        //                         nsubitem++;
        //                     }
        //                 }

        //                 // $('#ndaerahproject'+index).select2();
        //                 // $('#nclient'+index).select2();

        //                 $('#nclient'+index).val(data.dataclient[i].idclient);  
        //                 $('#ndaerahproject'+index).val(data.dataclient[i].iddaerahproject);
        //                 $('#swaktu'+index).val(data.dataclient[i].waktu);  
        //                 $('#sketerangan'+index).val(data.dataclient[i].keterangan);  

        //                 jumlahpekerjaan++;
                        
        //             }
        //         });
        //     })
        // } else {
            
        // }
    });

    $('body').on('click', '.editData', function () {
        clearMessage();
        $('.modal-body').html("<span class='text-danger h5 text-center'><center>Loading...</center></span>");
        let id = $(this).data('id');
        $('#btnsimpan').show();
        
        $.get("{{ url('penjadwalan') }}" +'/' + id +'/edit', function (data) {
            $('.modal-title').html("Edit Jadwal Pekerjaan# "+id);
            $('.modal-body').load("{{ url('penjadwalan/update-jadwal') }}", function(){
                
                $('#id').val(id);  

                $('#stanggal').val(formatDate(data.data.tanggal));
                // console.log(data);

                // console.log(data.data.tanggal);

                

                const arrdataclient = [...new Set(data.dataclient.map(item => item.idclient))];
                // const arrtanggalpekerjaan = [...new Set(data[0].invoicedetail.map(item => item.tanggal_pekerjaan))];

                // console.log(arrdataclient);
                
                // const delay = ms => new Promise(res => setTimeout(res, ms));

                for (let i = 0; i < data.dataclient.length; i++) {
                    
                   const index = data.datapersonil.findIndex(obj => obj.idclient === arrdataclient[i]);
                //    console.log("jumlah client: "+data.dataclient[i].idclient+"| index: "+index);
                //    console.log(index);
                   
                   $('#dynamic_field').append(`
                    <tbody id="row`+i+`">
                       <tr><td colspan="4" style="border:none; !important"><hr style="border: none; height: 3px; background-color: #000;"></td></tr>
                        <tr>
                            <td class="bg-secondary" colspan="2" id="clienttd`+i+`">
                                {!! html()->select('sclient[`+i+`]')
                                        ->options($dataclient)
                                        ->placeholder("Client")
                                        ->class('form-control custom-select selectclient')
                                        ->id('nclient`+i+`')
                                        ->data('val', '`+i+`') !!}
                                    <span class="text-danger" id="sclient_`+i+`"></span>
                            </td>
                            <td class="bg-secondary" id="daerahprojecttd`+i+`">
                                {!! html()->select('sdaerahproject[`+i+`]')
                                        ->options($datadaerahproject)
                                        ->placeholder("Daerah Project")
                                        ->class('form-control custom-select selectdaerahproject')
                                        ->id('ndaerahproject`+i+`')
                                        ->data('val', '`+i+`') !!}
                                    <span class="text-danger" id="sdaerahproject_`+i+`"></span>
                            </td>
                             <td class="bg-secondary" id="waktutd`+i+`">
                                    {!! html()->select('swaktu[`+i+`]')
                                            ->options(['00:00' => '00:00', '01:00' => '01:00', '02:00' => '02:00', '03:00' => '03:00', '04:00' => '04:00', '05:00' => '05:00', '06:00' => '06:00', '07:00' => '07:00', '08:00' => '08:00', '09:00' => '09:00', '10:00' => '10:00', '11:00' => '11:00', '12:00' => '12:00', '13:00' => '13:00', '14:00' => '14:00', '15:00' => '15:00', '16:00' => '16:00', '17:00' => '17:00', '18:00' => '18:00', '19:00' => '19:00', '20:00' => '20:00', '21:00' => '21:00', '22:00' => '22:00', '23:00' => '23:00'])
                                            ->placeholder("Waktu")
                                            ->class('form-control custom-select selectwaktu')
                                            ->style('color:black;')
                                            ->id('nwaktu`+i+`')
                                            ->data('val', '`+i+`') !!}
                                        <span class="text-danger" id="swaktu_`+i+`"></span>
                                </td>
                            <td>`+(i==0?`<button type="button" name="add" id="add" class="btn btn-success">+</button>`:`<button type="button" name="remove" id="`+i+`" class="btn btn-danger btn_remove">x</button>`)+`</td>
                        </tr>
                        <tbody id="dynamic_field_des`+i+`">
                            <tr>
                                <td colspan="5">
                                    {!! html()->text('sketerangan[]')->class("form-control selectketerangan")->placeholder('Keterangan')->data('val', '`+i+`')->id('sketerangan`+i+`') !!}
                                </td>
                            </tr>
                        </tbody>
                        <tbody class="formpenjadwalan"></tbody>
                    </tbody>`); 

                    // console.log(data.dataclient[0].idclient);
                    // console.log(data);
                    
                    for (let j = 0; j < data.datapersonil.length; j++) {
                        if(data.dataclient[i].idclient === data.datapersonil[j].idclient && data.dataclient[i].waktu === data.datapersonil[j].waktu){

                            // console.log(data.datapersonil[j].idclient+"|"+data.datapersonil[j].idpersonil);
                            
                            const index2 = data.datapersonil.findIndex(obj => obj.idclient === data.datapersonil[j].idclient && obj.waktu === data.dataclient[i].waktu);
                            // console.log(index);
                            console.log(data.datapersonil[i].idclient+"|"+data.datapersonil[j].idpersonil+"|"+index2);
                            
                            // alert(nsubitem);
                            $('#dynamic_field_des'+i).append(`
                                <tr id="rowdes`+i+``+j+`" class="borderless penjadwalan`+index2+`">
                                    {!! html()->hidden('arrval[]', "`+nsubitem+`")->id('arrval`+index2+`') !!}
                                    {!! html()->hidden('waktu[`+nsubitem+`]', '09:00')->id('waktu`+nsubitem+`')->class('hwaktu`+index2+`') !!}
                                    {!! html()->hidden('client[`+nsubitem+`]','')->id('client`+nsubitem+`')->class('hclient`+index2+`') !!}
                                    {!! html()->hidden('daerahproject[`+nsubitem+`]','')->id('daerahproject`+nsubitem+`')->class('hdaerahproject`+index2+`') !!}
                                    {!! html()->hidden('keterangan[`+nsubitem+`]')->id('keterangan`+nsubitem+`')->class('hketerangan`+index2+`') !!}
                                    {!! html()->hidden('tanggal[`+nsubitem+`]')->id('tanggal`+nsubitem+`')->class('htanggal') !!}
                                    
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
                                    
                                    <td>`+(j==index2?`<button type="button" name="adddes" id="`+i+`" class="btn btn-success btn_add">+</button>`:`<button type="button" name="remove" id="`+i+``+j+`" class="btn btn-danger btn_removedes">x</button>`)+`</td>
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
                            
                            $('#personil'+nsubitem).select2({ dropdownParent: $(this).parent() });
                            $('#pekerjaan'+nsubitem).select2({ dropdownParent: $(this).parent() });

                            nsubitem++;

                        }
                    }

                    $('#nclient'+i).val(data.dataclient[i].idclient);  
                    $('#ndaerahproject'+i).val(data.dataclient[i].iddaerahproject);
                    $('#nwaktu'+i).val(data.dataclient[i].waktu);  
                    $('#sketerangan'+i).val(data.dataclient[i].keterangan);  

                    $('#nclient'+i).select2({ dropdownParent: $('#clienttd'+i) });
                    $('#ndaerahproject'+i).select2({ dropdownParent: $('#daerahprojecttd'+i) });

                    jumlahpekerjaan++;
                    
                }

                // $('#subtotal').val(addCommas(data[0].harga_project));
                // $('#ppn').val(addCommas(data[0].ppn));
                // $('#pph23').val(addCommas(data[0].pph));
                // $('#grandtotal').val(addCommas(data[0].total));
                
                // if(data[0].pph>0){
                //     $('#ckpph23').prop('checked', true);
                // }else{
                //     $('#ckpph23').prop('checked', false);
                // }

                // // alert(data[0].id);
                // $('#id').val(data[0].id);
                // $('#idproject').val(data[0].idproject);
                // // $('#nomor').val(data[0].nomor);
                // // // $('#po_number').val(data[0].po_number);
                // // // $('#kwitansi_number').val(data[0].kwitansi_number);
                // // $('#no_telp').val(data[0].no_telp_client);
                // // $('#pic').val(data[0].pic_client);
                // // $('#nominal').val(addCommas(data[0].harga_project));
                // // $('#ppn').val(addCommas(data[0].ppn));
                // // $('#pph23').val(addCommas(data[0].pph));
                // // $('#tanggal').val(formatDate(data[0].tanggal_buat));
                // // $('#status').val(data[0].status);
                // // if(data[0].status=="lunas"){
                // //     $('#stanggalpelunasan').show();
                // //     $('#tanggal_pelunasan').val(formatDate(data[0].tanggal_pelunasan));
                // // }
            });
        })
    });
    
    $('body').on('click', '.detailData', function () {
        clearMessage();
        $('.modal-body').html("<span class='text-danger h5 text-center'><center>Loading...</center></span>");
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

    var j=0;
    $(document).on('click', '.btn_add', function(){  
        j++;
        nsubitem++;

        var button_id = $(this).attr("id");   
        // alert(button_id);
        // let tanggalpekerjaan = $('#stanggalpekerjaan'+button_id).val();

        $('#dynamic_field_des'+button_id).append(`
            
            <tr id="rowdes`+button_id+``+j+`" class="borderless penjadwalan`+button_id+`">
                {!! html()->hidden('arrval[]', "`+nsubitem+`")->id('arrval`+button_id+`') !!}
                {!! html()->hidden('waktu[`+nsubitem+`]', '')->id('waktu`+nsubitem+`')->class('hwaktu`+button_id+`') !!}
                {!! html()->hidden('client[`+nsubitem+`]','')->id('client`+nsubitem+`')->class('hclient`+button_id+`') !!}
                {!! html()->hidden('daerahproject[`+nsubitem+`]','')->id('daerahproject`+nsubitem+`')->class('hdaerahproject`+button_id+`') !!}
                {!! html()->hidden('keterangan[`+nsubitem+`]')->id('keterangan`+nsubitem+`')->class('hketerangan`+button_id+`') !!}
                {!! html()->hidden('tanggal[`+nsubitem+`]')->id('tanggal`+nsubitem+`')->class('htanggal') !!}
                
                <td width="35%">
                    {!! html()->select('personil[`+nsubitem+`]')
                        ->options($datapersonil)
                        ->placeholder("Personil")
                        ->class('form-control custom-select')
                        ->style('width:100%')
                        ->id('personil`+nsubitem+`') !!}
                    <span class="text-danger" id="personil_`+nsubitem+`"></span>
                </td>

                <td width="25%">
                    {!! html()->select('pekerjaan[`+nsubitem+`]')
                        ->options($datapekerjaan)
                        ->placeholder("Pekerjaan")
                        ->class('form-control custom-select')
                        ->style('width:100%')
                        ->id('pekerjaan`+nsubitem+`') !!}
                    <span class="text-danger" id="pekerjaan_`+nsubitem+`"></span>
                </td>
                
                <td><button type="button" name="remove" id="`+button_id+``+j+`" class="btn btn-danger btn_removedes">x</button></td>
                <td width="5%">&nbsp;</td>
            </tr>
            
        `); 
            
        $('#personil'+nsubitem).select2({
            dropdownParent: $(this).parent()
        });

        $('#pekerjaan'+nsubitem).select2({
            dropdownParent: $(this).parent()
        });

        // $('#personil'+nsubitem).select2({
        //     dropdownParent: $(this).parent()
        // });

        $("#keterangan"+nsubitem).val($('#sketerangan'+button_id).val());
        $("#waktu"+nsubitem).val($('#nwaktu'+button_id).val());
        $('#daerahproject'+nsubitem).val($('#ndaerahproject'+button_id).val());
        $('#client'+nsubitem).val($('#nclient'+button_id).val());
        $('#tanggal'+nsubitem).val($('#stanggal').val());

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