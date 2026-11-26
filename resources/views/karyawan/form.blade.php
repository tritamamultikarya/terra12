<form id="form" enctype = multipart/form-data>
    {!! html()->hidden('id')->id('id') !!}
    <div class="card-body">
        <div class="form-group">
            {!! html()->label('NIK: *') !!}
            {!! html()->text('nik')->class('form-control') !!}
        </div> 
        <div class="form-group">
            {!! html()->label('Nama: *') !!}
            {!! html()->text('nama')->class('form-control') !!}
        </div>
        <div class="form-group">
            {!! html()->label('Jenis Kelamin: *') !!}
            {!! html()->select('jenis_kelamin')
                ->options(['Laki-laki' => 'Laki-laki', 'Perempuan' =>'Perempuan'])
                ->placeholder("Pilih")
                ->class('form-control custom-select')
                ->id('jenis_kelamin') !!}
        </div>
        <div class="form-group">
            {!! html()->label('No HP: *') !!}
            {!! html()->text('no_hp')->class('form-control') !!}
        </div>
        <div class="form-group">
            {!! html()->label('E-mail:') !!}
            {!! html()->text('email')->class('form-control') !!}
        </div>
        <div class="form-group">
            {!! html()->label('Jabatan: *') !!}
            {!! html()->select('jabatan')
                ->options(['Admin' => 'Admin', 'Komisaris' =>'Komisaris', 'Direktur' =>'Direktur', 'Manager Operasional' => 'Manager Operasional', 'Manager Keuangan' => 'Manager Keuangan', 'Keuangan' =>'Keuangan', 'Gudang' =>'Gudang'])
                ->placeholder("Pilih")
                ->class('form-control custom-select')
                ->id('jabatan') !!}
        </div>
        {{-- <div class="form-group">
            {!! html()->label('password', 'Password: *') !!}
            {!! html()->password('password', ['class' => 'form-control']) !!}
        </div>
        <div class="form-group">
            {!! html()->label('ulang_password', 'Ulang Password: *') !!}
            {!! html()->password('ulang_password', ['class' => 'form-control']) !!}
        </div>
         <div class="form-group">
            {!! html()->label('tanggal_lahir', 'Tanggal Lahir: *') !!}
            {!! html()->text('tanggal_lahir', null, ['class' => 'form-control datetimepicker-input', 'id'=>'tanggal_lahir', 'data-target'=> '#tanggal_lahir', 'data-toggle'=>'datetimepicker']) !!}
        </div>
        <div class="form-group">
            {!! html()->label('tanggal_masuk', 'Tanggal Masuk: *') !!}
            {!! html()->text('tanggal_masuk', null, ['class' => 'form-control datetimepicker-input', 'id'=>'tanggal_masuk', 'data-target'=> '#tanggal_masuk', 'data-toggle'=>'datetimepicker']) !!}
        </div>
        <div class="form-group">
            {!! html()->label('agama', 'Agama: *') !!}
            {!! html()->select('agama', $dataagama, null, ['class' => 'form-control custom-select', 'id'=>'jenis_kelamin']) !!}
        </div>
        <div class="form-group">
            {!! html()->label('foto', 'Foto: ') !!}
            {!! html()->file('foto', ['class' => 'form-control']) !!}
        </div> --}}
        
        
    </div>
</form>

<script>
  $(function () {
    //Initialize Select2 Elements
    $('#jenis_kelamin').select2();
    $('#jabatan').select2();

    // $('#tanggal_lahir').datetimepicker({
    //     format: 'DD-MM-YYYY'
    // });

    // $('#tanggal_masuk').datetimepicker({
    //     format: 'DD-MM-YYYY'
    // });
  });
</script>