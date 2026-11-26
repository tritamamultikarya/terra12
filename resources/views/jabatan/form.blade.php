<form id="form">
    {!! Form::hidden('id', '', ['id'=>'id']) !!}
    <div class="card-body">
        <div class="form-group">
            {!! Form::label('nama_jabatan', 'Nama Jabatan: *') !!}
            {!! Form::text('nama_jabatan', null, ['class' => 'form-control']) !!}
        </div>
        
    </div>
</form>