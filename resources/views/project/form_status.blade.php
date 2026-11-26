<form id="form-status">
    {!! html()->hidden('idproject')->id('idproject') !!}
    <div class="card-body">
        <div class="form-group">
            {!! html()->label('Status: *') !!}
            {!! html()->select('status')
                ->options(['sedang berlangsung'=>'Sedang Berlangsung', 'pending'=>'Pending', 'dokumen_diproses'=>'Dokumen Diproses', 'dokumen_complete'=>'Dokumen Complete'])
                ->placeholder("Pilih")
                ->class('form-control custom-select')
                ->id('status') !!}
        </div>

        <div class="form-group">
            {!! html()->label('Keterangan:') !!}
            {!! html()->textarea('keterangan')->class("form-control") !!}
        </div>
    </div>
</form>