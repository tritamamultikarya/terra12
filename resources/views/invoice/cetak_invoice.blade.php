<html>
<head>
    <title>Cetak Invoice</title>
</head>
<style>
    .page-break {
        page-break-after: always;
    }

    @media print{
        @page {
            margin-top: 0;
            margin-bottom: 0;
            padding-left: 50px;
            padding-right: 50px;
            size: A4 portrait;
            font-family: Verdana, Geneva, Tahoma, sans-serif
            
        }

        body {
            -webkit-print-color-adjust: exact !important;
            /* font-size: 6pt; */
            /* padding-top: 50px;
            padding-bottom: 50px ; */
        }

        button{
            background: black;
            display: none;
        }

        
    
        /* div.divFooter {
            position: fixed;
            bottom: 10;
        }

        div.divFooterSG {
            position: fixed;
            bottom: 300;
            right: 50;
        } */
        
    }

</style>
<body>

<div style="padding-left:20px; padding-right:20px; font-family: Calibri, sans-serif;" class="cinvoice" >
    <br><br>
    <table style="width: 100%; border-collapse: collapse; border-spacing: 0;">
        <tr style="font-size: 12pt;">
            <td colspan="7">
                <table style="width: 100%;">
                    <tr>
                        <td rowspan="5" style="width: 130px; vertical-align: top;">
                            <img src="{{ public_path("img/terra.png") }}" alt="PT. Terra Samudra Eng" width="120">
                        </td>
                        <td align="left"><font size="4">&nbsp;&nbsp;<b>PT. Ter<font color="red">r</font>a Samudra Eng</b></font></td>
                        <td rowspan="2" style="text-align: right; vertical-align: top;">
                            <img src="{{ public_path("img/symbol.png") }}" alt="AdminLTELogo" width="150">
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: top; text-align: left; font-size: 4pt;">&nbsp;&nbsp;CONTRACTOR – ENGINEERING – INSPECTION – SERTIFICATION – GENERAL SUPPLIER</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="7" style="font-size: 8pt; font-weight: bold;" align="left">
                Kepada Yth: <br>
                {{ strtoupper($data[0]->clients[0]->nama_perusahaan) }}<br>
                <div style="font-weight: normal; width: 250px; font-size: 8pt;">{{ ucwords($data[0]->clients[0]->alamat) }}</div><br>
                
                {{-- {{ strtoupper($data[0]->clients[0]->kota) }} --}}
            </td>
        </tr>
        <tr>
            <td colspan="7" align="center" style="font-size: 10pt;"><b>INVOICE</b></td>
        </tr>
        <tr>
            <td colspan="7" align="center" style="font-size: 8pt;">Nomor: {{ $data[0]->invoice[0]->nomor }}</td>
        </tr>
         <tr>
            <td colspan="7" align="center" style="font-size: 10pt;"><br></td>
        </tr>
        <tr>
            <td colspan="7">
                <table style="width: 100%;">
                    <tr style="font-size: 8pt">
                        <td style="font-weight: bold;">
                            PO Number: <span style="font-weight: normal;">{{ $data[0]->no_po }}</span>
                            <div style="font-weight: normal;">
                                @php
                                    $additional_lines = explode("<br />", $data[0]->invoice[0]->additional ?? "");
                                    for ($i=0; $i < count($additional_lines); $i++) { 
                                        // if ($i == 0) continue;
                                        echo nl2br($additional_lines[$i]);
                                    }
                                @endphp
                                {{-- {{ str_ireplace("<br /> ", "\n", explode("\n", $data[0]->invoice[0]->additional))[0] ?? "" }} --}}
                            </div>
                        </td>
                       
                    </tr>
                    {{-- <tr>
                        <td></td>
                        <td>Project</td>
                        <td>: {{ $data[0]->pekerjaan }}</td>
                    </tr> --}}
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="7" align="center">
                <table width="100%" class="table table-striped" style="font-size: 8pt; border-spacing: 0;">
                    <tr style="background-color: rgb(222, 222, 222);" height="30px">
                        {{-- <th>Pekerjaan</th> --}}
                        <th width="15%" style="text-align: left; padding: 5px;">Tanggal</th>
                        <th width="30%" style="text-align: left; padding: 5px;">Request Reff.</th>
                        <th width="5%" style="text-align: right; padding: 5px;">Qty</th>
                        <th width="10%" style="text-align: left; padding: 5px;">Satuan</th>
                        <th width="10%" style="text-align: right; padding: 5px;">Harga</th>
                        <th width="15%" style="text-align: right; padding: 5px;">Total</th>
                    </tr>
                    @php
                        $i=1;
                        $totalamount = 0;
                
                        $bulan = [
                            1 => "Januari",
                            2 => "Februari",
                            3 => "Maret",
                            4 => "April",
                            5 => "Mei",
                            6 => "Juni",
                            7 => "Juli",
                            8 => "Agustus",
                            9 => "September",
                            10 => "Oktober",
                            11 => "November",
                            12 => "Desember",
                        ];

                        $prevCategory = null;
                        $categoryRowspan = 0;

                        $grouped_data = [];
                        foreach ($data[0]->invoice[0]->invoicedetail as $row) {

                            $group_key = $row->pekerjaans->alias; // Group by the 'name' column
                            if (!isset($grouped_data[$group_key])) {
                                $grouped_data[$group_key] = [];
                            }
                            $grouped_data[$group_key][] = $row;
                        }
                        
                    @endphp
                    @foreach($grouped_data as $group_name => $rows_in_group)
                        <tr>
                            <td></td>
                            <td colspan="5" style="padding-left: 5px;" height="20px"><b>{{ $group_name }}</b></td>
                        </tr>

                        @foreach($rows_in_group as $index => $vdata)
                            @php
                                if ($vdata->tanggal_pekerjaan !== $prevCategory) {
                                    $categoryRowspan = 0;
                                    foreach (array_slice($rows_in_group, $index) as $subRow) {
                                        if ($subRow->tanggal_pekerjaan === $vdata->tanggal_pekerjaan) {
                                            $categoryRowspan++;
                                        } else {
                                            break;
                                        }
                                    }
                                    $prevCategory = $vdata->tanggal_pekerjaan;
                                }

                            @endphp
                            <tr style="background-color: white;">
                                @if ($categoryRowspan > 0)
                                    <td align="left" rowspan="{{ $categoryRowspan }}">
                                        <span style="padding-left: 10px;">{{  date('d-m-Y', strtotime($vdata->tanggal_pekerjaan)) }}</span>
                                    </td>
                                    @php $categoryRowspan = 0; @endphp
                                @endif
                                {{-- <td align="left"><span style="padding-left: 10px;">{{  date('d-m-Y', strtotime($vdata->tanggal_pekerjaan)) }}</span></td> --}}
                                <td align="left" height="15px"><span style="padding-left: 10px;">{{ $vdata->deskripsiitem->nama_item }}</span></td>
                                <td align="right" style="padding-right: 5px;">{{ number_format($vdata->qty,0,",",".") }}</td>
                                <td align="left" style="padding-left: 5px;">{{ $vdata->satuan->nama }}</td>
                                <td align="right">{{ number_format($vdata->harga,0,",",".") }}</td>
                                <td align="right">{{ number_format($vdata->total_harga,0,",",".") }}</td>
                            </tr>
                        @endforeach

                        <tr>
                            <td colspan="6"><hr style="height: 1px; border:none; background-color:#000;"></td>
                        </tr>
                    @endforeach
                    <tr style="border-top: 1px solid black; background-color: white;" class="text-success">
                        <td colspan="5" align="right" height="15px"><b>Sub Total:</b></td>
                        <td align="right"><b>{{ number_format($data[0]->invoice[0]->harga_project,0,",",".") }}</b></td>
                    </tr> 
                    @foreach($data[0]->invoice[0]->invoicelainnya as $vdata)
                        @if($vdata->jenis=="diskon")
                             <tr style="border-top: 1px solid black; background-color: white;" class="text-success">
                                <td colspan="5" align="right"><b>{{ $vdata->deskripsilainnya->nama_deskripsi }} ({{ $vdata->nominal}}%):</b></td>
                                <td align="right"><b>{{ number_format($vdata->total,0,",",".") }}</b></td>
                            </tr> 
                        @else
                             <tr style="border-top: 1px solid black; background-color: white;" class="text-success">
                                <td colspan="5" align="right"><b>{{ $vdata->deskripsilainnya->nama_deskripsi }}:</b></td>
                                <td align="right"><b>{{ number_format($vdata->total,0,",",".") }}</b></td>
                            </tr> 
                        @endif
                    @endforeach
                    <tr style="border-top: 1px solid black; background-color: white;" class="text-default">
                        <td colspan="5" align="right" height="15px"><b>Ppn (11%):</b></td>
                        <td align="right"><b>{{ number_format($data[0]->invoice[0]->ppn,0,",",".") }}</b></td>
                    </tr> 

                    @if($data[0]->invoice[0]->pph > 0)
                        <tr style="border-top: 1px solid black; background-color: white;" class="text-default">
                            <td colspan="5" align="right" height="15px"><b>Pph23 (2%):</b></td>
                            <td align="right"><b>{{ number_format($data[0]->invoice[0]->pph,0,",",".") }}</b></td>
                        </tr>
                    @endif

                    <tr style="border-top: 1px solid black; background-color: white;" class="text-primary">
                        <td colspan="5" align="right" height="15px"><b>Total:</b></td>
                        <td align="right"><b>{{ number_format($data[0]->invoice[0]->total,0,",",".") }}</b></td>
                    </tr> 
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="7" align="center"><br></td>
        </tr>
        <tr>
            @if($data[0]->invoice[0]->ppn > 0)
                <td colspan="6" style="vertical-align: top; width: 80%; font-size: 8pt;" align="left">
                    Bank referance;<br>
                    PT. TERRA SAMUDRA ENG<br>
                    Rek No. 156-00-1344366-0<br>
                    BANK MANDIRI
                </td>
            @else
                <td colspan="6" style="vertical-align: top; width: 80%; font-size: 8pt;" align="left">
                    Bank referance;<br>
                    RAHMAN SYAH PUTRA<br>
                    Rek No. 156-00-1671139-4<br>
                    BANK MANDIRI
                </td>
            @endif

            <td style="vertical-align: top; font-size: 8pt;" align="center">
                {{-- <div> --}}
                <div>Bekasi, {{ date('d') }} {{ $bulan[(int)date('m')] }} {{ date('Y') }}</div>
                <div>PT. TERRA SAMUDRA ENG.</div>
                {{-- <div><img src="{{ public_path("img/ttd_meydi.png") }}" alt="PT. Terra Samudra Eng" height="100"></div> --}}
                <br>
                <br>
                <br>
                <br>
                <br>
                <u>MEYDI NINDIA LARASATI</u><br>
                Keuangan
                {{-- <div> --}}
            </td>   
        </tr>
    </table>
</div>
</body>     
</html>