<form id="form">
    {!! Form::hidden('id', '', ['id'=>'id']) !!}
    <div class="card-body">
        <div class="form-group">
            {!! Form::label('label', 'Label Nilai: *') !!}
            {!! Form::text('label', null, ['class' => 'form-control']) !!}
        </div>

        <div class="form-group">
            {!! Form::label('nilai', 'Nilai: *') !!}
            {!! Form::text('nilai', null, ['class' => 'form-control']) !!}
        </div>
        
    </div>
</form>