<form id="form" enctype = multipart/form-data>
    {!! html()->hidden('id')->id('id') !!}
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    {!! html()->label('Barang: *') !!}
                    {!! html()->select('barang')
                        ->options($databarang)
                        ->placeholder("Pilih")
                        ->class('form-control custom-select')
                        ->id('barang') !!}
                </div>
                <div class="form-group">
                    {!! html()->label('Jenis: *') !!}
                    {!! html()->select('jenis')
                        ->options(['keluar'=>'Keluar/Pinjam/Top Up', 'kembali' => 'Pengembalian', 'masuk'=>'Masuk'])
                        ->placeholder("Pilih")
                        ->class('form-control custom-select')
                        ->id('jenis') !!}
                </div>
                <div class="form-group">
                    {!! html()->label('Jumlah: *') !!}
                    {!! html()->text('jumlah')->class('form-control text-left onkeypress="return isNumber(event)"') !!}
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    {!! html()->label('Personil: *') !!}
                    {!! html()->select('personil')
                        ->options($datapersonil)
                        ->placeholder("Pilih")
                        ->class('form-control custom-select')
                        ->id('personil') !!}
                </div>
                <div class="form-group">
                    {!! html()->label('Daerah Project: *') !!}
                    {!! html()->select('daerah_project')
                        ->options($datadaerah)
                        ->placeholder("Pilih")
                        ->class('form-control custom-select')
                        ->id('daerah_project') !!}
                </div>
                <div class="form-group">
                    {!! html()->label('Tanggal Invoice: *') !!}
                    {!! html()->text('tanggal', date('d-m-Y'))->class("form-control datetimepicker-input data-target='#tanggal' data-toggle='datetimepicker'")->id('tanggal') !!}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                {!! html()->label('Keterangan:') !!}
                {!! html()->textarea('keterangan')->class("form-control rows='4'") !!}
            </div>
            
        </div>
    </div>
</form>

<script>
    $("#jumlah").keyup(function(){
        if($(this).val()!=""){
            $(this).val(addCommas(parseInt($(this).val().replaceAll('.', ''))));
        }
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
