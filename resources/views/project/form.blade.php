<form id="form" enctype = "multipart/form-data">
    {!! html()->hidden('id')->id('id') !!}
    <div class="card-body">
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

                <div class="form-group">
                    {!! html()->label('File PO: ') !!}
                    {!! html()->file('file_po')->class('form-control') !!}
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

                <div class="form-group">
                    {!! html()->label('Pekerjaan: *') !!}
                    {!! html()->text('pekerjaan')->class('form-control') !!}
                </div>
            </div>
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
</form>

<script>
    $(function () {
        $('#client').select2({ dropdownParent: "#modal-xl" });

        $('#tanggal_mulai').datetimepicker({
            format: 'DD-MM-YYYY'
        });

        $('#tanggal_selesai').datetimepicker({
            format: 'DD-MM-YYYY'
        });

        $("#nominal").keyup(function(){
            if($(this).val()!=""){
                $(this).val(addCommas(parseInt($(this).val().replaceAll('.', ''))));
            }
            
        });


        // var i = 0;
       
        // $("#add").click(function(){
    
        //     ++i;
    
        //     $("#dynamicTable").append("<tr><td>{!! $datapersonil !!}</td><td><button type='button' class='btn btn-danger remove-tr'>Hapus</button></td></tr>");
        // });
    
        // $(document).on('click', '.remove-tr', function(){  
        //     $(this).parents('tr').remove();
        // });  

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
</script>