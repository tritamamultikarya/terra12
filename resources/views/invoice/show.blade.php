<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
        {{-- @php
            echo "<pre>";
            print_r($data);
            echo "</pre>";
        @endphp --}}
        {{-- @foreach($data as $vdata) --}}
            <table class="table table-striped table-product">
                <tbody>
                    <tr>
                        <td width="390">No. Invoice</td>
                        <td><b>{{ $data[0]->invoice[0]->nomor }}</b></td>
                    </tr>
                    {{-- <tr>
                        <td width="390">PO Number</td>
                        <td><b>{{ $data[0]->po_number }}</b></td>
                    </tr>
                    <tr>
                        <td width="390">Kwitansi Number</td>
                        <td><b>{{ $data[0]->kwitansi_number }}</b></td>
                    </tr> --}}
                    <tr>
                        <td width="390">Client</td>
                        <td><b>{{ $data[0]->clients[0]->nama_perusahaan }}</b></td>
                    </tr>
                    <tr>
                        <td>Pekerjaan</td>
                        <td>{{ $data[0]->pekerjaan }}</td>
                    </tr>
                    <tr>
                        <td width="390">PIC</td>
                        <td><b>{{ $data[0]->clients[0]->pic_client }}</b></td>
                    </tr>
                    <tr>
                        <td width="390">No. Telp</td>
                        <td><b>{{ $data[0]->no_telp_client }}</b></td>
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
                        <td>Harga Project</td>
                        <td>{{ number_format($data[0]->nominal,0,",",".") }}</td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td>
                            @if($data[0]->status=="sedang berlangsung")
                                <span class="badge badge-primary p-2">Sedang Berlangsung</span>
                            @elseif($data[0]->status=="pending")
                                <span class="badge badge-warning p-2">Pending </span>
                            @elseif($data[0]->status=="selesai_project")
                                <span class="badge badge-success p-2">Selesai Project </span>
                            @elseif($data[0]->status=="invoice_dicetak")
                                <span class="badge badge-secondary p-2">Invoice Dicetak </span>
                            @elseif($data[0]->status=="invoice_dikirim")
                                <span class="badge badge-warning p-2">Invoice Dikirim </span>
                            @elseif($data[0]->status=="lunas")
                                <span class="badge badge-success p-2">Lunas </span>
                            @endif
                            <br>
                            {{ $data[0]->keterangan_status }}
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">Detail Project:</td>
                    </tr>
                    <tr>
                        <td colspan="2" valign="top" style="background-color: white; font-weight: bold;">
                            <table width="100%" class="table table-striped">
                                <tr style="background-color: aliceblue;">
                                    <th width="15%" style="text-align: left;">Tanggal</th>
                                    <th width="30%" style="text-align: left;">Deskripsi Item</th>
                                    <th width="5%" style="text-align: right;">Qty</th>
                                    <th width="10%" style="text-align: left;">Satuan</th>
                                    <th width="10%" style="text-align: right;">Harga</th>
                                    <th width="15%" style="text-align: right;">Total</th>
                                </tr>
                                @php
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
                                        <td style="padding-left: 5px; background-color: white;"></td>
                                        <td colspan="5" style="padding-left: 5px; background-color: white;"><b>{{ $group_name }}</b></td>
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
                                        
                                        <tr style="background-color: white; font-weight: normal;">
                                            @if ($categoryRowspan > 0)
                                                <td align="left" rowspan="{{ $categoryRowspan }}">
                                                    <span style="padding-left: 10px;">{{  date('d-m-Y', strtotime($vdata->tanggal_pekerjaan)) }}</span>
                                                </td>
                                                @php $categoryRowspan = 0; @endphp
                                            @endif
                                            <td align="left"><span style="padding-left: 10px;">{{ $vdata->deskripsiitem->nama_item }}</span></td>
                                            <td align="right" style="padding-right: 5px;">{{ number_format($vdata->qty,0,",",".") }}</td>
                                            <td align="left" style="padding-left: 5px;">{{ $vdata->satuan->nama }}</td>
                                            <td align="right">{{ number_format($vdata->harga,0,",",".") }}</td>
                                            <td align="right">{{ number_format($vdata->total_harga,0,",",".") }}</td>
                                        </tr>
                                    @endforeach

                                    {{-- <tr>
                                        <td colspan="4"></td>
                                    </tr> --}}
                                @endforeach

                                {{-- @foreach($data[0]->invoice[0]->invoicedetail as $vdata)
                                
                                
                                <tr style="background-color: white;">
                                    <td>{{ $vdata->pekerjaans->alias }}</td>
                                    <td align="left">{{ $vdata->deskripsiitem->nama_item }}</td>
                                    <td align="right">{{ number_format($vdata->qty,0,",",".") }}</td>
                                    <td align="left">{{ $vdata->satuan->nama }}</td>
                                    <td align="right">{{ number_format($vdata->harga,0,",",".") }}</td>
                                    <td align="right">{{ number_format($vdata->total_harga,0,",",".") }}</td>
                                </tr>
                                @endforeach --}}
                                <tr>
                                    <td colspan="6"></td>
                                </tr>
                                
                                <tr style="border-top: 1px solid black; background-color: white; font-size: 18px;" class="text-success">
                                    <td colspan="5" align="right"><b>Sub Total:</b></td>
                                    <td align="right"><b>{{ number_format($data[0]->invoice[0]->harga_project,0,",",".") }}</b></td>
                                </tr> 

                                @foreach($data[0]->invoice[0]->invoicelainnya as $vdata)
                                    @if($vdata->jenis=="diskon")
                                        <tr style="border-top: 1px solid black; background-color: white; font-size: 18px;" class="text-default">
                                            <td colspan="5" align="right"><b>{{ $vdata->deskripsilainnya->nama_deskripsi }} ({{ $vdata->nominal}}%):</b></td>
                                            <td align="right"><b>{{ number_format($vdata->total,0,",",".") }}</b></td>
                                        </tr> 
                                    @else
                                        <tr style="border-top: 1px solid black; background-color: white; font-size: 18px;" class="text-default">
                                            <td colspan="5" align="right"><b>{{ $vdata->deskripsilainnya->nama_deskripsi }}:</b></td>
                                            <td align="right"><b>{{ number_format($vdata->total,0,",",".") }}</b></td>
                                        </tr> 
                                    @endif
                                @endforeach

                                <tr style="border-top: 1px solid black; background-color: white; font-size: 18px;" class="text-default">
                                    <td colspan="5" align="right"><b>Ppn (11%):</b></td>
                                    <td align="right"><b>{{ number_format($data[0]->invoice[0]->ppn,0,",",".") }}</b></td>
                                </tr> 
                                <tr style="border-top: 1px solid black; background-color: white; font-size: 18px;" class="text-default">
                                    <td colspan="5" align="right"><b>Pph23 (2%):</b></td>
                                    <td align="right"><b>{{ number_format($data[0]->invoice[0]->pph,0,",",".") }}</b></td>
                                </tr>
                                <tr style="border-top: 1px solid black; background-color: white; font-size: 18px;" class="text-primary">
                                    <td colspan="5" align="right"><b>Grand Total:</b></td>
                                    <td align="right"><b>{{ number_format($data[0]->invoice[0]->total,0,",",".") }}</b></td>
                                </tr> 
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>
            <button type="button" class="btn btn-info mb-3" id="btncetakinvoice" data-invoiceid="{{ $data[0]->id }}">
                <i class="fas fa-print"></i> Cetak Invoice
            </button>
        {{-- @endforeach --}}
    </div>
