

@foreach($data as $vdata)
    @php
        $arrcolumn[$vdata->tanggal][] = $vdata;
        $arrclient[$vdata->client[0]->nama_perusahaan] = 1;
    @endphp
@endforeach

@php
    $jum = 1;
@endphp

<table width="100%" border="1">
    <thead>
        <tr style="text-align: left;">
            <th>Tanggal</th>
            <th>Klien</th>
            <th>Project</th>
            <th>Lokasi</th>
            <th>Pekerjaan</th>
            <th>Shift</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        {{-- @foreach($data as $vdata)
       <tr>
            @if($jum<=1)
                <td>{{ $vdata->nama_project }}</td>
                <td>{{ $vdata->daerahproject[0]->nama_daerah }}</td>
                <td>{{ $vdata->pekerjaan[0]->nama_pekerjaan }}</td>
                <td>{{ $vdata->shift }}</td>
            <td></td>
            @endif
       </tr>
       @endforeach --}}
        @foreach($arrcolumn as $vdata2)
            @foreach($vdata2 as $k => $vdata)
            @php
                // if($vdata->tanggal==$vdata2->tanggal){
                    // $arrcolumn[$vdata->tanggal][] = $vdata2->tanggal;
                // }

                // echo "jumlah baris ".$vdata2->tanggal." = ".count($arrcolumn[$vdata2->tanggal])."<br>";
                // exit;
            @endphp
            <tr>
                @php if($k==0) : @endphp
                    <td rowspan={{ count($vdata2) }}>{{ $vdata->tanggal }}</td>
                @php endif @endphp
                {{-- @php if($k==0) : @endphp
                    <td rowspan={{ count($arrclient) }}>{{ $vdata->client[0]->nama_perusahaan }}</td>
                @php endif @endphp --}}
                <td>{{ $vdata->client[0]->nama_perusahaan }}</td>
                <td>{{ $vdata->nama_project }}</td>
                <td>{{ $vdata->daerahproject[0]->nama_daerah }}</td>
                <td>{{ $vdata->pekerjaan[0]->nama_pekerjaan }}</td>
                <td>{{ $vdata->shift }}</td>
                <td></td>
            
                
            </tr>
            @endforeach   
        @endforeach
    </tbody>
    <tfoot>
    </tfoot>
</table>