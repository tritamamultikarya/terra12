@php
    header("Content-type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=laporan_invoice.xls");
    header("Cache-Control: no-cache, must-revalidate");
    header("Pragma: no-cache");
@endphp

<table width="100%" border="1" style="font-size: 10px;" cellspacing="0" cellpadding="0">
    <thead>
        <tr>
            <th colspan="13" bgcolor="red" style="color: white;">
                PROGRESS PEKERJAAN<br>{{ $tanggalawal }} s/d {{ $tanggalakhir }}<br>
            </th>
        </tr>
        <tr>
            <th colspan="13" bgcolor="black" style="color: white;">PT. TERRA SAMUDRA ENG</th>
        </tr>
        <tr>
            <th>No.</th>
            <th>Nomor Invoice</th>
            <th>Client</th>
            <th>Pekerjaan</th>
            <th>Lokasi</th>
            <th>No. PO</th>
            <th style="width: 8%;">Tanggal Mulai</th>
            <th style="width: 8%;">Tanggal Selesai</th>
            {{-- <th style="width: 8%;">Tanggal Buat</th>
            <th style="width: 8%;">Tanggal Kadaluarsa</th> --}}
            <th style="width: 5%;">Jatuh Tempo</th>
            {{-- <th style="width: 8%;">Tanggal Pelunasan</th> --}}
            <th style="width: 6%;">Dokumen</th>
            <th style="width: 6%;">Invoice</th>
            <th style="width: 6%;">Pembayaran</th>
            <th style="width: 8%;">Harga Project</th>
        </tr>
    </thead>
    <tbody>
        @php $no = 1; @endphp
        @foreach($data as $vdata)
            <tr>
                <td>{{ $no."." }}</td>
                <td>{{ $vdata->nomor }}</td>
                <td>{{ $vdata->nama_perusahaan }}</td>
                <td>{{ strtoupper($vdata->pekerjaan) }}</td>
                <td>{{ $vdata->lokasi }}</td>
                <td>{{ $vdata->no_po }}</td>
                <td>{{ $vdata->rentang_waktu_awal!=null ? date('d-m-Y', strtotime($vdata->rentang_waktu_awal)) : "" }}</td>
                <td>{{ $vdata->rentang_waktu_akhir!=null ? date('d-m-Y', strtotime($vdata->rentang_waktu_akhir)) : "" }}</td>
                {{-- <td>{{ $vdata->tanggal_buat!=null ? date('d-m-Y', strtotime($vdata->tanggal_buat)) : "" }}</td>
                <td>{{ $vdata->tanggal_kadaluarsa!=null ? date('d-m-Y', strtotime($vdata->tanggal_kadaluarsa)) : "" }}</td> --}}
                <td align="right">{{ $vdata->jumlah_hari }}</td>
                {{-- <td>{{ $vdata->tanggal_pelunasan!=null ? date('d-m-Y', strtotime($vdata->tanggal_pelunasan)) : "" }}</td> --}}
                {{-- <td align="center">
                    @if($vdata->status=="sedang berlangsung")
                        <span class="badge badge-primary p-2" style="color: black">Sedang Berlangsung</span>
                    @elseif($vdata->status=="pending")
                        <span class="badge badge-warning p-2">Pending </span>
                    @elseif($vdata->status=="selesai_project")
                        <span class="badge badge-success p-2">Selesai Project </span>
                    @elseif($vdata->status=="invoice_dicetak")
                        <span class="badge badge-secondary p-2" style="color: blue">Invoice Dicetak </span>
                    @elseif($vdata->status=="invoice_dikirim")
                        <span class="badge badge-warning p-2" style="color: orange">Invoice Dikirim </span>
                    @elseif($vdata->status=="lunas")
                        <span class="badge badge-success p-2" style="color: green">Lunas </span>
                    @endif
                </td> --}}
                @if($vdata->status=="dokumen_complete" || $vdata->status=="invoice_dikirim" || $vdata->status=="lunas")
                    <td align="center" bgcolor="green">
                        <span class="badge badge-secondary p-2" style="background-color: green; display:block;">COMPLETE</span>
                    </td>
                @else
                    <td align="center" bgcolor="orange">
                        <span class="badge badge-secondary p-2">DIPROSES </span>
                    </td>
                @endif
                
                @if($vdata->status=="dokumen_complete")
                    <td align="center" bgcolor="orange">
                        <span class="badge badge-secondary p-2" style="background-color: orange; display:block;">DIPROSES </span>
                    </td>
                @elseif($vdata->status=="invoice_dikirim")
                    <td align="center" bgcolor="green">
                        <span class="badge badge-secondary p-2">COMPLETE </span>
                    </td>
                @elseif($vdata->status=="lunas")
                    <td align="center" bgcolor="green">
                        <span class="badge badge-secondary p-2">COMPLETE </span>
                    </td>
                @else
                    <td align="center">
                        <span class="badge badge-secondary p-2">- </span>
                    </td>
                @endif
                
                @if($vdata->status=="dokumen_complete")
                    <td align="center">
                        <span class="badge badge-secondary p-2">- </span>
                    </td>
                @elseif($vdata->status=="invoice_dikirim")
                    <td align="center" bgcolor="orange">
                        <span class="badge badge-secondary p-2">DIPROSES</span>
                    </td>
                @elseif($vdata->status=="lunas")
                    <td align="center" bgcolor="green">
                        <span class="badge badge-secondary p-2">COMPLETE </span>
                    </td>
                @else
                    <td align="center">
                        <span class="badge badge-secondary p-2">- </span>
                    </td>
                @endif

                <td align="right">{{ number_format($vdata->nominal,0,",",".") }}</td>
            </tr>
            @php $no++; @endphp
        @endforeach
    </tbody>
    <tfoot>
    </tfoot>
</table>