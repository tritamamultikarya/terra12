<form id="form" enctype = multipart/form-data>
    {!! html()->hidden('id')->id('id') !!}
    <div class="card-body">
        <div class="form-group">
            {!! html()->label('Nama Deskripsi: *') !!}
            {!! html()->text('nama_deskripsi')->class('form-control') !!}
        </div>
    </div>
</form>