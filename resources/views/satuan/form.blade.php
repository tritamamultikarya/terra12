<form id="form">
    {!! Form::hidden('id', '', ['id'=>'id']) !!}
    <div class="card-body">
        <div class="form-group">
            {!! Form::label('nama_satuan', 'Nama Satuan: *') !!}
            {!! Form::text('nama_satuan', null, ['class' => 'form-control']) !!}
        </div>
        
    </div>
</form>