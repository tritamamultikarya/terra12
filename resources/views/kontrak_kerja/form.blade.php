<form id="form">
    {!! Form::hidden('id', '', ['id'=>'id']) !!}
    {!! Form::hidden('idpegawai', '', ['id'=>'idpegawai']) !!}
    <div class="card-body">
        <div class="form-group">
            {!! Form::label('karyawan', 'Karyawan: *') !!}
            <div class="input-group mb-3">
                {!! Form::text('karyawan', null, ['class' => 'form-control', 'readonly']) !!}
                <div class="input-group-append">
                    <button class="btn btn-outline-secondary" type="button" data-toggle="modal" data-target="#modal-find" id="btncari">[...]</button>
                </div>
            </div>
        </div>
        <div class="form-group">
            {!! Form::label('lama_kontrak', 'Lama Kontrak(Bulan): *') !!}
            {!! Form::text('lama_kontrak', null, ['class' => 'form-control']) !!}
        </div>
        <div class="form-group">
            {!! Form::label('tanggal_mulai', 'Tanggal Mulai: *') !!}
            <div class="input-group date" id="tanggal_mulai" data-target-input="nearest">
                {!! Form::text('tanggal_mulai', null, ['class' => 'form-control datetimepicker-input', 'id'=>'tanggal_mulai', 'data-target'=> '#tanggal_mulai']) !!}
                <div class="input-group-append" data-target="#tanggal_mulai" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                </div>
            </div>
        </div>
        <div class="form-group">
            {!! Form::label('tanggal_selesai', 'Tanggal Selesai: *') !!}
            <div class="input-group date" id="tanggal_selesai" data-target-input="nearest">
                {!! Form::text('tanggal_selesai', null, ['class' => 'form-control datetimepicker-input', 'id'=>'tanggal_selesai', 'data-target'=> '#tanggal_selesai']) !!}
                <div class="input-group-append" data-target="#tanggal_selesai" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    $(function () {
    //Initialize Select2 Elements
    // $('#jenis_kelamin').select2();

        $('#tanggal_mulai').datetimepicker({
            format: 'DD-MM-YYYY'
        });

        $('#tanggal_selesai').datetimepicker({
            format: 'DD-MM-YYYY'
        });

        $('#btncari').click(function () {
            $('.modal-body-find').html('');
            $('.modal-title-find').html("Data Pegawai");
            $('.modal-body-find').load('kontrakkerja/formtablekaryawan', function(){
                $('#vidpegawai').val($('#idpegawai').val());
                // console.log(idpegawai);
            });
        });
        
    });
</script>