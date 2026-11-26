<form id="form">
    {!! Form::hidden('id', '', ['id'=>'id']) !!}
    {!! Form::hidden('idpegawai', '', ['id'=>'idpegawai']) !!}
    <div class="card-body">
        <div class="row"> 
            <div class="form-group col-lg-6">
                {!! Form::label('tanggal_mulai', 'Tanggal Mulai Cuti: *') !!}
                {!! Form::text('tanggal_mulai', null, ['class' => 'form-control datetimepicker-input', 'id'=>'tanggal_mulai', 'data-target'=> '#tanggal_mulai', 'data-toggle'=>'datetimepicker']) !!}
            </div>
            <div class="form-group col-lg-6">
                {!! Form::label('tanggal_akhir', 'Tanggal Akhir Cuti: *') !!}
                {!! Form::text('tanggal_akhir', null, ['class' => 'form-control datetimepicker-input', 'id'=>'tanggal_akhir', 'data-target'=> '#tanggal_akhir', 'data-toggle'=>'datetimepicker']) !!}
            </div>
            <div class="form-group col-lg-12">
                {!! Form::label('alasan_cuti', 'Alasan Cuti:') !!}
                {!! Form::text('alasan_cuti', null, ['class' => 'form-control']) !!}
            </div>
            <div class="form-group col-lg-6">
                <button type="button" class="btn btn-primary" id="btnsimpan">Simpan</button>
            </div>
        </div>

        <hr>

        <table id="data-table-cuti" class="data-table-cuti table table-bordered table-striped">
            <thead>
                <tr>
                <th>ID</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Akhir</th>
                <th>Jumlah</th>
                <th>Alasan</th>
                <th>Tanggal Mohon</th>
                <th style="width:15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
            <tfoot>
                <th colspan="3"></th>
                <th></th>
                <th colspan="3" style="color:red; text-align:center;"></th>
            </tfoot>
        </table>
    </div>
</form>

<script>
$(function () {
    $('#tanggal_mulai').datetimepicker({
        format: 'DD-MM-YYYY'
    });

    $('#tanggal_akhir').datetimepicker({
        format: 'DD-MM-YYYY'
    });

    var formMessages = $('#form-messages');

    var tablecuti = $('.data-table-cuti').DataTable({
        processing: true,
        serverSide: true,
        searching: false, 
        paging: false, 
        info: false,
        ajax: "{{ url('cuti') }}/"+$('#idpegawai').val()+"/datacuti",
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'tanggal_mulai', name: 'tanggal_mulai', render: function(data, type, row){
                    if(data!=null){
                        return moment(data).format("DD-MM-YYYY");
                    }else{
                        return "";
                    }
                    
                }
            },
            {data: 'tanggal_akhir', name: 'tanggal_akhir', render: function(data, type, row){
                    if(data!=null){
                        return moment(data).format("DD-MM-YYYY");
                    }else{
                        return "";
                    }
                    
                }
            },
            {data: 'jumlah', name: 'jumlah'},
            {data: 'alasan_cuti', name: 'alasan_cuti'},
            {data: 'created_at', name: 'created_at', render: function(data, type, row){
                    if(data!=null){
                        return moment(data).format("DD-MM-YYYY");
                    }else{
                        return "";
                    }
                    
                }
            },
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        footerCallback: function (row, data, start, end, display) {
            var api = this.api();
 
            // Remove the formatting to get integer data for summation
            var intVal = function (i) {
                return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;
            };
 
            // Total over all pages
            total = api
                .column(3)
                .data()
                .reduce(function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0);
 
            // Update footer
            $(api.column(3).footer()).html(total);

            if(total>=12){
                $(api.column(4).footer()).html("Anda tidak dapat mengambil cuti");
            }
        },
    });

    $('#btnsimpan').click(function (e) {
        e.preventDefault();
        $("#btnsimpan").html('Mengirim');
        let id = $('#id').val();
        let url = "{{ url('cuti/store') }}";

        if(id!=""){
            url = "{{ url('cuti/update') }}";
        }

        $.ajax({
            data: $('#form').serialize(),
            url: url,
            type: "POST",
            dataType: 'json',
            success: function (data) {
                if(id==""){
                    if(data.success){
                        $('#form').trigger("reset");
                        showMessage(data.pesan, "success");
                        tablecuti.draw();
                        table.draw();
                    }else{
                        showMessage(data.pesan, "error");
                    }
                }else{
                    if(data.success){
                        showMessage(data.pesan, "success");
                        tablecuti.draw();
                        table.draw();
                    }else{
                        showMessage(data.pesan, "error");
                    }
                }
                $("#btnsimpan").html('Simpan');
            },
            error: function (err) {
                $( ".ferror" ).remove();
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="'+i+'"]');
                        el.after($('<span style="color: red;" class= "ferror">'+error[0]+'</span>'));
                    });
                }
                $('#btnsimpan').html('Simpan');
            }
        });
    });

    $('body').on('click', '.editData', function () {
        clearMessage();
        let id = $(this).data('id');
        $.get("{{ url('cuti') }}" +'/' + id +'/edit', function (data) {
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
});
</script>