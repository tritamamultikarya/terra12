<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
        @foreach($data as $vdata)
            <table class="table table-striped table-product">
                <tbody>
                    <tr>
                        <td width="390">Nama Perusahaan</td>
                        <td>{{ $data[0]->nama }}</td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>{{ $data[0]->alamat }}</td>
                    </tr>
                    <tr>
                        <td>No. Telp</td>
                        <td>{{ $data[0]->no_telp }}</td>
                    </tr>
                    <tr>
                        <td>E-Mail</td>
                        <td>{{ $data[0]->email }}</td>
                    </tr>
                    <tr>
                        <td>Provinsi</td>
                        <td>{{ $data[0]->provinsi }}</td>
                    </tr>
                    <tr>
                        <td>Kabupaten/Kota</td>
                        <td>{{ $data[0]->kabupatenkota }}</td>
                    </tr>
                    <tr>
                        <td>Latitude</td>
                        <td>{{ $data[0]->lat }}</td>
                    </tr>
                    <tr>
                        <td>Longitude</td>
                        <td>{{ $data[0]->long }}</td>
                    </tr>
                    
                </tbody>
            </table>
        @endforeach
    </div>
</div>