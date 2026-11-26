<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
        {{-- @foreach($data as $vdata) --}}
            <table class="table table-striped table-product">
                <tbody>
                    <tr>
                        <td><b>Nama Barang</b></td>
                        <td>{{ $data[0]->nama_barang }}</td>
                    </tr>
                    <tr>
                        <td><b>Jenis</b></td>
                        <td>
                            @if($data[0]->jenis=="masuk")
                                Masuk
                            @elseif($data[0]->jenis=="kembali")
                                Pengembalian
                            @else
                                Keluar/Pinjam
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><b>Jumlah</b></td>
                        <td>{{ $data[0]->jumlah }}</td>
                    </tr>
                    <tr>
                        <td><b>Satuan</b></td>
                        <td>{{ $data[0]->nama_satuan }}</td>
                    </tr>
                    <tr>
                        <td><b>Personil</b></td>
                        <td>{{ $data[0]->nama_personil }}</td>
                    </tr>
                    <tr>
                        <td><b>Daerah Project</b></td>
                        <td>{{ $data[0]->nama_daerah }}</td>
                    </tr>
                    <tr>
                        <td><b>Keterangan</b></td>
                        <td>{{ $data[0]->keterangan }}</td>
                    </tr>
                    
                </tbody>
            </table>
        {{-- @endforeach --}}
    </div>
</div>