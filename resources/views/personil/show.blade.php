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
                        <td width="390">No. HP</td>
                        <td>{{ $data[0]->nohp }}</td>
                    </tr>
                    <tr>
                        <td width="390">Film Pendek</td>
                        <td>{{ $data[0]->saldo_film_pendek }}</td>
                    </tr>
                    <tr>
                        <td width="390">Film Panjang</td>
                        <td>{{ $data[0]->saldo_film_panjang }}</td>
                    </tr>
                    <tr>
                        <td width="390">Film Gagal</td>
                        <td>{{ $data[0]->reshoot }}</td>
                    </tr>
                </tbody>
            </table>
        @endforeach
    </div>
</div>