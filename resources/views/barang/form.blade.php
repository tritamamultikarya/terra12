<form id="form" enctype = multipart/form-data>
    {!! html()->hidden('id')->id('id') !!}
    <div class="card-body">
        <div class="row">
            <div class="col-md-6"> 
                <div class="form-group">
                    {!! html()->label('Nama Barang: *') !!}
                    {!! html()->text('nama_barang')->class('form-control') !!}
                </div>
                <div class="form-group">
                    {!! html()->label('Kategori Barang: *') !!}
                    {!! html()->select('kategori_barang')
                        ->options($datakategoribarang)
                        ->placeholder("Pilih")
                        ->class('form-control custom-select')
                        ->id('kategori_barang') !!}
                </div>
                <div class="form-group">
                    {!! html()->label('No. Seri: *') !!}
                    {!! html()->text('no_seri')->class('form-control') !!}
                </div>
            </div>

            <div class="col-md-6"> 
                <div class="form-group">
                    {!! html()->label('Jenis Barang: *') !!}
                    {!! html()->select('jenis')
                        ->options([true=>'Habis Pakai', false=>'Tidak Habis Pakai'])
                        ->placeholder("Pilih")
                        ->class('form-control custom-select')
                        ->id('jenis') !!}
                </div>
                <div class="form-group">
                    {!! html()->label('Stok Barang: *') !!}
                    {!! html()->text('stok_barang')->class('form-control') !!}
                </div>
                <div class="form-group">
                    {!! html()->label('Satuan: *') !!}
                    {!! html()->select('satuan')
                        ->options($datasatuan)
                        ->placeholder("Pilih")
                        ->class('form-control custom-select')
                        ->id('satuan') !!}
                </div>
            </div>
        </div>
        
        <div class="form-group">
            {!! html()->label('Deskripsi:') !!}
            {!! html()->textarea('deskripsi')->class('form-control') !!}
        </div>
        <br>
        <hr>
        <div class="row">
            <div class="form-group col-md-6">
                {!! html()->label('Tanggal Kalibrasi: *') !!}
                <div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
                    {!! html()->text('tanggal_kalibrasi', date('d-m-Y'))->class("form-control datetimepicker-input data-target='#tanggal_kalibrasi'")->id('tanggal_kalibrasi') !!}
                    <div class="input-group-append" data-target="#tanggal_kalibrasi" data-toggle="datetimepicker">
                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                    </div>
                </div>
            </div>

            <div class="form-group col-md-6">
                {!! html()->label('Expired Kalibrasi: *') !!}
                <div class="input-group date" id="expired_kalibrasi" data-target-input="nearest">
                    {!! html()->text('expired_kalibrasi', date('d-m-Y'))->class("form-control datetimepicker-input data-target='#expired_kalibrasi'")->id('expired_kalibrasi') !!}
                    <div class="input-group-append" data-target="#expired_kalibrasi" data-toggle="datetimepicker">
                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</form>

<script>
    $(function () {
        $("#tanggal_kalibrasi").datetimepicker({
            format: 'DD-MM-YYYY'
        });
        
        $("#expired_kalibrasi").datetimepicker({
            format: 'DD-MM-YYYY'
        });
    });

</script>