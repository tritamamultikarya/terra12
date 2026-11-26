<form id="form" enctype = multipart/form-data>
    {!! html()->hidden('id')->id('id') !!}
    <div class="card-body">
        <div class="form-group">
            {!! html()->label('Nama Item: *') !!}
            {!! html()->text('nama_item')->class('form-control') !!}
        </div>
    </div>
</form>