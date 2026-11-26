<form id="form">
    {!! html()->hidden('id')->id('id') !!}
    <div class="card-body">
        <div class="form-group">
            {!! html()->label('Nama Personil: *') !!}
            {!! html()->text('nama')->class('form-control') !!}
        </div>
        <div class="form-group">
            {!! html()->label('No. Hp: *') !!}
            {!! html()->text('nohp')->class('form-control') !!}
        </div>
        <div class="form-group">
            {!! html()->label('Saldo Film Pendek:') !!}
            {!! html()->text('saldo_film_pendek')->class('form-control') !!}
        </div>
        <div class="form-group">
            {!! html()->label('Saldo Film Panjang:') !!}
            {!! html()->text('saldo_film_panjang')->class('form-control') !!}
        </div>
        
    </div>
</form>