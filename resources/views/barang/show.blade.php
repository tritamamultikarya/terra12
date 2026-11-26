{!! html()->hidden('idbarang')->id('idbarang') !!}
<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
        @foreach($data as $vdata)
            <table class="table table-striped table-product">
                <tbody>
                    <tr>
                        <td><b>Nama Barang</b></td>
                        <td>{{ $data[0]->nama_barang }}</td>
                    </tr>
                    <tr>
                        <td><b>Kategori Barang</b></td>
                        <td>{{ $data[0]->kategoribarang[0]->nama_kategori }}</td>
                    </tr>
                    <tr>
                        <td><b>No. Seri</b></td>
                        <td>{{ $data[0]->nama_barang }}</td>
                    </tr>
                    <tr>
                        <td><b>Stok</b></td>
                        <td>{{ $data[0]->stok_barang}}</td>
                    </tr>
                    <tr>
                        <td><b>Sisa Stok</b></td>
                        <td>{{ $data[0]->stok }}</td>
                    </tr>
                    <tr>
                        <td><b>Satuan</b></td>
                        <td>{{ $data[0]->satuan[0]->nama }}</td>
                    </tr>
                    <tr>
                        <td><b>Keterangan</b></td>
                        <td>{{ $data[0]->keterangan }}</td>
                    </tr>
                    <tr>
                        <td><b>Tanggal Kalibrasi</b></td>
                        <td class="text-primary"><b>{{ $data[0]->tanggal_kalibrasi == "0000-00-00" ? "" : date('d-m-Y', strtotime($data[0]->tanggal_kalibrasi)) }}</b></td>
                    </tr>
                    <tr>
                        <td><b>Expired Kalibrasi</b></td>
                        <td class="text-success"><b>{{ $data[0]->expired_kalibrasi == "0000-00-00" ? "" : date('d-m-Y', strtotime($data[0]->expired_kalibrasi)) }}</b></td>
                    </tr>
                    <tr>
                        <td><b>Pesan Kalibrasi</b></td>
                        <td><b>@php
                            if($data[0]->tanggal_kalibrasi == "0000-00-00" || empty($data[0]->expired_kalibrasi)){
                                echo "<span class='badge badge-info'>Tanggal Belum Ditetapkan</span>";
                                
                            }else{
                                $datetime1 = new DateTime(date('Y-m-d'));
                                $datetime2 = new DateTime($data[0]->expired_kalibrasi);
                                $difference = $datetime1->diff($datetime2);
                                // echo $difference;
                                if($difference->days <= 60){
                                    echo "<span class='badge badge-warning'>Segera Kalibrasi</span>";
                                }else if($difference->days <= 30){
                                    echo "<span class='badge badge-danger'>Segera Kalibrasi</span>";
                                }else if($difference->days <=0){
                                    echo "<span class='badge badge-danger'>Expired</span>";
                                }else{
                                    echo "<span class='badge badge-success'>Aman</span>";
                                }
                            }
                            
                        @endphp</b></td>
                    </tr>
                    
                </tbody>
            </table>
        @endforeach
        <hr>
        <div>
            <table id="data-table-barang" class="data-table-barang table table-bordered table-striped" width="100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Satuan</th>
                        <th>Personil</th>
                        <th>Daerah Project</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
                <tfoot>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(function () {
    //   $.ajaxSetup({
    //       headers: {
    //           'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //       }
    //   });

        
    // });
    $('.data-table-barang').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                lengthMenu: [20, 50, 100, 200],
                ajax: {
                    "url": "{{ url('barang/datamasukkeluarbarang') }}",
                    "type": "GET",
                    "data": function(d){
                        d.idbarang = $("#idbarang").val();
                    }
                },
                columns: [
                    {data: 'id', name: 'id', visible: false},
                    {data: 'jenis', name: 'jenis', render: function(data, type, row){
                            if(data=="masuk"){
                                return "Masuk";
                            }

                            if(data=="keluar"){
                                return "Keluar/Pinjam";
                            }

                            if(data=="kembali"){
                                return "Pengembalian";
                            }
                        }
                    },
                    {data: 'jumlah', name: 'jumlah'},
                    {data: 'nama_satuan', name: 'nama_satuan', className: "text-right"},
                    {data: 'nama_personil', name: 'nama_personil'},
                    {data: 'nama_daerah', name: 'nama_daerah'},
                    {data: 'tanggal', name: 'tanggal', render: function(data, type, row){
                             return moment(data).format("DD-MM-YYYY");
                        }
                    },
                ],
                order: [
                    [0, 'desc']
                ],
                columnDefs: [
                    {
                        targets: [2],
                        render: $.fn.dataTable.render.number('.', ',', 0, '')
                    }
                ],
            });

        });
</script>