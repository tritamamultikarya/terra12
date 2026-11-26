<form id="form">
    {!! html()->hidden('id')->id('id') !!}
    <div class="card-body">
        <div class="form-group">
            {!! html()->label('Status: *') !!}
            {!! html()->select('status')
                ->options(['dirtofnc'=>'DIR TO FNC', 'mis'=>'MIS', 'ok'=>'OK', 'ready'=>'READY'])
                ->placeholder("Pilih")
                ->class('form-control custom-select')
                ->id('status') !!}
        </div>

        <div class="form-group">
            {!! html()->label('Keterangan:') !!}
            {!! html()->textarea('keterangan')->class('form-control') !!}
        </div>
    </div>
</form>