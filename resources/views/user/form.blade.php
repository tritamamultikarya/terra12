<form id="form" enctype = multipart/form-data>
    {!! Form::hidden('id', '', ['id'=>'id']) !!}
    <div class="card-body">
    <div class="form-group">
            {!! Form::label('toko', 'Toko: *') !!}
            {!! Form::select('toko', $datakategoriproduk, null, ['placeholder' => 'Pilih', 'class' => 'form-control custom-select', 'id'=>'toko']) !!}
        </div>
        <div class="form-group">
            {!! Form::label('nama', 'Nama: *') !!}
            {!! Form::text('nama', null, ['class' => 'form-control']) !!}
        </div>
        <div class="form-group">
            {!! Form::label('username', 'Username: *') !!}
            {!! Form::text('username', null, ['class' => 'form-control']) !!}
        </div>
        <div class="form-group">
            {!! Form::label('password', 'Password: *') !!}
            {!! Form::password('password', null, ['class' => 'form-control']) !!}
        </div>
        <div class="form-group">
            {!! Form::label('ulang_password', 'Ulang Password: *') !!}
            {!! Form::password('ulang_password', null, ['class' => 'form-control']) !!}
        </div>
    </div>
</form>

<script>
  $(function () {
    $('#kategori_produk').select2();
  });
</script>