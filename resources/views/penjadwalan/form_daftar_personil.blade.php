<div class="card-body col-md-12">
    <div class="form-inline col-sm-7 mb-2">
        <div class="" style="width:70px;"><b>Tanggal:</b></div>
        <div class="input-group date" id="tanggal" data-target-input="nearest">
            {!! html()->text('tanggal', date('d-m-Y'))->class("form-control datetimepicker-input data-target='#tanggal'")->id('tanggal')->placeholder("Dari Tanggal")->data('target', '#tanggal')->data('toggle', 'datetimepicker') !!}
            <div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
            </div>
        </div>
        <button type="button" class="btn btn-primary ml-2" id="btncaripersonil">
            <i class="fas fa-search"></i> Cari
        </button>
    </div>
    
    <hr>

    <div class="row">
        <div class="col-md-6 text-center text-bold mb-2 text-danger"><h5>Daftar Personil Aktif</h5></div>
        <div class="col-md-6 text-center text-bold mb-2 text-success"><h5>Daftar Personil Tidak Aktif</h5></div>
    </div>
    
    <div class="row">
        <div class="container row align-items-start col-md-6" style="height:500px; overflow-y: auto;">
            <div id="cpersonilaktif" class="row col-md-12"></div>
        </div>

        <div class="container row col-md-6" id="cpersoniltidakaktif" style="height:500px; overflow-y: auto;">
            <div id="cpersoniltidakaktif" class="row col-md-12"></div>
        </div>
    </div>
</div>

<script>
$(function () {
     
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#tanggal').datetimepicker({
        format: 'DD-MM-YYYY'
    });

    $('#btncaripersonil').click(function () {
        $('#cpersonilaktif').html('<div class="text-black h5 text-center w-100 align-middle">Loading...</div>');
        $('#cpersoniltidakaktif').html('<div class="text-black h5 text-center w-100 align-middle">Loading...</div>'); 

        let tanggal = $('#tanggal').data('date');
        
        $.get("{{ url('penjadwalan/data-personil') }}", {tanggalawal: tanggal}, function (data) {
            
            if(data.data.length == 0){
                $('#cpersonilaktif').html('<div class="text-danger h5 text-center">Tidak ada data personil aktif pada tanggal tersebut.</div>');
                $('#cpersoniltidakaktif').html('<div class="text-danger h5 text-center">Tidak ada data personil tidak aktif pada tanggal tersebut.</div>');
                return;
            }

            if(data.data.length > 0){
                $('#cpersonilaktif').html('');
                $('#cpersoniltidakaktif').html('');
            }

            for (let index = 0; index < data.data.length; index++) {
                const element = data.data[index];
                
                if(element.nama_perusahaan!=null){
                    $('#cpersonilaktif').prepend(`
                        <div class="col-md-3">
                            <div class="card shadow-sm">
                                <div class="card-body bg-info text-center" style="height: 150px;">
                                    <div class="text-center" style="font-size: 10pt; line-height: 1;"><b>`+element.nama+`</b></div>
                                    <div style="height: 1px; background-color: #ccc;" class="my-2"></div>
                                    <div style="font-size: 9pt;">`+(element.nama_perusahaan)+`</div>
                                    <span class="badge bg-danger">Aktif</span>
                                </div>
                            </div>
                        </div>
                    `);
                }
                else{
                    $('#cpersoniltidakaktif').append(`
                        <div class="col-md-3">
                            <div class="card shadow-sm">
                                <div class="card-body bg-light text-center" style="height: 150px;">
                                    <div style="font-size: 10pt;"><b>`+element.nama+`</b></div>
                                    <div class="h-25"></div>
                                    <span class="badge bg-success">Kosong</span>
                                </div>
                            </div>
                        </div>
                    `);
                }
            }
        });
    });

});

</script>