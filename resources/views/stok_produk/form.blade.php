<form id="form" enctype = multipart/form-data>
  {!! Form::hidden('id', '', ['id'=>'id']) !!}
  {!! Form::hidden('barcode', '', ['id'=>'barcode']) !!}
  {{-- {!! Form::hidden('produk', '', ['id'=>'produk']) !!} --}}

  <div class="card-body">
    <div class="col-md-12">
      <div style="height:210px; width:280px;" class="border mb-2" id="kamerascan">

      </div>
    </div>
    <div class="form-group">
      {!! Form::label('toko', 'Toko: *') !!}
      {!! Form::select('toko', $datatoko, null, ['placeholder' => 'Pilih', 'class' => 'form-control custom-select', 'id'=>'toko']) !!}
    </div>

    <table id="data-table-produk" class="data-table-produk table table-bordered table-striped">
      <thead>
          <tr>
          <th style="width: 3%;"></th>
          <th>ID</th>
          <th>Toko</th>
          <th>Nama Produk</th>
          <th>Foto</th>
          </tr>
      </thead>
      <tbody>
      </tbody>
    </table>
    <hr>
    {{-- <div class="form-group">
      {!! Form::label('produk', 'Produk: *') !!}
      {!! Form::select('produk', [], null, ['placeholder' => 'Pilih', 'class' => 'form-control custom-select', 'id'=>'produk']) !!}
    </div> --}}
    <div class="row">
      <div class="col-md-6">
        <div class="form-group">
          {!! Form::label('jenis_entri', 'Jenis Entri: *') !!}
          {!! Form::select('jenis_entri', ['+' => 'Tambah Produk', '-' => 'Kurang Produk'], null, ['class' => 'form-control custom-select', 'id'=>'jenis_entri']) !!}
        </div>
        <div class="form-group">
            {!! Form::label('jumlah_stok', 'Jumlah Stok: *') !!}
            {!! Form::number('jumlah_stok', null, ['class' => 'form-control']) !!}
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-group">
          {!! Form::label('keterangan', 'Keterangan: *') !!}
          {!! Form::textarea('keterangan', null, ['class' => 'form-control', 'rows' => 5]) !!}
        </div>
      </div>
    </div>
  </div>
</form>

<script>
  $(function () {
    $('#toko').select2();

    $('#produk').select2();

    var tableproduk = $('.data-table-produk').DataTable({
        processing: true,
        serverSide: true,
        "paging":   true,
        "ordering": false,
        "info":     false,
        "bFilter": true,
        ajax: {
            "url": "{{ url('stokproduk') }}/findproduct",
            "type": "GET",
            "data": function(d){
                d.toko = $('#toko').val();
                d.barcode = $('#barcode').val();
            }
        },
        columns: [
            {data: 'id', name: 'id'},
            {data: 'id', name: 'id', visible: false},
            {data: 'nama_toko', name: 'nama_toko'},
            {data: 'nama_produk', name: 'nama_produk'},
            {data: 'foto', name: 'foto'},
        ],
        columnDefs: [
        { 
            targets: 0,
            searchable: false,
            orderable: false,
            render: function(data, type, full, meta){
              if(tableproduk.data().count()==1){
                if(type === 'display'){
                  data = '<input type="radio" class="rdproduk" name="produk" id="produk" value="' + data + '" checked>';
                }
              }else{
                if(type === 'display'){
                  data = '<input type="radio" class="rdproduk" name="produk" id="produk" value="' + data + '">';      
                }
              }
               

               return data;
            }
        }
    ]
    });

    $('#toko').on('change', function() {
      $('#barcode').val("");
      tableproduk.ajax.reload();
      
        // var id = $(this).val();
        // if(id) {
        //     $.ajax({
        //         url: "{{ url('stokproduk') }}/"+id+"/showproduk",
        //         type: "GET",
        //         data : {"_token":"{{ csrf_token() }}"},
        //         dataType: "json",
        //         success:function(data)
        //         {
        //             if(data){
        //                 $('#produk').empty();
        //                 $('#produk').append('<option hidden>Pilih</option>'); 
        //                 $.each(data, function(key, course){
        //                     $('select[name="produk"]').append('<option value="'+ course.produk[0].id +'">' + course.produk[0].nama+ '</option>');
        //                 });
        //             }else{
        //                 $('#produk').empty();
        //             }
        //         }
        //     });
        // }else{
        //     $('#course').empty();
        // }
    });

    Html5Qrcode.getCameras().then(devices => {
      if (devices && devices.length) {
        var cameraId = devices[0].id;

        const html5QrCode = new Html5Qrcode("kamerascan");
        html5QrCode.start(
        cameraId, 
        {
            fps: 1,    // Optional, frame per seconds for qr code scanning
            qrbox: { width: 210, height: 180 }  // Optional, if you want bounded box UI
        },
        (decodedText, decodedResult) => {
            $('#barcode').val(decodedText);
            tableproduk.ajax.reload();
        },
        (errorMessage) => {
            // parse error, ignore it.
        })
        .catch((err) => {
        // Start failed, handle it.
        });
      }
    }).catch(err => {
    // handle err
    });
  });
</script>