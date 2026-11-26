<form id="form" enctype = multipart/form-data>
    {!! html()->hidden('id')->id('id') !!}
    <div class="card-body">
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
            {!! html()->label('Status Personil: *') !!}
            {!! html()->select('status')
                ->options(['stay' => 'Stay', 'on_call'=>'On Call'])
                ->placeholder("Pilih")
                ->class('form-control custom-select')
                ->id('status') !!}
        </div>
    
    </div>
</form>