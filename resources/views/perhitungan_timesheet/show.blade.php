{{-- @php
    print_r($data->client[0]->nama_perusahaan);
@endphp --}}
<form id="form">
{!! html()->hidden('id')->id('id') !!}
{!! html()->hidden('tanggalawal')->id('tanggalawal') !!}
{!! html()->hidden('tanggalakhir')->id('tanggalakhir') !!}
{{-- {!! Form::hidden('id', '', ['id'=>'id']) !!}
{!! Form::hidden('tanggalawal', '', ['id'=>'tanggalawal']) !!}
{!! Form::hidden('tanggalakhir', '', ['id'=>'tanggalakhir']) !!} --}}

<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
        {{-- @foreach($data as $vdata) --}}
            <table class="table table-striped table-product">
                <tbody>
                    <tr>
                        <th width="30%">Nama Personil</th>
                        <td>{{ $data->nama }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah</th>
                        <td>{{ $data->jumlah_timesheet }}</td>
                    </tr>
                </tbody>
            </table>
        {{-- @endforeach --}}
    </div>
    <div>
        <table id="data-table-timesheet" class="data-table-timesheet table table-bordered table-striped" width="100%">
            <thead>
                <tr>
                    <th>id</th>
                    <th width="5%">No.</th>
                    <th>Client</th>
                    <th>Project</th>
                    <th>Lokasi</th>
                    <th>Pekerjaan</th>
                    <th>Shift</th>
                    <th style="width: 15%;">Tanggal</th>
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
        $('.data-table-timesheet').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            "paging":   false,
            "ordering": true,
            "info":     false,
            "searching": false,
            lengthMenu: [50, 100],
            ajax: {
                "url": "{{ url('perhitungan-timesheet/datatimesheet') }}",
                "type": "GET",
                "data": function(d){
                    d.idpersonil = "{{ $data->id }}";
                    d.tanggalawal = $('#tanggalawal').val();
                    d.tanggalakhir = $('#tanggalakhir').val();
                }
            },
            columns: [
                {data: 'id', name: 'id', visible: false},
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
                {data: 'timesheet.0.tanggal', name: 'timesheet.0.tanggal', render: function(data, type, row){
                    return moment(data).format("DD-MM-YYYY");
                    }
                },
            ],
            "order": [[ 7, "desc" ], [ 6, "desc" ]], //or asc 
            // columnDefs: [ { type: 'date', 'targets': [4] } ],
        });

    });
</script>