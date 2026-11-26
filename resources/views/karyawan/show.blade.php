<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
        @foreach($data as $vdata)
            <table class="table table-striped table-product">
                <tbody>
                    {{-- <tr>
                        <td width="390">NIK</td>
                        <td>{{ $data[0]->nik }}</td>
                    </tr> --}}
                    <tr>
                        <td>NIK</td>
                        <td>{{ $data[0]->nik }}</td>
                    </tr>
                    <tr>
                        <td>Nama</td>
                        <td>{{ $data[0]->nama }}</td>
                    </tr>
                    <tr>
                        <td>Jenis Kelamin</td>
                        <td>{{ $data[0]->jenis_kelamin }}</td>
                    </tr>
                    <tr>
                        <td>No. HP</td>
                        <td>{{ $data[0]->no_hp }}</td>
                    </tr>
                    <tr>
                        <td>E-Mail</td>
                        <td>{{ $data[0]->email }}</td>
                    </tr>
                    <tr>
                        <td>Jabatan</td>
                        <td>{{ $data[0]->jabatan }}</td>
                    </tr>
                    
                    {{-- <tr>
                        <td>Tanggal Lahir</td>
                        <td>{{ date('d-m-Y', strtotime($data[0]->tanggal_lahir)) }}</td>
                    </tr>
                    <tr>
                        <td>Tanggal Masuk</td>
                        <td>{{ date('d-m-Y', strtotime($data[0]->tanggal_masuk)) }}</td>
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
                    </tr> --}}
                    
                </tbody>
            </table>
        @endforeach
    </div>
</div>