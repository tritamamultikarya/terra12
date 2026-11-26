@php
    header("Content-type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=laporan_tracking.xls");
    header("Cache-Control: no-cache, must-revalidate");
    header("Pragma: no-cache");
@endphp

<table width="100%" border="1">
    <thead>
        <tr>
            <th style="width: 15%;">Nomor</th>
            <th>Client</th>
            <th>Pekerjaan</th>
            <th>No.PO</th>
            <th style="width: 8%;">Harga Project</th>
            <th style="width: 8%;">Tanggal Mulai</th>
            <th style="width: 8%;">Tanggal Selesai</th>
            <th style="width: 8%;">Tanggal Invoice</th>
            <th style="width: 8%;">Tanggal Kadaluarsa</th>
            <th style="width: 5%;">Jatuh Tempo</th>
            <th style="width: 8%;">Tanggal Pelunasan</th>
            <th style="width: 6%;">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $vdata)
            <tr>
                <td>{{ $vdata->nomor }}</td>
                <td>{{ $vdata->nama_perusahaan }}</td>
                <td>{{ strtoupper($vdata->pekerjaan) }}</td>
                <td>{{ strtoupper($vdata->no_po) }}</td>
                <td align="right">{{ number_format($vdata->nominal,0,",",".") }}</td>
                <td>{{ $vdata->rentang_waktu_awal!=null ? date('d-m-Y', strtotime($vdata->rentang_waktu_awal)) : "" }}</td>
                <td>{{ $vdata->rentang_waktu_akhir!=null ? date('d-m-Y', strtotime($vdata->rentang_waktu_akhir)) : "" }}</td>
                <td>{{ $vdata->tanggal_buat!=null ? date('d-m-Y', strtotime($vdata->tanggal_buat)) : "" }}</td>
                <td>{{ $vdata->tanggal_buat!=null ? date('d-m-Y', strtotime($vdata->tanggal_buat)) : "" }}</td>
                <td align="right">{{ $vdata->jumlah_hari }}</td>
                <td>{{ !empty($vdata->tanggal_buat) ? date('d-m-Y', strtotime($vdata->tanggal_buat)) : "" }}</td>
                <td align="center">
                    @if($vdata->status=="sedang berlangsung")
                        <span class="badge badge-primary p-2" style="color: black">Sedang Berlangsung</span>
                    @elseif($vdata->status=="dokumen_diproses")
                        <span class="badge badge-warning p-2" style="color: orange">Dokumend Diproses</span>
                    @elseif($vdata->status=="dokumen_complete")
                        <span class="badge badge-warning p-2" style="color: blue">Dokumend Complete</span>
                    @elseif($vdata->status=="pending")
                        <span class="badge badge-warning p-2" style="color: red">Pending </span>
                    @elseif($vdata->status=="selesai_project")
                        <span class="badge badge-success p-2" style="color: green">Selesai Project </span>
                    @elseif($vdata->status=="invoice_dicetak")
                        <span class="badge badge-secondary p-2" style="color: blue">Invoice Dicetak </span>
                    @elseif($vdata->status=="invoice_dikirim")
                        <span class="badge badge-warning p-2" style="color: orange">Invoice Dikirim </span>
                    @elseif($vdata->status=="lunas")
                        <span class="badge badge-success p-2" style="color: green">Lunas </span>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
    </tfoot>
</table>