@extends('layouts.content')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Daerah Personil</h1>
            </div>
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-xl" id="btntambah">
                    <i class="fa fa-plus"> </i> Tambah Personil
                </button>
                <!-- <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">DataTables</li> -->
            </ol>
            </div>
        </div>
    </div><!-- /.container-fluid -->
</section>

<div class="card">
    <div class="card-header">
    <h3 class="card-title">Daftar Daerah Personil</h3>
    </div>
    <!-- /.card-header -->
    <div class="row">
        <div class="col-lg-12 order-2 order-lg-1" data-aos="fade-right" data-aos-delay="50">
            <div id ="map" style = "height:700px;"></div>
        </div>
    </div>

    <div class="card-body">
    <table id="data-table" class="data-table table table-bordered table-striped" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Personil</th>
                <th>Daerah Project</th>
                <th>Status</th>
                <th style="width:15%">Aksi</th>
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

<!-- <script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
    //   "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    
  });
</script> -->
@php 
    $namapersonil = array();
    $statuspersonil = array();
@endphp

{{-- @foreach ($daerahproject as $vdata)
    @foreach ($daerahpersonil as $vdatapersonil)
        @if($vdata->id == $vdatapersonil->iddaerahproject)
            {{ $vdata->nama_daerah }}
            @php
                $namapersonil[$vdata->nama_daerah][] = $vdatapersonil->personil[0]->nama;
                $statuspersonil[$vdata->nama_daerah][] = ucwords(str_replace("_", " ", $vdatapersonil->status));
            @endphp
        @endif
    @endforeach
@endforeach --}}

@php 
    // print_r($namapersonil["Morowali"]);
@endphp

