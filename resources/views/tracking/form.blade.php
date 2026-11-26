<form id="form">
    {!! Form::hidden('id', '', ['id'=>'id']) !!}
    {!! Form::hidden('idpegawai', '', ['id'=>'idpegawai']) !!}
    <div class="card-body">
        <div class="row">
            <div class="form-group col-md-8">
                {!! Form::label('nomor', 'Nomor: *') !!}
                {!! Form::text('nomor', null, ['class' => 'form-control']) !!}
            </div> 
    
            <div class="form-group col-md-4">
                {!! Form::label('no_telp', 'No. Telp Client: *') !!}
                {!! Form::text('no_telp', null, ['class' => 'form-control']) !!}
            </div> 
        </div>
        
        <div class="form-group">
            {!! Form::label('nominal', 'Nominal: *') !!}
            {!! Form::text('nominal', null, ['class' => 'form-control text-right', 'onkeypress' => 'return isNumber(event)']) !!}
        </div>

        <table id="data-table-project" class="data-table-project table table-bordered table-striped">
            <thead>
                <tr>
                <th>ID</th>
                <th style="width:5%"></th>
                <th style="width:25%">Client</th>
                <th>Pekerjaan</th>
                <th style="width:10%">Status</th>
                {{-- <th>Kelas Sebelumnya</th> --}}
                {{-- <th style="width:15%">Aksi</th> --}}
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</form>

<script>
$(function () {

    $("#nominal").keyup(function(){
        if($(this).val()!=""){
            $(this).val(addCommas(parseInt($(this).val().replaceAll('.', ''))));
        }
        
    });

    var formMessages = $('#form-messages');

    tableproject = $('.data-table-project').DataTable({
        processing: true,
        serverSide: true,
        searching: true, 
        paging: false, 
        info: false,
        ajax: {
            "url": "{{ url('invoice/dataproject') }}",
            // "type": "GET",
            // "data": function(d){
            //     d.jenjangpendidikan = $('#jenjang_pendidikan').val();
            //     d.kelas = $('#jenjang_pendidikan').val();
            // }
        },
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'select_orders', name: 'select_orders', orderable: false, searchable: false},
            {data: 'client', name: 'client'},
            {data: 'pekerjaan', name: 'pekerjaan'},
            {data: 'status', name: 'status', render: function(data, type, row){
                    if(data=="sedang berlangsung"){
                        return '<span class="badge badge-dark p-2">Sedang Berlangsung</span>';
                    }else if(data=="pending"){
                        return '<span class="badge badge-warning p-2">Pending</span>';
                    }else if(data=="selesai_project"){
                        return '<span class="badge badge-primary p-2">Selesai Project</span>';
                    }else{
                        return '';
                    }
                }
            },
        ],
    });

    $('#ckall').on('click', function(){
      var rows = tablesiswa.rows({ 'search': 'applied' }).nodes();
      $('input[type="checkbox"]', rows).prop('checked', this.checked);
    });

    $('body').on('click', '.editData', function () {
        clearMessage();
        let id = $(this).data('id');
        $.get("{{ url('kelas-siswa') }}" +'/' + id +'/edit', function (data) {
            $('#id').val(data[0].id);
            $('#idpegawai').val(data[0].idpegawai);
            let vtanggalmulai = data[0].tanggal_mulai.split("-");
            let tanggalmulai = vtanggalmulai[2]+"-"+vtanggalmulai[1]+"-"+vtanggalmulai[0];

            let vtanggalakhir = data[0].tanggal_akhir.split("-");
            let tanggalakhir = vtanggalakhir[2]+"-"+vtanggalakhir[1]+"-"+vtanggalakhir[0];

            $('#tanggal_mulai').val(tanggalmulai);
            $('#tanggal_akhir').val(tanggalakhir);

            $('#alasan_cuti').val(data[0].alasan_cuti);
        });
    });

    $('body').on('click', '.deleteData', function () {
      
      var id = $(this).data("id");
      let conf = confirm("Apakah Anda ingin menghapus data ini?");
      
      if(conf){
          $.ajax({
              type: "GET",
              url: "{{ url('cuti') }}"+'/'+id+"/destroy",
              success: function (data) {
                  showMessage(data.pesan, "success");
                  tablecuti.draw();
                  table.draw();
              },
              error: function (data) {
                  console.log('Error:', data);
              }
          });
      }
      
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
});
</script>