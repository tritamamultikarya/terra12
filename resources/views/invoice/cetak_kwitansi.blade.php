<style>
    @media print{
        @page {
            margin-top: 0;
            margin-bottom: 0;
            padding-left: 50px;
            padding-right: 50px;
            size: A4 portrait;
            /* font-size: 8pt; */
            
        }

        body {
            -webkit-print-color-adjust: exact !important;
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

@php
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

    function penyebut($nilai) {
		$nilai = abs($nilai);
		$huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
		$temp = "";
		if ($nilai < 12) {
			$temp = " ". $huruf[$nilai];
		} else if ($nilai <20) {
			$temp = penyebut($nilai - 10). " belas";
		} else if ($nilai < 100) {
			$temp = penyebut($nilai/10)." puluh". penyebut($nilai % 10);
		} else if ($nilai < 200) {
			$temp = " seratus" . penyebut($nilai - 100);
		} else if ($nilai < 1000) {
			$temp = penyebut($nilai/100) . " ratus" . penyebut($nilai % 100);
		} else if ($nilai < 2000) {
			$temp = " seribu" . penyebut($nilai - 1000);
		} else if ($nilai < 1000000) {
			$temp = penyebut($nilai/1000) . " ribu" . penyebut($nilai % 1000);
		} else if ($nilai < 1000000000) {
			$temp = penyebut($nilai/1000000) . " juta" . penyebut($nilai % 1000000);
		} else if ($nilai < 1000000000000) {
			$temp = penyebut($nilai/1000000000) . " milyar" . penyebut(fmod($nilai,1000000000));
		} else if ($nilai < 1000000000000000) {
			$temp = penyebut($nilai/1000000000000) . " trilyun" . penyebut(fmod($nilai,1000000000000));
		}     
		return $temp;
	}
 
	function terbilang($nilai) {
		if($nilai<0) {
			$hasil = "minus ". trim(penyebut($nilai));
		} else {
			$hasil = trim(penyebut($nilai));
		}     		
		return $hasil;
	}
@endphp

<div style="padding-left:20px; padding-right:20px;">
    <table style="width: 100%;" border="0">
        <tr>
            <td colspan="7">
                <table style="width: 100%;">
                    <tr>
                        <td rowspan="2" style="width: 130px; vertical-align: top;">
                            <img src="{{ url('public/img/terra.png') }}" alt="AdminLTELogo" width="190">
                        </td>
                        <td align="left"><font size="6">&nbsp;&nbsp;<b>PT. Ter<font color="red">r</font>a Samudra Eng</b></font></td>
                        <td rowspan="2" style="text-align: right; vertical-align: top;">
                            <img src="{{ url('public/img/symbol.png') }}" alt="AdminLTELogo" width="225">
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: top; text-align: left; font-size: 7pt;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;CONTRACTOR – ENGINEERING – INSPECTION – SERTIFICATION – GENERAL SUPPLIER</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="7" style="font-size: 12pt;">
                <br>
                <br>
                <br>
                <br>
            </td>
        </tr>
        <tr>
            <td colspan="7" align="center" style="font-size: 18pt;"><b>KWITANSI</b></td>
        </tr>
        <tr>
            <td colspan="7" align="center">{{ $data[0]->kwitansi_number }}</td>
        </tr>
        <tr>
            <td colspan="7" align="center">
                <br><br><br>
                <table style="width: 70%;">
                    <tr>
                        <td style="width: 30%;">Diterima dari:</td>
                        <td>: <b>{{ strtoupper($data[0]->client) }}</b></td>
                    </tr>
                    <tr>
                        <td>Sejumlah</td>
                        <td>: {{ ucwords(terbilang($data[0]->nominal)) }} Rupiah</td>
                    </tr>
                    <tr>
                        <td>Untuk Pembayaran</td>
                        <td>: Pembayaran invoice dengan nomor<br> &nbsp;&nbsp;{{ $data[0]->nomor }}</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="7" align="center"><br><br><br></td>
        </tr>
        <tr>
            <td colspan="5" style="vertical-align: top; width: 50%;">
                <div style="margin-left:28%; margin-right:28%; line-height: 3px; text-align: center;">
                    <hr style="border: 2px solid black;"> 
                    <b><h1>{{ number_format($data[0]->nominal, 0, ",", ".") }},-</h1></b>
                    <hr style="border: 2px solid black;"> 
                </div>
            </td>
            <td colspan="1">
                <div style="margin-right:20%;">
                    Bekasi, {{ date('d') }} {{ $bulan[(int)date('m')] }} {{ date('Y') }}<br>
                    <b>PT.  TER<font color="red">R</font>A SAMUDRA ENG.</b>
                    <br><br><br><br><br><br>
                    <u><b>MEYDI NINDIA LARASATI</b></u><br>
                Keuangan
                </div>
            </td>
            <td>
                
            </td>    
        </tr>
    </table>
</div>
<script>
    print();
</script>