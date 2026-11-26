<form id="form">
    {!! Form::hidden('id', '', ['id'=>'id']) !!}
    <div class="card-body">
        <div class="form-group">
            {!! Form::label('toko', 'Kirim Ke:') !!}
            {!! Form::select('toko', $datatoko, null, ['placeholder' => 'Semua', 'class' => 'form-control custom-select', 'id'=>'toko']) !!}
        </div>
        <div class="form-group">
            {!! Form::label('pesan', 'Pesan: *') !!}
            {!! Form::textarea('pesan', null, ['class' => 'form-control']) !!}
        </div>
    </div>
</form>