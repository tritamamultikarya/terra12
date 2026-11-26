<form id="form">
    {!! Form::hidden('id', '', ['id'=>'id']) !!}
    <div class="card-body">
        <div class="form-group">
            {!! Form::label('nama_perusahaan', 'Nama Perusahaan: *') !!}
            {!! Form::text('nama_perusahaan', null, ['class' => 'form-control']) !!}
        </div>
        <div class="form-group">
            {!! Form::label('alamat', 'Alamat: *') !!}
            {!! Form::textarea('alamat', null, ['class' => 'form-control']) !!}
        </div>
        <div class="form-group">
            {!! Form::label('no_telp', 'No. Telp: *') !!}
            {!! Form::text('no_telp', null, ['class' => 'form-control']) !!}
        </div>
        <div class="form-group">
            {!! Form::label('email', 'E-mail: *') !!}
            {!! Form::text('email', null, ['class' => 'form-control']) !!}
        </div>
        <div class="form-group">
            {!! Form::label('provinsi', 'Provinsi: *') !!}
            {!! Form::select('provinsi', $dataprovinsi, null, ['placeholder' => 'Pilih', 'class' => 'form-control custom-select', 'id'=>'provinsi']) !!}
        </div>
        <div class="form-group">
            {!! Form::label('kabupaten_kota', 'Kabupaten/Kota: *') !!}
            {!! Form::select('kabupaten_kota', [], null, ['placeholder' => 'Pilih', 'class' => 'form-control custom-select', 'id'=>'kabupaten_kota']) !!}
        </div>
        <div class="form-group">
            {!! Form::label('lat', 'Lat:') !!}
            {!! Form::text('lat', null, ['class' => 'form-control']) !!}
        </div>
        <div class="form-group">
            {!! Form::label('long', 'Long:') !!}
            {!! Form::text('long', null, ['class' => 'form-control']) !!}
        </div>
    </div>
</form>

<script>
    $('#provinsi').on('change', function() {
        let id = $(this).val();

        $.ajax({
            url: "{{ url('daerah') }}/"+id+"/showkabupatenkota",
            type: "GET",
            data : {"_token":"{{ csrf_token() }}"},
            dataType: "json",
            success:function(data)
            {
                if(data){
                    $('#kabupaten_kota').empty();
                    $('#kabupaten_kota').append('<option value="">Pilih</option>'); 
                    $.each(data, function(key, course){
                        $('select[name="kabupaten_kota"]').append('<option value="'+ course.id +'">' + course.nama+ '</option>');
                    });
                }else{
                    $('#kabupaten_kota').empty();
                }
            }
        });
    });
</script>