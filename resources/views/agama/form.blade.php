<form id="form">
    {!! Form::hidden('id', '', ['id'=>'id']) !!}
    <div class="card-body">
        <div class="form-group">
            {!! Form::label('nama_agama', 'Nama Agama: *') !!}
            {!! Form::text('nama_agama', null, ['class' => 'form-control']) !!}
        </div>
        
    </div>
</form>