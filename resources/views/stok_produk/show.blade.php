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
                        <td><b>Nama Produk</b></td>
                        <td>{{ $data[0]->nama_produk }}</td>
                    </tr>
                    <tr>
                        <td><b>Jenis Entri</b></td>
                        <td> 
                            @if($data[0]->jenis_entri=="+")
                                {{ "Tambah Produk" }}
                            @endif

                            @if($data[0]->jenis_entri=="-")
                                {{ "Kurang Produk" }}
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><b>Jumlah</b></td>
                        <td>{{ $data[0]->jumlah }}</td>
                    </tr>
                    <tr>
                        <td><b>Keterangan</b></td>
                        <td>{{ $data[0]->keterangan }}</td>
                    </tr>
                    <tr>
                        <td><b>Tanggal</b></td>
                        <td>{{ date("d/m/Y H:i:s", strtotime($data[0]->tanggal)); }}</td>
                    </tr>
                    {{-- <tr>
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
                    </tr> --}}
                    
                </tbody>
            </table>
        @endforeach
    </div>
</div>