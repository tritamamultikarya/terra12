<div class="card">
    <!-- /.card-header -->
    {!! Form::hidden('vidpegawai', '', ['id'=>'vidpegawai']) !!}
    <div class="card-body">
    <table id="data-table" class="data-table-find table table-bordered table-striped">
        <thead>
            <tr>
                <th></th>
                <th>Nama</th>
                <th>Tipe Pekerja</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
        <tfoot>
        </tfoot>
    </table>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->

<script type="text/javascript">
  $(function () {

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    
    $('.data-table-find').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ url('kontrakkerja/datakaryawan') }}",
        columns: [
            {data: 'id', name: 'id', orderable: false, searchable: false},
            {data: 'nama', name: 'nama'},
            {data: 'nama_tipe', name: 'nama_tipe'},
        ],
        columnDefs: [
        { 
            targets: 0,
            searchable: false,
            orderable: false,
            render: function(data, type, full, meta){
                // console.log(full.nama);
                if(type === 'display'){
                    if($('#vidpegawai').val()==data){
                        data = '<input type="radio" name="id" class="idData" value="' + data + '" data-nama="'+full.nama+'" checked>';   
                    }else{
                        data = '<input type="radio" name="id" class="idData" value="' + data + '" data-nama="'+full.nama+'">';   
                    }
                       
                }

                return data;
                }
            }
        ]
    });

    $('body').on('click', '.idData', function () {
        let id = $(this).val();
        let nama = $(this).data('nama')
        $('#idpegawai').val(id);
        $('#karyawan').val(nama);
    });

    $('#btnpilih').click(function () {
        $('#modal-find').modal('hide');
    });

    $('#btntutup').click(function () {
        $('#idpegawai').val('');
        $('#karyawan').val('');
    });
     
  });
</script>