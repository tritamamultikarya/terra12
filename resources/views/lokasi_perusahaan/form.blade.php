<form id="form">
    {!! Form::hidden('id', '', ['id'=>'id']) !!}
    <div class="card-body">
        <div class="form-group">
            {!! Form::label('lat', 'Lat: *') !!}
            {!! Form::text('lat', null, ['class' => 'form-control']) !!}
        </div>
        <div class="form-group">
            {!! Form::label('long', 'Long: *') !!}
            {!! Form::text('long', null, ['class' => 'form-control']) !!}
        </div>
        <div class="form-group">
            {!! Form::label('jarak_absensi', 'Jarak Absensi (Km): *') !!}
            {!! Form::text('jarak_absensi', null, ['class' => 'form-control']) !!}
        </div>
        
    </div>
</form>