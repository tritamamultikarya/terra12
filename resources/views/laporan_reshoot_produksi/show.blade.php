{{-- @php
    print_r($data->client[0]->nama_perusahaan);
@endphp --}}
<form id="form">

    {!! html()->hidden('id')->id('id') !!}
    {!! html()->hidden('tanggalawal')->id('tanggalawal') !!}
    {!! html()->hidden('tanggalakhir')->id('tanggalakhir') !!}
    
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="table-responsive">
            {{-- @foreach($data as $vdata) --}}
                <table class="table table-striped table-product">
                    <tbody>
                        <tr>
                            <th width="30%">Nama Personil</th>
                            <td>{{ $data->nama }}</td>
                        </tr>
                        {{-- <tr>
                            <th>Jumlah</th>
                            <td>{{ $data->jumlah_timesheet }}</td>
                        </tr> --}}
                    </tbody>
                </table>
            {{-- @endforeach --}}
        </div>
        <div>
            <table id="data-table-timesheet" class="data-table-timesheet table table-bordered table-striped" width="100%">
                <thead>
                    <tr>
                        <th>id</th>
                        <th width="5%"></th>
                        <th width="5%">No.</th>
                        <th>Client</th>
                        <th>Project</th>
                        <th>Lokasi</th>
                        <th>Pekerjaan</th>
                        <th>Shift</th>
                        <th>RS Film Pendek</th>
                        <th>RS Film Panjang</th>
                        <th style="width: 15%;">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
                <tfoot>
                    <th colspan="8">Total:</th>
                    <th></th>
                    <th></th>
                    <th></th>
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
    
        var groupColumn = 16;
        // });
            let table = $('.data-table-timesheet').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                "paging":   false,
                "ordering": false,
                "info":     false,
                "searching": false,
                lengthMenu: [50, 100],
                ajax: {
                    "url": "{{ url('laporan-reshoot-produksi/datareshoot') }}",
                    "type": "GET",
                    "data": function(d){
                        d.idpersonil = "{{ $data->id }}";
                        d.tanggalawal = $('#tanggalawal').val();
                        d.tanggalakhir = $('#tanggalakhir').val();
                    }
                },
                columns: [
                    {data: 'id', name: 'id', visible: false},
                    {
                        className: 'dt-control',
                        orderable: false,
                        data: null,
                        defaultContent: '',
                        visible: false
                    },
                    {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                    {data: 'timesheet.0.client.0.nama_perusahaan', name: 'timesheet.0.client.0.nama_perusahaan'},
                    {data: 'timesheet.0.nama_project', name: 'timesheet.0.nama_project'},
                    {data: 'timesheet.0.lokasi', name: 'timesheet.0.lokasi'},
                    {data: 'timesheet.0.pekerjaan.0.nama_pekerjaan', name: 'timesheet.0.pekerjaan.0.nama_pekerjaan'},
                    {data: 'timesheet.0.shift', name: 'timesheet.0.shift', render: function(data, type, row){
                            if(data=="pagi"){
                                return 'Pagi';
                            }else if(data=="malam"){
                                return 'Malam';
                            }else if(data=="non shift"){
                                return 'Non Shift';
                            }else if(data=="standby"){
                                return 'Stand By';
                            }
                            
                        }
                    },
                    {data: 'reshoot_film_pendek', name: 'reshoot_film_pendek', render: function(data, type, row){
                        return parseFloat(data).toFixed(1);
                        }
                    },
                    {data: 'reshoot_film_panjang', name: 'reshoot_film_panjang', render: function(data, type, row){
                        return parseFloat(data).toFixed(1);
                        }
                    },
                    {data: 'timesheet.0.tanggal', name: 'timesheet.0.tanggal', render: function(data, type, row){
                        return moment(data).format("DD-MM-YYYY");
                        }
                    },
                ],
                footerCallback: function ( row, data, start, end, display ) {
                    var api = this.api(), data; 
                    var intVal = function ( i ) { return typeof i === 'string' ? i.replace(/[\$,]/g, '')*1 : typeof i === 'number' ? i : 0; }; 
                    // Total over all pages
                    let datafilmpendek = api.column( 8 ).data(); 
                    totalfilmpendek = datafilmpendek.length ? datafilmpendek.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0; 

                    let datafilmpanjang = api.column( 9 ).data(); 
                    totalfilmpanjang = datafilmpanjang.length ? datafilmpanjang.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0;

                    
                    // Total over this page 
                    //  data = api.column( 7, { page: 'current'} ).data(); 
                    //  pageTotal = data.length ? data.reduce( function (a, b) { return intVal(a) + intVal(b); } ) : 0; 
                    // Update footer
                    $( api.column(8).footer() ).html( parseFloat(totalfilmpendek).toFixed(1) );
                    $( api.column(9).footer() ).html( parseFloat(totalfilmpanjang).toFixed(1) );
                },
                "order": [[ 0, "desc" ]], //or asc 
                // drawCallback: function (settings) {
                //     var api = this.api();
                //     var rows = api.rows({ page: 'current' }).nodes();
                //     var last = null;
            
                //     api.column(groupColumn, { page: 'current' })
                //         .data()
                //         .each(function (group, i) {
                //             if (last !== group) {
                //                 $(rows)
                //                     .eq(i)
                //                     .before(
                //                         '<tr class="group bg-dark"><td colspan="15"><b>Tanggal: ' +
                //                             moment(group).format("DD-MM-YYYY") +
                //                             '</b></td></tr>'
                //                     );
            
                //                 last = group;
                //             }
                //         });
                // },
                // columnDefs: [ { type: 'date', 'targets': [4] } ],
            });

            // function format(data) {
            //     // let personil = "<b><u>Personil</u></b><br>";
            //     let personil = "<table><tr><td><b>Personil</b></td><td><b>Reshoot Film Pendek</b></td><td><b>Reshoot Film Panjang</b></td></tr>";
            //     for (let index = 0; index < data.personiltimesheet.length; index++) {
            //         personil = personil+"<tr><td>"+data.personiltimesheet[index].personil.nama+"</td><td class='text-danger'>"+data.personiltimesheet[index].reshoot_film_pendek+"</td><td class='text-danger'>"+data.personiltimesheet[index].reshoot_film_panjang+"</td></tr>";
                    
            //     }

            //     personil = personil+"</table>"

            //     personil=personil+'<br><a href="javascript:void(0)" data-toggle="modal" data-id="'+data.id+'" data-original-title="Detail" data-target="#modal-xl" class="btn btn-info btn-sm editData">Approve</a>';

            //     return personil;
            // }

            // table.on('click', 'td.dt-control', function (e) {
            //     let tr = e.target.closest('tr');
            //     let row = table.row(tr);
            
            //     if (row.child.isShown()) {
            //         // This row is already open - close it
            //         row.child.hide();
            //     }
            //     else {
            //         // Open this row
            //         row.child(format(row.data())).show();
            //     }
            // });
    
    });
    </script>