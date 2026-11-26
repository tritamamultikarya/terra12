<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
        @foreach($datapegawai as $vdatapegawai)
            <table class="table table-striped table-product">
                <tbody>
                    <tr>
                        <td width="390">Nama Karyawan</td>
                        <td>{{ $vdatapegawai->nama }}</td>
                    </tr>
                    @foreach($data as $vdata)
                        <tr>
                            <td>{{ $vdata->nama_kriteria }}</td>
                            <td>{{ $vdata->label }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach
    </div>
</div>