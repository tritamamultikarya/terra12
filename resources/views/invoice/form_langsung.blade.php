<form id="form">
    {!! html()->hidden('id')->id('id') !!}
    {!! html()->hidden('idproject')->id('idproject') !!}
    
    <div class="card-body">
        <b style="font-size: 20pt;">Project:</b><br><br>
        <div class="row">
            <div class="col-md-6">
                {{-- <div class="form-group">
                    {!! Form::label('client', 'Client: *') !!}
                    {!! Form::text('client', null, ['class' => 'form-control']) !!}
                </div> --}}
                <div class="form-group">
                    {!! html()->label('Client: *') !!}
                    {!! html()->select('client')
                        ->options($dataperusahaan)
                        ->placeholder("Pilih")
                        ->class('form-control custom-select')
                        ->id('client') !!}
                </div>
                <div class="form-group">
                    {!! html()->label('No. PO: ') !!}
                    {!! html()->text('no_po')->class('form-control') !!}
                </div>
                
                
            </div>
            <div class="col-md-6"> 
                {{-- <div class="form-group">
                    {!! Form::label('nominal', 'Nominal: *') !!}
                    {!! Form::text('nominal', null, ['class' => 'form-control text-right', 'onkeypress' => 'return isNumber(event)']) !!}
                </div> --}}
                {{-- <div class="form-group">
                    {!! Form::label('pic', 'PIC:') !!}
                    {!! Form::text('pic', null, ['class' => 'form-control']) !!}
                </div>
                <div class="form-group">
                    {!! Form::label('no_telp', 'No. Telp PIC:') !!}
                    {!! Form::text('no_telp', null, ['class' => 'form-control']) !!}
                </div> --}}
                <div class="form-group">
                    {!! html()->label('Tanggal Mulai: *') !!}
                    <div class="input-group date" id="tanggal_mulai" data-target-input="nearest">
                        {!! html()->text('tanggal_mulai', date('d-m-Y'))->class("form-control datetimepicker-input")->id('tanggal_mulai')->data('target', '#tanggal_mulai')->data('toggle', 'datetimepicker') !!}
                        <div class="input-group-append" data-target="#tanggal_mulai" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    {!! html()->label('Tanggal Selesai: *') !!}
                    <div class="input-group date" id="tanggal_selesai" data-target-input="nearest">
                        {!! html()->text('tanggal_selesai', date('d-m-Y'))->class("form-control datetimepicker-input")->id('tanggal_selesai')->data('target', '#tanggal_selesai')->data('toggle', 'datetimepicker') !!}
                        <div class="input-group-append" data-target="#tanggal_selesai" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-group">
            {!! html()->label('Pekerjaan: *') !!}
            {!! html()->text('pekerjaan')->class('form-control') !!}
        </div>
        <div class="form-group">
            {!! html()->label('Keterangan: *') !!}
            {!! html()->textarea('keterangan')->class("form-control rows=3") !!}
        </div>
        {{-- <hr>
        <p><b><h4>Personil</h4></b></p>
        <table class="table table-bordered" id="dynamicTable">  
            <tr>
                <th>Nama Personil</th>
                <th style="width: 5%;">Aksi</th>
            </tr>
            <tr>  
                <td>{!! Form::select('personil[0]', $datapersonil, null, ['placeholder' => 'Pilih', 'class' => 'form-control custom-select', 'id'=>'client']) !!}</td>  
                <td><button type="button" name="add" id="add" class="btn btn-success">Tambah</button></td>  
            </tr>  
        </table>  --}}
    </div>
    <hr>
    
    <div class="card-body">
        <b style="font-size: 20pt;">Invoice:</b><br><br>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    {!! html()->label('Nomor Invoice: *') !!}
                    {!! html()->text('nomor')->class('form-control') !!}
                </div> 

                <div class="form-group">
                    {!! html()->label('PIC Client: *') !!}
                    {!! html()->text('pic')->class('form-control') !!}
                </div> 

                <div class="form-group">
                    {!! html()->label('No. Telp PIC: *') !!}
                    {!! html()->text('no_telp')->class('form-control') !!}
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
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    {!! html()->label('Harga Project: *') !!}
                    {!! html()->text('nominal')->class('form-control text-right onkeypress="return isNumber(event)"') !!}
                </div>
    
                <div class="form-group">
                    {!! html()->label('Ppn: *') !!}
                    {!! html()->text('ppn')->class('form-control text-right onkeypress="return isNumber(event)"') !!}
                </div>
    
                <div class="form-group">
                    {!! html()->label('Pph23: *') !!}
                    {!! html()->text('pph23')->class('form-control text-right onkeypress="return isNumber(event)"') !!}
                </div>

                <div class="form-group">
                    {!! html()->label('Status: *') !!}
                    {!! html()->select('status')
                        ->options(["invoice_dicetak" => "Invoice Dicetak", "invoice_dikirim" => "Invoice Dikirim", "lunas" => "Lunas"])
                        ->placeholder("Pilih")
                        ->class('form-control custom-select')
                        ->id('status') !!}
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

    $('#client').select2({ dropdownParent: "#modal-xl2" });

    $('#tanggal_mulai').datetimepicker({
        format: 'DD-MM-YYYY'
    });

    $('#tanggal_selesai').datetimepicker({
        format: 'DD-MM-YYYY'
    });

    $("#nominal").keyup(function(){
        if($(this).val()!=""){
            $(this).val(addCommas(parseFloat($(this).val().replaceAll('.', ''))));
            $("#ppn").val(addCommas((parseFloat($(this).val().replaceAll('.', ''))*0.11).toFixed(0)));
            $("#pph23").val(addCommas((parseFloat($(this).val().replaceAll('.', ''))*0.02).toFixed(0)));
        }
        
    });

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

    // tableproject = $('.data-table-project').DataTable({
    //     processing: true,
    //     serverSide: true,
    //     searching: true, 
    //     paging: true, 
    //     info: true,
    //     responsive: true,
    //     pageLength : 3,
    //     lengthMenu: [[3, 6, 18], [3, 6, 18]],
    //     ajax: {
    //         "url": "{{ url('invoice/dataproject') }}",
    //         "type": "GET",
    //         "data": function(d){
    //             d.idproject = $('#idproject').val();
    //         }
    //     },
    //     columns: [
    //         {data: 'id', name: 'id', visible: false},
    //         {data: 'select_orders', name: 'select_orders', orderable: false, searchable: false},
    //         {data: 'nama_perusahaan', name: 'nama_perusahaan'},
    //         {data: 'pekerjaan', name: 'pekerjaan'},
    //         {data: 'rentang_waktu_awal', name: 'rentang_waktu_awal', render: function(data, type, row){
    //                 return '<b>'+moment(data).format("DD-MM-YYYY")+'</b>';
    //             }
    //         },
    //         {data: 'rentang_waktu_akhir', name: 'rentang_waktu_akhir', render: function(data, type, row){
    //                 return '<b>'+moment(data).format("DD-MM-YYYY")+'</b>';
    //             }
    //         },
    //         {data: 'keterangan', name: 'keterangan'},
    //         {data: 'status', name: 'status', render: function(data, type, row){
    //                 if(data=="sedang berlangsung"){
    //                     return '<span class="badge badge-dark p-2">Sedang Berlangsung</span>';
    //                 }else if(data=="pending"){
    //                     return '<span class="badge badge-warning p-2">Pending</span>';
    //                 }else if(data=="dokumen_complete"){
    //                     return '<span class="badge badge-primary p-2">Dokumen Complete</span>';
    //                 }else{
    //                     return '';
    //                 }
    //             }
    //         },
    //     ],
    //     order: [[4, 'asc']]
    // });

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