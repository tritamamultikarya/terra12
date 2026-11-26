<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
        @foreach($data as $vdata)
            <table class="table table-striped table-product">
                <tbody>
                    <tr>
                        <td>Kirim Ke</td>
                        <td>{{ empty($data[0]->toko[0]->nama)? "Semua" : $data[0]->toko[0]->nama}}</td>
                    </tr>
                    <tr>
                        <td>Pesan</td>
                        <td>{{ $data[0]->pesan }}</td>
                    </tr>
                    <tr>
                        <td>Tanggal</td>
                        <td>{{ $data[0]->created_at }}</td>
                    </tr>
                    
                </tbody>
            </table>
        @endforeach
    </div>
</div>