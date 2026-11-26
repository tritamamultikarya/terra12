<form id="form">
    {!! Form::hidden('id', '', ['id'=>'id']) !!}
    <div class="card-body">
        <div class="form-group">
            {!! Form::label('nama_kriteria', 'Kriteria: *') !!}
            {!! Form::text('nama_kriteria', null, ['class' => 'form-control']) !!}
        </div>
        
    </div>
</form>