</div>

<script>
    $('#btncetakinvoice').click(function (e) {
        let idproject = $(this).data('invoiceid');
        window.open(
            "{{ url('invoice/cetakinvoice') }}?idproject="+idproject,
            '_blank' // <- This is what makes it open in a new window.
        );
        // // alert ("test");
        // e.preventDefault();
        // $("#btncetakinvoice").html('Mengirim');
        // let id = $('#id').val();
        // // let idproject = $('#idproject').val();
        // let idproject = $(this).data('invoiceid');
        // let url = "{{ url('invoice/updatestatusinvoicedicetak') }}";

        // $.ajax({
        //     data: $('#form').serialize(),
        //     url: url,
        //     type: "POST",
        //     dataType: 'json',
        //     success: function (data) {
        //         if(data.success){
        //             showMessageInvoice(data.pesan, "success");
        //             table.draw(false);
        //             window.open(
        //                 "{{ url('invoice/cetakinvoice') }}?idproject="+idproject,
        //                 '_blank' // <- This is what makes it open in a new window.
        //             );
        //         }else{
        //             showMessageInvoice(data.pesan, "error");
        //         }

        //         $("#btncetak").html('Cetak');
        //     },
        //     error: function (err) {
        //         $( ".ferror" ).remove();
        //         if (err.status == 422) { // when status code is 422, it's a validation issue
        //             $.each(err.responseJSON.errors, function (i, error) {
        //                 var el = $(document).find('[name="'+i+'"]');
        //                 el.after($('<span style="color: red;" class= "ferror">'+error[0]+'</span>'));
        //             });
        //         }
        //         $('#btncetak').html('Cetak');
        //     }
        // });
    });

</script>