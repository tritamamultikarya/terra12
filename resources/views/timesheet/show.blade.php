{{-- @php
    print_r($data->client[0]->nama_perusahaan);
@endphp --}}
<form id="form">

{!! html()->hidden('id')->id('id') !!}
<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="row">
        <div class="table-responsive col-lg-6">
            <table class="table table-striped table-product">
                <tbody>
                    <tr>
                        <th width="30%">Klien</th>
                        <td>{{ $data->client[0]->nama_perusahaan }}</td>
                    </tr>
                    <tr>
                        <th>Project</th>
                        <td>{{ $data->nama_project }}</td>
                    </tr>
                    <tr>
                        <th>Lokasi</th>
                        <td>{{ $data->lokasi }}</td>
                    </tr>
                    <tr>
                        <th>Pekerjaan</th>
                        <td>{{ $data->pekerjaan[0]->nama_pekerjaan }}</td>
                    </tr>
                    <tr>
                        <th>Shift</th>
                        <td>{{ $data->shift }}</td>
                    </tr>
                    <tr>
                        <th>Operasional Cost</th>
                        <td>{{ number_format($data->operasional_cost, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($data->status=="diperiksa")
                                <span class="badge badge-warning p-2">Diperiksa</span>
                            @elseif($data->status=="disetujui")
                                <span class="badge badge-success p-2">Disetujui</span>
                            @else
                                <span class="badge badge-info p-2">Perubahan</span>
                            @endif
                            
                        </td>
                    </tr>
                    <tr>
                        <th>Keterangan</th>
                        <td>
                            {{ $data->keterangan }}
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td>
                            <b class="text-info">{{ date('d-m-Y', strtotime($data->tanggal)) }}</b>
                        </td>
                    </tr>
                    
                </tbody>
            </table>
        </div>
        @if($data->pekerjaan[0]->id==1)
        <div class="table-responsive col-lg-6">
            <table id="data-table-pekerjaan" class="data-table-pekerjaan table table-bordered table-striped" width="100%">
                <tbody>
                    <tr>
                        {{-- <th width="30%" colspan="2">Jenis Film Pendek</th> --}}
                        <th>{{ $data->filmpendek[0]->nama_barang }}</th>
                    </tr>
                    <tr>
                        <td>
                            <table width="100%">
                                <tr>
                                    <th>Ambil</th>
                                    <th>Produksi</th>
                                    <th>Kembali</th>
                                </tr>
                                <tr>
                                    <td>{{ $data->ambil_film_pendek }}</td>
                                    <td>{{ $data->produksi_film_pendek }}</td>
                                    <td>{{ $data->kembali_film_pendek }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                </tbody>
            </table>
            
            <table id="data-table-pekerjaan" class="data-table-pekerjaan table table-bordered table-striped" width="100%">
                <tbody>
                    <tr>
                        <th>{{ $data->filmpanjang[0]->nama_barang }}</th>
                    </tr>
                    <tr>
                        <td>
                            <table width="100%">
                                <tr>
                                    <th>Ambil</th>
                                    <th>Produksi</th>
                                    <th>Kembali</th>
                                </tr>
                                <tr>
                                    <td>{{ $data->ambil_film_panjang }}</td>
                                    <td>{{ $data->produksi_film_panjang }}</td>
                                    <td>{{ $data->kembali_film_panjang }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                </tbody>
            </table>
        </div>

        @elseif($data->pekerjaan[0]->id==2)
        <div class="table-responsive col-lg-6">
            <table id="data-table-pekerjaan" class="data-table-pekerjaan table table-bordered table-striped" width="100%">
                <tbody>
                    <tr>
                        {{-- <th width="30%" colspan="2">Jenis Film Pendek</th> --}}
                        <th>Penetrant Test</th>
                    </tr>
                    <tr>
                        <td>
                            <table width="100%">
                                <tr>
                                    <th>&nbsp;</th>
                                    <th>Ambil</th>
                                    <th>Produksi</th>
                                    <th>Kembali</th>
                                </tr>
                                <tr>
                                    <td>Penetrant</td>
                                    <td>{{ $data->ambil_penetrant }}</td>
                                    <td>{{ $data->produksi_penetrant }}</td>
                                    <td>{{ $data->kembali_penetrant }}</td>
                                </tr>
                                <tr>
                                    <td>Developer</td>
                                    <td>{{ $data->ambil_developer }}</td>
                                    <td>{{ $data->produksi_developer }}</td>
                                    <td>{{ $data->kembali_developer }}</td>
                                </tr>
                                <tr>
                                    <td>Cleaner</td>
                                    <td>{{ $data->ambil_cleaner }}</td>
                                    <td>{{ $data->produksi_cleaner }}</td>
                                    <td>{{ $data->kembali_cleaner }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                </tbody>
            </table>
        </div>

        @elseif($data->pekerjaan[0]->id==3)
        <div class="table-responsive col-lg-6">
            <table id="data-table-pekerjaan" class="data-table-pekerjaan table table-bordered table-striped" width="100%">
                <tbody>
                    <tr>
                        {{-- <th width="30%" colspan="2">Jenis Film Pendek</th> --}}
                        <th>Magnetic Test</th>
                    </tr>
                    <tr>
                        <td>
                            <table width="100%">
                                <tr>
                                    <th>&nbsp;</th>
                                    <th>Ambil</th>
                                    <th>Produksi</th>
                                    <th>Kembali</th>
                                </tr>
                                <tr>
                                    <td>White Penetrant</td>
                                    <td>{{ $data->ambil_white_penetrant }}</td>
                                    <td>{{ $data->produksi_white_penetrant }}</td>
                                    <td>{{ $data->kembali_white_penetrant }}</td>
                                </tr>
                                <tr>
                                    <td>Black Penetrant</td>
                                    <td>{{ $data->ambil_black_penetrant }}</td>
                                    <td>{{ $data->produksi_black_penetrant }}</td>
                                    <td>{{ $data->kembali_black_penetrant }}</td>
                                </tr>
                                <tr>
                                    <td>Cleaner</td>
                                    <td>{{ $data->ambil_cleaner }}</td>
                                    <td>{{ $data->produksi_cleaner }}</td>
                                    <td>{{ $data->kembali_cleaner }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                </tbody>
            </table>
        </div>

        @else
        <div class="table-responsive col-lg-6">
            <table id="data-table-pekerjaan" class="data-table-pekerjaan table table-bordered table-striped" width="100%">
                <tbody>
                    <tr>
                        {{-- <th width="30%" colspan="2">Jenis Film Pendek</th> --}}
                        <th>{{ $data->pekerjaan[0]->nama_pekerjaan }}</th>
                    </tr>
                    <tr>
                        <td>
                            <table width="100%">
                                <tr>
                                    <th>Ambil</th>
                                    <td>{{ $data->ambil_lainnya }}</td>
                                </tr>
                                <tr>
                                    <th>Produksi</th>
                                    <td>{{ $data->produksi_lainnya }}</td>
                                </tr>
                                <tr>
                                    <th>Kembali</th>
                                    <td>{{ $data->kembali_lainnya }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                </tbody>
            </table>
            
        </div>
        @endif
    </div>
    <hr>
            <div>
                <table id="data-table-personil" class="data-table-personil table table-bordered table-striped" width="100%">
                    <thead>
                        <tr>
                            <th>id</th>
                            <th width="5%">No.</th>
                            <th>Personil</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tfoot>
                    </tfoot>
                </table>
            </div>
</div>
</form>

<script type="text/javascript">
    $(function () {
    //   $.ajaxSetup({
    //       headers: {
    //           'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //       }
    //   });

        
    // });
        $('.data-table-personil').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            "paging":   false,
            "ordering": false,
            "info":     false,
            "searching": false,
            lengthMenu: [10, 50],
            ajax: {
                "url": "{{ url('timesheet/personil') }}",
                "type": "GET",
                "data": function(d){
                    d.idtimesheet = "{{ $data->id }}";
                }
            },
            columns: [
                {data: 'id', name: 'id', visible: false},
                {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                {data: 'personil.nama', name: 'personil.nama'},
                
            ],
            order: [
                [0, 'desc']
            ],
        });

    });
</script>