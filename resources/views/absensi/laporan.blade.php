<style type="text/css" media="print">
    @page { 
      size: landscape; 
      margin: 0;
    }
</style>

<br>
<br>
<table width="100%">
    <tr>
        <td align="center">
            <table>
                <tr>
                    <td valign="top"><img src="{{ url('') }}/public/img/arrahman.jpeg" width="150" height="150" style="padding-right:20px;"/></td>
                    <td style="line-height: 0.5; color:green;" align="center" valign="top">
                        <b><h2>YAYASAN PENDIDIKAN AR-RAHMAN MEDAN</h2></b>
                        <b><h2>Laporan Absensi {{ Session::get('nama_perusahaan') }} </h2></b>
                        <h4>{{ $tanggalawal }} s/d {{ $tanggalakhir }}</h4>
                        <b><h5>JL. H. A. MANAF LUBIS d/h GAPERTA UJUNG NO. 58 TELP. 8450418 MEDAN 20125</h5></b>
                        <b><h5>NSS: 324076006073 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; NPSN: 10259348</h5></b>
                    </td>
                </tr>
            </table>
            
            <hr>
        </td>
    </tr>   
    <tr>
        <td>
            <br>
        <table id="data-table" class="data-table table table-bordered table-striped" width="100%">
                <thead>
                    <tr align="left">
                        <th>NIK</th>
                        <th>Nama Pegawai</th>
                        <th>Hari</th>
                        <th>Datang</th>
                        <th>Pulang</th>
                        <th>Izin</th>
                        <th>Keterangan</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $vdata)
                    <tr>
                        <td>{{ $vdata->nik }}</td>
                        <td>{{ $vdata->nama }}</td>
                        <td>{{ $vdata->hari }}</td>
                        <td>{{ date("d-m-Y H:i:s", strtotime($vdata->datang)) }}</td>
                        <td>{{ date("d-m-Y H:i:s", strtotime($vdata->pulang)) }}</td>
                        <td>{{ $vdata->izin }}</td>
                        <td>{{ $vdata->keterangan }}</td>
                        <td>{{ $vdata->tanggal }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                </tfoot>
            </table>
        </td>
    </tr>   
</table>

<script>
    print();
</script>