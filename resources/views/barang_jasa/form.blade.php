<form id="form" enctype = multipart/form-data>
    {!! Form::hidden('id', '', ['id'=>'id']) !!}
    <div class="card-body">
        <div class="row"> 
            <div class="col-md-6"> 
                <div class="form-group">
                    {!! Form::label('nama', 'Nama: *') !!}
                    {!! Form::text('nama', null, ['class' => 'form-control']) !!}
                </div>
                <div class="form-group">
                    {!! Form::label('tipe', 'Tipe: *') !!}
                    {!! Form::select('tipe', ['barang'=>'Barang', 'jasa'=>'Jasa'], null, ['placeholder' => 'Pilih', 'class' => 'form-control custom-select', 'id'=>'satuan']) !!}
                </div>
                <div class="form-group">
                    {!! Form::label('satuan', 'Satuan: *') !!}
                    {!! Form::select('satuan', $datasatuan, null, ['placeholder' => 'Pilih', 'class' => 'form-control custom-select', 'id'=>'satuan']) !!}
                </div>
                
            </div>
            <div class="col-md-6"> 
                <div class="form-group">
                    {!! Form::label('harga_modal', 'Harga Modal: *') !!}
                    {!! Form::text('harga_modal', null, ['class' => 'form-control text-right', 'onkeypress' => 'return isNumber(event)']) !!}
                </div>
                <div class="form-group">
                    {!! Form::label('harga_jual', 'Harga Jual: *') !!}
                    {!! Form::text('harga_jual', null, ['class' => 'form-control text-right', 'onkeypress' => 'return isNumber(event)']) !!}
                </div>
                
                {{-- <div class="form-group">
                    {!! Form::label('foto', 'Foto: ') !!}
                    {!! Form::file('foto', ['class' => 'form-control']) !!}
                </div> --}}
        
            </div>
        </div>
        <div class="form-group">
            {!! Form::label('deskripsi', 'Deskripsi:') !!}
            {!! Form::textarea('deskripsi', null, ['class' => 'form-control']) !!}
        </div>
    </div>
</form>

<script>
    $(function () {
        $("#harga_modal").keyup(function(){
            if($(this).val()!=""){
                $(this).val(addCommas(parseInt($(this).val().replaceAll('.', ''))));
            }
            
        });

        $("#harga_jual").keyup(function(){
            if($(this).val()!=""){
                $(this).val(addCommas(parseInt($(this).val().replaceAll('.', ''))));
            }
            
        });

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