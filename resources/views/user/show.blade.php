<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
        @foreach($data as $vdata)
            <table class="table table-striped table-product">
                <tbody>
                    <tr>
                        <td width="390"><b>Toko</b></td>
                        <td>{{ $data[0]->nama_toko }}</td>
                    </tr>
                    <tr>
                        <td><b>Nama</b></td>
                        <td>{{ $data[0]->nama }}</td>
                    </tr>
                    <tr>
                        <td><b>Username</b></td>
                        <td>{{ $data[0]->aktif_stok }}</td>
                    </tr>
                    
                </tbody>
            </table>
        @endforeach
    </div>
</div>