<script type="text/javascript">
  $(function () {
     
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Access-Control-Allow-Origin':'*'
        }
    });

    var mapOptions;
    var map;
    var layer;
    var marker = new L.Marker([]);

    mapOptions = {
      center: [-2.2453693, 115.7125357],
      zoom: 5.5,
      closePopupOnClick: false
    }

    // var markers = L.markerClusterGroup();

    var vlocations = [
      @foreach ($daerahproject as $vdata)
        [ "{{ $vdata->latitude }}", "{{ $vdata->longitude }}", "{{ $vdata->nama_daerah }}", "{{ !isset($namapersonil[$vdata->nama_daerah]) ? 'Kosong' : implode(",", $namapersonil[$vdata->nama_daerah]) }}", "{{ !isset($namapersonil[$vdata->nama_daerah]) ? 'Kosong' : implode(",", $statuspersonil[$vdata->nama_daerah]) }}"], 
      @endforeach
    ];

    var vlocations2 = vlocations;
    
    // Creating a map object
     map = L.map('map', mapOptions);

    // L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    //     attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    // }).addTo(map);
    

    // L.marker([2.597, 99.327]).addTo(map)
    //     // .bindPopup('A pretty CSS popup.<br> Easily customizable.')
    //     .openPopup();

    // L.marker([0.5137907, 101.3587747]).addTo(map)
    //     // .bindPopup('A pretty CSS popup.<br> Easily customizable.')
    //     .openPopup();
    
    showmarkermap(vlocations);


    function showmarkermap(locations){
      // document.getElementById('leafletmap').innerHTML = "<div id='map' style='height: height:700px;'></div>";
      // Creating map options
      
      L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
      }).addTo(map);

      if(locations.length>0){
        for (var i = 0; i < locations.length; i++) {
        // console.log(locations[i][4]);
          marker = new L.marker([locations[i][0], locations[i][1]]);
          // marker.myID = i;
          let vpersonil = locations[i][3].split(",");
          let vstatus = locations[i][4].split(",");
          let vtablepersonil = "";

          for (let index = 0; index < vpersonil.length; index++) {
            if(vpersonil[index]!="Kosong"){
                vtablepersonil = vtablepersonil+`<b>`+(index+1)+`. `+vpersonil[index]+` <font color="`+(vstatus[index]=="Stay" ? "red" : "green")+`">( `+vstatus[index]+` )</font></b><br>`;
            }else{
                vtablepersonil = vtablepersonil+`<b>`+vpersonil[index]+`</b><br>`;
            }
          }
          marker.addTo(map).bindPopup(`
            <h5>`+locations[i][2]+`</h5>
            <font size="1" color="black">`+vtablepersonil+`</font>
            <br><br>
            
          `, {autoClose: false, autoPan: true}).openPopup();
        //   markers.addLayer(marker);
        //   marker.addTo(map);
        }

        // map.addLayer(markers);
      }
    }

    function refreshmap(){
        $.ajax({
          url: "{{ url('daerah-personil/data-daerah-personil') }}",
          type: "POST",
          data : {
            "_token": "{{ csrf_token() }}", 
          },
          dataType: "json",
          success:function(data)
          {
            
            // if(data.length>0){
              var arrlokasi = [];
              var arrpersonil = [];
              var arrstatus = [];
              var resultpersonil = {};

              let dataproject = data['daerahproject'];
              let datapersonil = data['daerahpersonil'];
              
            //   alert(dataproject[0].latitude);
              for (let i = 0; i < dataproject.length; i++) {
                for (let j = 0; j < datapersonil.length; j++) {
                    if(datapersonil[j].iddaerahproject.toString() == dataproject[i].id.toString()){
                        arrpersonil[i] += datapersonil[j]['personil'][0].nama+",";
                        arrstatus[i] += datapersonil[j].status+",";
                    }
                }
                // resultpersonil[i] = resultpersonil[i]+""+arrpersonil[dataproject[i].nama_daerah]+",";
                vlocations.push([dataproject[i].latitude, dataproject[i].longitude, dataproject[i].nama_daerah, arrpersonil[i].substr(arrpersonil[i].length - 1), arrstatus[i].substr(arrstatus[i].length - 1)]);
              }

              alert(datapersonil.length);

              for (let i = 0; i < dataproject.length; i++) {
                // resultpersonil[i] = $.map(arrpersonil[dataproject[i].nama_daerah], function(v){
                //     return v.name;
                // }).join(', ');

                // resultpersonil[i] = arrpersonil[i];
                
              }
            // }
            // alert(vlocations.toString());
            showmarkermap(vlocations);
            
          }

        });
    }

    function vimplode(category){
        // console.log(category);
        var text = "";
        for(var i=0; category.length; i++)
        {
            text += category[i];
            if(i!=category.length-1)
                text += ", ";
        }
        return text;
    }

    var formMessages = $('#form-messages');
    
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: "{{ url('daerah-personil') }}",
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'personil.0.nama', name: 'personil.0.nama'},
            {data: 'daerahproject.0.nama_daerah', name: 'daerahproject.0.nama_daerah'},
            {data: 'status', name: 'status', render: function(data, type, row){
                    if(data=="stay"){
                        return "<b><font color=red>Stay</font></b>";
                    }else{
                        return "<b><font color=green>On Call</font></b>";
                    }
                    
                }
            },
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
    });
     
    $('#btntambah').click(function () {
        $('.modal-body').html("");
        clearMessage();
        $('.modal-title').html("Tambah Personil");
        $('.modal-body').load("{{ url('daerah-personil') }}/create", function(){
            $("#satuan").select2();
            // $('#satuan').select2();
        });
        $('#btnsimpan').show();

    });
    
    $('#btnsimpan').click(function (e) {
        e.preventDefault();
        $("#btnsimpan").html('Mengirim');
        let id = $('#id').val();
        var form = $('#form')[0];
        var formData = new FormData(form);
        let url = "{{ url('daerah-personil/store') }}";
        if(id!=""){
            url = "{{ url('daerah-personil/update') }}";
        }

        $.ajax({
            data: formData,
            url: url,
            type: "POST",
            // dataType: 'json',
            cache:false,
            contentType: false,
            processData: false,
            success: function (data) {
                if(id==""){
                    if(data.success){
                        $('#form').trigger("reset");
                        showMessage(data.pesan, "success");
                        table.draw();
                        showmarkermap(vlocations);
                    }else{
                        $('#btnsimpan').html('Simpan');
                        showMessage(data.pesan, "error");
                    }
                }else{
                    if(data.success){
                        $('#modal-xl').modal('hide');
                        // map.eachLayer(function(layer) {
                        //     map.removeLayer(layer)
                        // });

                        // vlocations = [];
                        // showmarkermap(vlocations);

                        // refreshmap();
                        table.draw();
                        
                    }else{
                        $('#btnsimpan').html('Simpan');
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
        $('.modal-body').html("");
        $('#btnsimpan').show();
        let id = $(this).data('id');
        $.get("{{ url('daerah-personil') }}" +'/' + id +'/edit', function (data) {
            $('.modal-title').html("Edit Daerah Personil# "+id);
            $('.modal-body').load("{{ url('daerah-personil') }}/create", function(){
                $('#id').val(data[0].id);
                $('#personil').val(data[0].idpersonil);
                $('#daerah_project').val(data[0].iddaerahproject);
                $('#status').val(data[0].status);
            });
        })
    });

    $('body').on('click', '.detailData', function () {
        $('.modal-body').html("");
        let id = $(this).data('id');
        $('.modal-title').html("Detail Daerah Personil# "+id);
        $('.modal-body').load("{{ url('daerah-personil') }}/"+id+"/show");
        $('#btnsimpan').hide();
    });

    $('body').on('click', '.deleteData', function () {
      
        var id = $(this).data("id");
        let conf = confirm("Apakah Anda ingin menghapus data ini?");
        
        if(conf){
            $.ajax({
                type: "GET",
                url: "{{ url('daerah-personil') }}"+'/'+id+"/destroy",
                success: function (data) {
                    $('#modal-xl').modal('hide');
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

@endsection