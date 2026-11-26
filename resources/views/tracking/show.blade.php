<div class="col-lg-12 col-md-12 col-sm-12">
    {!! html()->hidden('id')->id('id') !!}
    <div class="table-responsive">
        <table id="data-table-tracking" class="data-table-tracking table table-bordered table-striped" width="100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th style="width: 20%;">Status</th>
                    <th style="width: 20%;">PIC</th>
                    <th style="width: 16%;">Tanggal</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>

<script>
    $(function () {
    
        var tabletracking = $('.data-table-tracking').DataTable({
            processing: true,
            serverSide: true,
            searching: false, 
            paging: false, 
            info: false,
            ajax: {
                "url": "{{ url('tracking/datatracking') }}",
                "type": "POST",
                "data": function(d){
                    d.idproject = $('#id').val();
                }
            },
            columns: [
                {data: 'id', name: 'id', visible: false},
                {data: 'status', name: 'status', render: function(data, type, row){
                        if(data=="sedang berlangsung"){
                            return '<span class="badge badge-dark p-2">Sedang Berlangsung</span>';
                        }else if(data=="pending"){
                            return '<span class="badge badge-warning p-2">Pending</span>';
                        }else if(data=="dokumen_diproses"){
                            return '<span class="badge badge-warning p-2">Dokumen Diproses</span>';
                        }else if(data=="dokumen_complete"){
                            return '<span class="badge badge-primary p-2">Dokumen Complete</span>';
                        }else if(data=="invoice_dicetak"){
                            return '<span class="badge badge-secondary p-2">Invoice Dicetak</span>';
                        }else if(data=="invoice_dibuat"){
                            return '<span class="badge badge-warning p-2">Invoice Dibuat</span>';
                        }else if(data=="invoice_dikirim"){
                            return '<span class="badge badge-warning p-2">Invoice Dikirim</span>';
                        }else if(data=="lunas"){
                            return '<span class="badge badge-success p-2">Lunas</span>';
                        }
                    }
                },
                {data: 'user.0.name', name: 'user.0.name', render: function(data, type, row){
                        return "<b>"+data+"</b>";
                    }
                },
                {data: 'created_at', name: 'created_at', render: function(data, type, row){
                        return "<font color=blue><b>"+moment(data).format("DD-MM-YYYY HH:mm")+"</b></font>";
                    }
                },
                {data: 'keterangan', name: 'keterangan'},
            ],
            order: [[0, 'asc']]
        });
    
    });
    </script>