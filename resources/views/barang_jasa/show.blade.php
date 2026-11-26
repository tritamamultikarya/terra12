<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
        @foreach($data as $vdata)
            <table class="table table-striped table-product">
                <tbody>
                    <tr>
                        <td width="390"><b>Kategori Produk</b></td>
                        <td>{{ $data[0]->kategori_produk }}</td>
                    </tr>
                    <tr>
                        <td><b>Nama Produk</b></td>
                        <td>{{ $data[0]->nama }}</td>
                    </tr>
                    <tr>
                        <td><b>Aktif Stok</b></td>
                        <td>{{ $data[0]->aktif_stok==0? "Tidak Aktif" : "Aktif" }}</td>
                    </tr>
                    <tr>
                        <td><b>Sisa Stok</b></td>
                        <td>{{ $data[0]->jumlah_stok }}</td>
                    </tr>
                    <tr>
                        <td><b>Harga Modal</b></td>
                        <td>{{ number_format($data[0]->harga_modal,0,",",".") }}</td>
                    </tr>
                    <tr>
                        <td><b>Harga Jual</b></td>
                        <td>{{ number_format($data[0]->harga,0,",",".") }}</td>
                    </tr>
                    <tr>
                        <td><b>Deskripsi</b></td>
                        <td>{{ $data[0]->deskripsi }}</td>
                    </tr>
                    <tr>
                        <td valign="top" colspan="2">
                            <table width="100%">
                                <td align="center">
                                    @if(!empty($data[0]->foto))
                                        <img src="{{ url('public/images') }}/{{ $data[0]->foto }}" width="300" height="300">
                                    @else
                                        <img src="{{ url('public/img') }}/Nophoto.jpeg" width="300" height="300">
                                    @endif
                                    
                                </td>
                            </table>
                        </td>
                        <!-- <td>Study&amp;Home Office</td> -->
                    </tr>
                    
                </tbody>
            </table>
        @endforeach
    </div>
</div>