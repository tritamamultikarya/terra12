<form id="form">
    {!! Form::hidden('id', '', ['id'=>'id']) !!}
    <div class="card-body">
        <div class="row"> 
            <div class="col-lg-2 form-group">
                {!! Form::label('karyawan', 'Karyawan *') !!}
            </div>
            <div class="col form-group">
                {!! Form::select('karyawan', $datapegawai, null, ['class' => 'form-control custom-select', 'id'=>'karyawan']) !!}
            </div>
        </div>
        @foreach($datakriteirapenilaian as $vdata)
            <div class="row"> 
                <div class="col-lg-2 form-group">
                    {!! Form::label('nama_kriteria', $vdata->nama_kriteria.' *') !!}
                    {!! Form::hidden('kriteria[]', $vdata->id, ['id'=>'kriteria']) !!}
                    {!! Form::hidden('idpenilaian['.$vdata->id.']', '', ['id'=>'idpenilaian'.$vdata->id]) !!}
                </div>
                <div class="col form-group">
                    {!! Form::select('nilai['.$vdata->id.']', $datanilai, null, ['class' => 'form-control custom-select', 'id'=>'nilai'.$vdata->id]) !!}
                </div>
            </div>
        @endforeach
    </div>
</form>

<script>
  $(function () {
    //Initialize Select2 Elements
    $('#karyawan').select2({
        placeholder: "Please select a country",
        allowClear: true
    });

    $('#nilai').select2({
        placeholder: "Please select a country",
        allowClear: true
    });
    // $('select[name="min_select[]"] option:selected').select2();

  });
</script>