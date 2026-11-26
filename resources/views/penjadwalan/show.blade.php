<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
        {{-- @foreach($datapegawai as $vdatapegawai) --}}
            <table class="table" width="100%">
                <tbody>
                    <tr>
                        <td colspan="2"><b>Tanggal:</b> {{ date('d-m-Y', strtotime($data['tanggal'])) }}</td>
                    </tr>
                    <tr>
                        <td colspan="2"><b>Revisi:</b> {{ $data['revisi'] }}</td>
                    </tr>
                    <tr style="background-color: black; color:white;">
                        <th width="60%">Client</th>
                        <th width="30%">Lokasi</th>
                        <th>Waktu</th>
                    </tr>
                    {{-- @php
                        print_r($datapersonil[0]['personil']['nama']);
                    @endphp --}}
                    @foreach($dataclient as $vdata)
                        <tr style="background-color: #faeaea;">
                            <td><b>{{ $vdata['client']['nama_perusahaan'] }}</b></td>
                            <td><b>{{ $vdata['daerahproject']['nama_daerah'] }}</b></td>
                            <td><b>{{ $vdata['waktu'] }}</b></td>
                        </tr>
                        <tr>
                            <td style="border-bottom: none; !important;"><b>Keterangan:</b> {{ $vdata['keterangan'] }}</td>
                        </tr>
                        <tr>
                            <td colspan="3">
                                <table class="table table-borderless">
                                    <tbody>
                                        <tr>
                                            <td width="390"><b>Personil</b></td>
                                            <td><b>Pekerjaan</b></td>
                                        </tr>
                                        @foreach($datapersonil as $vdatapersonil)
                                            @if($vdatapersonil['idclient'] == $vdata['idclient'] && $vdatapersonil['waktu'] == $vdata['waktu'])
                                                @if(!empty($vdatapersonil['idclient']) && !empty($vdatapersonil['idpekerjaan']))
                                                    <tr class="table-sm">
                                                        <td><li>{{ $vdatapersonil['personil']['nama'] }}</li></td>
                                                        <td><b>{{ $vdatapersonil['pekerjaan']['nama_pekerjaan'] }}</b></td>
                                                    </tr>
                                                @endif
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </td>
                        </tr>

                    @endforeach
                </tbody>
            </table>
        {{-- @endforeach --}}
    </div>
</div>