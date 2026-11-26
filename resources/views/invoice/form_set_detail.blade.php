<form id="form">
    {!! Form::hidden('id', '', ['id'=>'id']) !!}
    {!! Form::hidden('idproject', '', ['id'=>'idproject']) !!}
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    {!! Form::label('tanggal', 'Tanggal: *') !!}
                    {!! Form::text('tanggal', date('d-m-Y'), ['class' => 'form-control datetimepicker-input', 'id'=>'tanggal', 'data-target'=> '#tanggal', 'data-toggle'=> 'datetimepicker']) !!}
                </div>
                <div class="form-group">
                    {!! Form::label('pekerjaan', 'Pekerjaan: *') !!}
                    {!! Form::text('pekerjaan', null, ['class' => 'form-control']) !!}
                </div> 
    
                <div class="form-group">
                    {!! Form::label('keterangan', 'Keterangan: *') !!}
                    {!! Form::textarea('keterangan', null, ['class' => 'form-control', 'rows'=>5]) !!}
                </div> 
    
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    {!! Form::label('qty', 'Qty: *') !!}
                    {!! Form::text('qty', null, ['class' => 'form-control text-right', 'onkeypress' => 'return isNumber(event)']) !!}
                </div>
    
                <div class="form-group">
                    {!! Form::label('satuan', 'Satuan: *') !!}
                    {!! Form::select('satuan', $datasatuan, null, ['placeholder' => 'Pilih', 'class' => 'form-control custom-select', 'id'=>'satuan']) !!}
                </div>

                <div class="form-group">
                    {!! Form::label('harga', 'Price: *') !!}
                    {!! Form::text('harga', null, ['class' => 'form-control text-right', 'onkeypress' => 'return isNumber(event)']) !!}
                </div>

                <div class="form-group">
                    {!! Form::label('amount', 'Amount In IDR: *') !!}
                    {!! Form::text('amount', null, ['class' => 'form-control text-right', 'onkeypress' => 'return isNumber(event)']) !!}
                </div>
            </div>
        </div>
        <button type="button" class="btn btn-primary mb-3" id="btnsimpandetail">
            Simpan
        </button>
        
        <table id="data-table-project" class="data-table-project table table-bordered table-striped" width="100%">
            <thead>
                <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Pekerjaan</th>
                <th>Keterangan</th>
                <th>Qty</th>
                <th>Satuan</th>
                <th style="width:15%; text-align:right;">Harga</th>
                <th style="width:15%; text-align:right;">Amount</th>
                <th style="width:12%">Aksi</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</form>

<script>
$(function () {

    $('#tanggal').datetimepicker({
        format: 'DD-MM-YYYY'
    });

    $("#nominal").keyup(function(){
        if($(this).val()!=""){
            $(this).val(addCommas(parseInt($(this).val().replaceAll('.', ''))));
        }
    });

    $("#harga").keyup(function(){
        if($(this).val()!=""){
            $(this).val(addCommas(parseInt($(this).val().replaceAll('.', ''))));
        }
    });

    $("#amount").keyup(function(){
        if($(this).val()!=""){
            $(this).val(addCommas(parseInt($(this).val().replaceAll('.', ''))));
        }
    });

    var formMessages = $('#form-messages');

    tabeldetailproject = $('.data-table-project').DataTable({
        processing: true,
        serverSide: true,
        searching: false, 
        paging: false, 
        info: false,
        ajax: {
            "url": "{{ url('detail-project') }}",
            "type": "GET",
            "data": function(d){
                d.idproject = $('#idproject').val();
            }
        },
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'tanggal', name: 'tanggal', render: function(data, type, row){
                    if(data!=null){
                        return moment(data).format("DD-MM-YYYY");
                    }
                }
            },
            {data: 'nama', name: 'nama'},
            {data: 'keterangan', name: 'keterangan'},
            {data: 'qty', name: 'qty'},
            {data: 'satuan.0.nama', name: 'satuan.0.nama'},
            {data: 'harga', name: 'harga', className: "text-right"},
            {data: 'amount', name: 'amount', className: "text-right"},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        columnDefs: [
            {
                targets: [6, 7],
                render: $.fn.dataTable.render.number('.', ',', 0, '')
            }
        ],
    });
});

function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    return true;
}

function addCommas(nStr){
    nStr += '';
    x = nStr.split(',');
    x1 = x[0];
    x2 = x.length > 1 ? ',' + x[1] : '';
    var rgx = /(\d+)(\d{3})/;
    while (rgx.test(x1)) {
        x1 = x1.replace(rgx, '$1' + '.' + '$2');
    }
    return x1 + x2;
}
</script>