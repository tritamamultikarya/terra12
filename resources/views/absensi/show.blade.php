<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
        @foreach($data as $vdata)
            <table class="table table-striped table-product">
                <tbody>
                    <tr>
                        <td width="390">NIK</td>
                        <td>{{ $data[0]->nik }}</td>
                    </tr>
                    <tr>
                        <td>Nama</td>
                        <td>{{ $data[0]->nama }}</td>
                    </tr>
                    <tr>
                        <td>Hari</td>
                        <td>{{ $data[0]->hari }}</td>
                    </tr>
                    <tr>
                        <td>Datang</td>
                        <td>{{ date('H:i:s', strtotime($data[0]->datang)) }}</td>
                    </tr>
                    <tr>
                        <td>Pulang</td>
                        <td>{{ date('H:i:s', strtotime($data[0]->pulang)) }}</td>
                    </tr>
                    <tr>
                        <td>Izin</td>
                        <td>{{ $data[0]->izin }}</td>
                    </tr>
                    <tr>
                        <td>Keterangan</td>
                        <td>{{ $data[0]->keterangan }}</td>
                    </tr>
                    <tr>
                        <td>Tanggal</td>
                        <td>{{ date('d/m/Y', strtotime($data[0]->tanggal)) }}</td>
                    </tr>
                    <tr>
                        <td colspan="2">Lokasi</td>
                    </tr>
                    <tr>
                        <td valign="top" colspan="2">
                            <table width="100%">
                                <td>
                                    <iframe name="framemap" frameBorder="0" src="https://maps.google.com/maps?q={{ $data[0]->lat }}, {{ $data[0]->long }}&t=&z=15&ie=UTF8&iwloc=&output=embed" height="600" class="col-lg-12"></iframe>
                                </td>
                                <td>
                                    <img src="{{ url('images') }}/{{ $data[0]->foto }}" class="col-lg-12">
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