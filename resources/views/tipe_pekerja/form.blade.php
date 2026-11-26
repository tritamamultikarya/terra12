<form id="form">
    {!! Form::hidden('id', '', ['id'=>'id']) !!}
    <div class="card-body">
        <div class="form-group">
            {!! Form::label('nama_tipe', 'Nama Tipe: *') !!}
            {!! Form::text('nama_tipe', null, ['class' => 'form-control']) !!}
        </div>
        
    </div>
</form>