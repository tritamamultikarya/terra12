<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
        @foreach($data as $vdata)
            <table class="table table-striped table-product">
                <tbody>
                    <tr>
                        <td width="390">Client</td>
                        <td><b>{{ $data[0]->clients[0]->nama_perusahaan }}</b></td>
                    </tr>
                    <tr>
                        <td>Pekerjaan</td>
                        <td>{{ $data[0]->pekerjaan }}</td>
                    </tr>
                    <tr>
                        <td>Tanggal Mulai</td>
                        <td>{{ date('d-m-Y', strtotime($data[0]->rentang_waktu_awal)) }}</td>
                    </tr>
                    <tr>
                        <td>Tanggal Selesai</td>
                        <td>{{ date('d-m-Y', strtotime($data[0]->rentang_waktu_akhir)) }}</td>
                    </tr>
                    <tr>
                        <td>Nominal</td>
                        <td>{{ number_format($data[0]->nominal,0,",",".") }}</td>
                    </tr>
                    <tr>
                        <td>PIC</td>
                        <td>{{ $data[0]->clients[0]->pic }}</td>
                    </tr>
                    <tr>
                        <td>No. Telp</td>
                        <td>{{ $data[0]->clients[0]->no_telp }}</td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td>
                            @if($data[0]->status=="sedang berlangsung")
                                <span class="badge badge-dark p-2"> Sedang Berlangsung </span>
                            @elseif($data[0]->status=="pending")
                                <span class="badge badge-warning p-2"> Pending </span>
                            @elseif($data[0]->status=="dokumen_diproses")
                                <span class="badge badge-warning p-2">Dokumen Diproses </span>
                            @elseif($data[0]->status=="dokumen_complete")
                                <span class="badge badge-warning p-2">Dokumen Complete </span>
                            @elseif($data[0]->status=="invoice_dibuat")
                                <span class="badge badge-dark p-2">Invoice Dibuat </span>
                            @elseif($data[0]->status=="invoice_dicetak")
                                <span class="badge badge-secondary p-2">Invoice Dicetak </span>
                            @elseif($data[0]->status=="invoice_dikirim")
                                <span class="badge badge-danger p-2">Invoice Dikirim </span>
                            @elseif($data[0]->status=="lunas")
                                <span class="badge badge-success p-2">Lunas </span>
                            @endif
                            <br>
                            {{ $data[0]->keterangan_status }}
                        </td>
                    </tr>
                </tbody>
            </table>
        @endforeach
    </div>
</div>