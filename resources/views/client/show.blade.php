<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
        @foreach($data as $vdata)
            <table class="table table-striped table-product">
                <tbody>
                    <tr>
                        <td width="390">Nama Perusahaan</td>
                        <td>{{ $data[0]->nama_perusahaan }}</td>
                    </tr>
                    <tr>
                        <td>PIC</td>
                        <td>{{ $data[0]->pic }}</td>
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
                        <td>Alamat</td>
                        <td>{{ $data[0]->alamat }}</td>
                    </tr>
                </tbody>
            </table>
        @endforeach
    </div>
</div>