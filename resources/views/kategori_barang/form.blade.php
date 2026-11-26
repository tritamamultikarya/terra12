<form id="form">
    {!! html()->hidden('id')->id('id') !!}
        <div class="form-group">
            {!! html()->label('Nama Kategori: *') !!}
            {!! html()->text('nama_kategori')->class('form-control') !!}
        </div>
        
    </div>
</form>