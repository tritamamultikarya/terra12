<form id="form" enctype = multipart/form-data>
    {!! html()->hidden('id')->id('id') !!}
    <div class="card-body">
        <div class="form-group">
            {!! html()->label('Nama Daerah: *') !!}
            {!! html()->text('nama_daerah')->class('form-control') !!}
        </div>
        <div class="form-group">
            {!! html()->label('Latitude: *') !!}
            {!! html()->text('latitude')->class('form-control') !!}
        </div>
        <div class="form-group">
            {!! html()->label('Longitude: *') !!}
            {!! html()->text('longitude')->class('form-control') !!}
        </div>
    </div>
</form>