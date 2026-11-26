@php
    header("Content-type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=laporan_reshoot_film.xls");
    header("Cache-Control: no-cache, must-revalidate");
    header("Pragma: no-cache");
@endphp

<table id="data-table" class="data-table table table-bordered table-striped" style="width: 100%;"> 
    <thead>
        <tr>
            <th colspan="2"></th>
            <th colspan="2" class="text-primary text-center">Film Pendek</th>
            <th colspan="2" class="text-success text-center">Film Panjang</th>
            <th colspan="3" class="text-info text-center">Total</th>
        </tr>
        <tr>
            {{-- <th>ID</th> --}}
            <th width="5%" align="left">No.</th>
            <th align="left">Nama Personil</th>
            <th width="10%" align="left" class="text-danger">Reshoot</th>
            <th width="10%" align="left" class="text-primary">Produksi</th>
            <th width="10%" align="left" class="text-danger">Reshoot</th>
            <th width="10%" align="left" class="text-success">Produksi</th>

            <th width="10%" class="text-danger">Total Reshoot</th>
            <th width="10%" class="text-primary">Total Film</th>
            <th width="10%" align="left" class="text-info">Pecentage</th>

            {{-- <th width="5%">Aksi</th> --}}
            {{-- <th rowspan="2">Personil</th> --}}
            {{-- <th>Status</th>
            <th style="width:5%">Aksi</th> --}}
        </tr>
            
        {{-- <tr>
            <th class="text-primary">Ambil</th>
            <th class="text-primary">Produksi</th>
            <th class="text-primary">Kembali</th>
            <th class="text-danger">Reshoot</th>
            <th class="text-success">Aktual</th>
            <th class="text-info">Ambil</th>
            <th class="text-info">Produksi</th>
            <th class="text-info">Kembali</th>
            <th class="text-danger">Reshoot</th>
            <th class="text-success">Aktual</th>
            
            <th>Status</th>
            <th style="width:5%">Aksi</th>
        </tr> --}}
        {{-- <tr>
            <th colspan="5">Total</th>
            <th class="text-primary"></th>
            <th class="text-primary"></th>
            <th class="text-primary"></th>
            <th class="text-danger"></th>
            <th class="text-success"></th>
            <th class="text-success"></th>
            <th class="text-success"></th>
            <th class="text-danger"></th>
            <th class="text-danger"></th>
        </tr> --}}
    </thead>
    <tbody>
        @php
            $totalrfilmpendek = 0;
            $totalrfilmpanjang = 0;
            $totalproduksifilmpendek = 0;
            $totalproduksifilmpanjang = 0;
            

        @endphp
        @foreach ($data as $key => $item)
       
        @php
         $hasiltotalfilm = 1;

            $hasilproduksifilm = ($item->produksi_film_pendek + $item->produksi_film_panjang);
            $hasilrsfilm = ($item->reshoot_film_pendek + $item->reshoot_film_panjang);

            if ($hasilproduksifilm !== 0 && $hasilrsfilm != 0) {
                $totalrsfilm = ($hasilrsfilm / $hasilproduksifilm) *100;
            } else {
                $totalrsfilm = 0; // Or handle the case appropriately (e.g., return an error message)
            }
            
            $totalrfilmpendek += $item->reshoot_film_pendek;
            $totalrfilmpanjang += $item->reshoot_film_panjang;

            $totalproduksifilmpendek += $item->produksi_film_pendek;
            $totalproduksifilmpanjang += $item->produksi_film_panjang

            // $hasiltotalfilm = (($item->reshoot_film_pendek + $item->reshoot_film_panjang) / ($item->produksi_film_pendek + $item->produksi_film_panjang) * 100);

        @endphp
            <tr>
                {{-- <td>{{ $item->id }}</td> --}}
                <td align="left">{{ $key + 1 }}</td>
                <td align="left">{{ $item->nama }}</td>
                <td align="left">{{ number_format($item->reshoot_film_pendek, 2, ',', '.') }}</td>
                <td align="left">{{ number_format($item->produksi_film_pendek, 2, ',', '.') }}</td>
                <td align="left">{{ number_format($item->reshoot_film_panjang, 2, ',', '.') }}</td>
                <td align="left">{{ number_format($item->produksi_film_panjang, 2, ',', '.') }}</td>
                <td align="left">{{ number_format($hasilrsfilm, 2, ',', '.') }}</td>
                <td align="left">{{ number_format($hasilproduksifilm, 2, ',', '.') }}</td>
                <td align="left">{{ number_format($totalrsfilm, 2, ',', '.') }} %</td>
                
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <th class="text-primary" colspan="2" align="left">Total:</th>
        <th class="text-danger" align="left">{{ round($totalrfilmpendek, 1) }}</th>
        <th class="text-danger" align="left">{{ round($totalproduksifilmpendek, 1) }}</th>
        <th class="text-danger" align="left">{{ round($totalrfilmpanjang, 1) }}</th>
        <th class="text-danger" align="left">{{ round($totalproduksifilmpanjang, 1) }}</th>
        <th class="text-danger" align="left">{{ round($totalrfilmpendek + $totalrfilmpanjang, 1) }}</th>
        <th class="text-danger" align="left">{{ round($totalproduksifilmpendek + $totalproduksifilmpanjang, 1) }}</th>
        <th class="text-danger" align="left">{{ round(($totalrfilmpendek + $totalrfilmpanjang) / ($totalproduksifilmpendek + $totalproduksifilmpanjang) * 100, 2) }} %</th>
        <th class="text-danger"></th>
        <th class="text-danger"></th>
    </tfoot>
</table>