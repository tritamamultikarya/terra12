<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
        @foreach($data as $vdata)
            <table class="table table-striped table-product">
                <tbody>
                    <tr>
                        <td width="390">Nama</td>
                        <td>{{ $data[0]->nama }}</td>
                    </tr>
                    <tr>
                        <td>Tipe Kerja</td>
                        <td>{{ $data[0]->nama_tipe }}</td>
                    </tr>
                    <tr>
                        <td>Lama Kontrak</td>
                        <td>{{ $data[0]->lama_kontrak }} Bulan</td>
                    </tr>
                    <tr>
                        <td>Tanggal Mulai</td>
                        <td>{{ date('d-m-Y', strtotime($data[0]->tanggal_mulai)) }}</td>
                    </tr>
                    <tr>
                        <td>Tanggal Selesai</td>
                        <td>{{ date('d-m-Y', strtotime($data[0]->tanggal_selesai)) }}</td>
                    </tr>
                    
                </tbody>
            </table>
        @endforeach
    </div>
</div>