<?php $__env->startSection('content'); ?>
<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Project</h1>
            </div>
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-xl" id="btntambah">
                    <i class="fa fa-plus"> </i> Tambah Project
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
    <h3 class="card-title">Daftar Project</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <div class="form-inline col-sm-7 mb-2">
            <div class="" style="width:150px;">Status:</div>
            <div class="input-group date" data-target-input="nearest">
            <?php echo html()->select('pencarian_status')
                ->options(["sedang berlangsung" => "Sedang Berlangsung", "pending" => "Pending", "dokumen_diproses" => "Dokumen Diproses", "dokumen_complete" => "Dokumen Complete"])
                ->placeholder("Semua")
                ->class('form-control custom-select')
                ->id('pencarian_status'); ?>

            </div>
        </div>

        <div class="form-inline col-sm-7 mb-2">
            <div class="" style="width:150px;">Dari Tanggal:</div>
            <div class="input-group date" id="tanggal_awal" data-target-input="nearest">
                <?php echo html()->text('tanggal_awal', "01-".date('m-Y', time()-7776000))->class("form-control datetimepicker-input")->id('tanggal_awal')->placeholder("Dari Tanggal")->data('target', '#tanggal_awal')->data('toggle', 'datetimepicker'); ?>

                <div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                </div>
            </div>
        </div>

        <div class="form-inline col-sm-7 mb-2">
            <div class="" style="width:150px;">Sampai Tanggal:</div>
            <div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
                <?php echo html()->text('tanggal_akhir', date('d-m-Y'))->class("form-control datetimepicker-input ")->id('tanggal_akhir')->placeholder("Sampai Tanggal")->data('target', '#tanggal_akhir')->data('toggle', 'datetimepicker'); ?>

                <div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                </div>
            </div>
        </div>

        <button type="button" class="btn btn-primary mb-3" id="btncari">
            <i class="fas fa-search"></i> Cari
        </button>

        <table id="data-table" class="data-table table table-bordered table-striped" style="width: 100%; font-size:10pt;">
            <thead>
                <tr>
                <th>ID</th>
                <th style="width:15%">Client</th>
                <th>No. PO</th>
                <th>Pekerjaan</th>
                <th style="width:8%">Tanggal Mulai</th>
                <th style="width:8%">Tanggal Selesai</th>
                <th style="text-align:right;">Nominal</th>
                <th>PIC</th>
                <th>No. Telp</th>
                <th style="width:5%">Status</th>
                <th style="width:10%">Keterangan</th>
                <th style="width:10%">Aksi</th>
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

<script type="text/javascript">
  $(function () {

    $('#tanggal_awal').datetimepicker({
        format: 'DD-MM-YYYY'
    });

    $('#tanggal_akhir').datetimepicker({
        format: 'DD-MM-YYYY'
    });

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    var formMessages = $('#form-messages');
    
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        responsive: true,
        lengthMenu: [[50, 100, 200], [50, 100, 200]],
        ajax: {
            "url": "<?php echo e(url('project')); ?>",
            "type": "GET",
            "data": function(d){
                d.tanggalawal = $('#tanggal_awal').data('date');
                d.tanggalakhir = $('#tanggal_akhir').data('date');
                d.pencarian_status = $('#pencarian_status').val();
            }
        },
        // ajax: "<?php echo e(url('project')); ?>",
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'clients.0.nama_perusahaan', name: 'clients.0.nama_perusahaan'},
            {data: 'no_po', name: 'no_po'},
            {data: 'pekerjaan', name: 'pekerjaan', className: "text-uppercase"},
            {data: 'rentang_waktu_awal', name: 'rentang_waktu_awal', render: function(data, type, row){
                    return moment(data).format("DD-MM-YYYY");
                }
            },
            {data: 'rentang_waktu_akhir', name: 'rentang_waktu_akhir', render: function(data, type, row){
                    return moment(data).format("DD-MM-YYYY");
                }
            },
            {data: 'nominal', name: 'nominal', className: "text-right font-weight-bold"},
            {data: 'clients.0.pic', name: 'clients.0.pic'},
            {data: 'clients.0.no_telp', name: 'clients.0.no_telp'},
            {data: 'status', name: 'status', render: function(data, type, row){
                    if(data=="sedang berlangsung"){
                        return '<span class="badge badge-dark p-2">Sedang Berlangsung</span><font size="2">'+(row.keterangan_status==null?"":"<br>"+row.keterangan_status)+'</font>';
                    }else if(data=="pending"){
                        return '<span class="badge badge-warning p-2">Pending</span><font size="2">'+(row.keterangan_status==null?"":"<br>"+row.keterangan_status)+'</font>';
                    }else if(data=="dokumen_diproses"){
                        return '<span class="badge badge-warning p-2">Dokumen Diproses</span><font size="2">'+(row.keterangan_status==null?"":"<br>"+row.keterangan_status)+'</font>';
                    }else if(data=="dokumen_complete"){
                        return '<span class="badge badge-primary p-2">Dokumen Complete</span><font size="2">'+(row.keterangan_status==null?"":"<br>"+row.keterangan_status)+'</font>';
                    }else if(data=="invoice_dibuat"){
                        return '<span class="badge badge-warning p-2">Invoice Dibuat</span><font size="2">'+(row.keterangan_status==null?"":"<br>"+row.keterangan_status)+'</font>';
                    }else if(data=="invoice_dicetak"){
                        return '<span class="badge badge-secondary p-2">Invoice Dicetak</span><font size="2">'+(row.keterangan_status==null?"":"<br>"+row.keterangan_status)+'</font>';
                    }else if(data=="masuk_invoice"){
                        return '<span class="badge badge-warning p-2">Masuk Invoice</span><font size="2">'+(row.keterangan_status==null?"":"<br>"+row.keterangan_status)+'</font>';
                    }else if(data=="invoice_dikirim"){
                        return '<span class="badge badge-danger p-2">Invoice Dikirim</span><font size="2">'+(row.keterangan_status==null?"":"<br>"+row.keterangan_status)+'</font>';
                    }else if(data=="lunas"){
                        return '<span class="badge badge-success p-2">Lunas</span><font size="2">'+(row.keterangan_status==null?"":"<br>"+row.keterangan_status)+'</font>';
                    }else{
                        return '<span class="badge badge-dark p-2">Sedang Berlangsung</span><font size="2">'+(row.keterangan_status==null?"":"<br>"+row.keterangan_status)+'</font>';
                    }
                }
            },
            {data: 'keterangan', name: 'keterangan'},
            // {data: 'keterangan', name: 'keterangan', render: function(data, type, row){
            //         return moment(data).format("DD-MM-YYYY HH:MM:SS");
            //     }
            // },
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        columnDefs: [
            {
                targets: 6,
                render: $.fn.dataTable.render.number('.', ',', 0, ''),
            }
        ],
        order: [[8, 'desc'], [3, 'desc']]
    });

    $('#btncari').click(function () {
        table.ajax.reload();
    });
     
    $('#btntambah').click(function () {
        clearMessage();
        $('.modal-body').html('');
        $('.modal-title').html("Tambah Project");
        $('.modal-body').load("<?php echo e(url('project/create')); ?>");
        $('#btnsimpan').show();
    });
    
    $('#btnsimpan').click(function (e) {
        e.preventDefault();
        $("#btnsimpan").html('Mengirim');
        
        let id = $('#id').val();
        let url = "<?php echo e(url('project/store')); ?>";

        var form = $('#form')[0];
        var formData = new FormData(form);

        if(id!=""){
            url = "<?php echo e(url('project/update')); ?>";
        }

        $.ajax({
            data: formData,
            url: url,
            type: "POST",
            dataType: 'json',
            cache:false,
            contentType: false,
            processData: false,
            success: function (data) {
                if(id==""){
                    if(data.success){
                        $('#form').trigger("reset");
                        // showMessage(data.pesan, "success");
                        $('#modal-xl').modal('hide');
                        table.draw();
                    }else{
                        showMessage(data.pesan, "error");
                    }
                }else{
                    if(data.success){
                        $('#modal-xl').modal('hide');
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

    $('#btnproses').click(function (e) {
        e.preventDefault();
        $("#btnproses").html('Mengirim');
        let id = $('#idproject').val();

        if(id!=""){
            url = "<?php echo e(url('project/updatestatus')); ?>";
        }

        $.ajax({
            data: $('#form-status').serialize(),
            url: url,
            type: "POST",
            dataType: 'json',
            success: function (data) {
                if(data.success){
                    $('#modal-status').modal('hide');
                    table.draw();
                }else{
                    showMessageStatus(data.pesan, "error");
                }
                $("#btnproses").html('Proses');
            },
            error: function (err) {
                $( ".ferror" ).remove();
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="'+i+'"]');
                        el.after($('<span style="color: red;" class= "ferror">'+error[0]+'</span>'));
                    });
                }
                $("#btnproses").html('Proses');
            }
        });
    });

    $('body').on('click', '.editData', function () {
        clearMessage();
        $('.modal-body').html('');
        let id = $(this).data('id');
        $('#btnsimpan').show();
        $.get("<?php echo e(url('project')); ?>" +'/' + id +'/edit', function (data) {
            $('.modal-title').html("Edit Project# "+id);
            $('.modal-body').load("<?php echo e(url('project/create')); ?>", function(){
                $('#id').val(data.id);
                $('#client').val(data.idclient);
                $('#no_po').val(data.no_po);
                $('#pekerjaan').val(data.pekerjaan);
                $('#tanggal_mulai').datetimepicker({
                    date: new Date(data.rentang_waktu_awal),
                    format: 'DD-MM-YYYY'
                });
                $('#tanggal_selesai').datetimepicker({
                    date: new Date(data.rentang_waktu_akhir),
                    format: 'DD-MM-YYYY'
                });
                $('#nominal').val(addCommas(data.nominal));
                $('#keterangan').val(data.keterangan);
            });
        })
    });

    $('body').on('click', '.setStatusData', function () {
        clearMessageStatus();
        $('.modal-body-status').html('');
        let id = $(this).data('id');
        $.get("<?php echo e(url('project')); ?>" +'/' + id +'/edit', function (data) {
            $('.modal-title-status').html("Set Status Project# "+id);
            $('.modal-body-status').load("<?php echo e(url('project/createstatus')); ?>", function(){
                $('#idproject').val(data.id);
                $('#status').val(data.status);
            });
        })
    });

    $('body').on('click', '.setFilm', function () {
        // clearMessageStatus();
        $('.modal-body2').html('');
        let id = $(this).data('id');
        let client = $(this).data('client');
        

        $.get("<?php echo e(url('project')); ?>/"+id+"/editfilm", function (data) {
            $('.modal-title2').html("Produksi Film# "+id+"<br>"+client);
            $('.modal-body2').load("<?php echo e(url('project/createfilm')); ?>", {idproject:id}, function(){
                $('#idproject').val(id);
                
                // for (let index = 0; index < data.length; index++) {
                //     if(data[index].tipe_film=="4x10"){
                //         $('#idfilmpendek').val(data[index].id);
                //         $('#ambil_film_pendek_dari').val(data[index].idambildari);
                //         $('#jenis_film_pendek').val(data[index].idbarang);
                //         $('#ambil_film_pendek').val(data[index].ambil!=null ? addCommas(data[index].ambil):"");
                //         $('#produksi_film_pendek').val(data[index].produksi!=null ? addCommas(data[index].produksi) : "");
                //         $('#sisa_film_pendek').val(data[index].sisa!=null ? addCommas(data[index].sisa) : "");
                //         $('#gagal_film_pendek').val(data[index].gagal!=null ? addCommas(data[index].gagal) : "");
                //         // $('#personil').val(data[index].idpersonil);
                //         // $('#keterangan').val(data.keterangan);
                //     }

                //     if(data[index].tipe_film=="4x15"){
                //         $('#idfilmpanjang').val(data[index].id);
                //         $('#ambil_film_panjang_dari').val(data[index].idambildari);
                //         $('#jenis_film_panjang').val(data[index].idbarang);
                //         $('#ambil_film_panjang').val(data[index].ambil!=null ? addCommas(data[index].ambil):"");
                //         $('#produksi_film_panjang').val(data[index].produksi!=null ? addCommas(data[index].produksi) : "");
                //         $('#sisa_film_panjang').val(data[index].sisa!=null ? addCommas(data[index].sisa) : "");
                //         $('#gagal_film_panjang').val(data[index].gagal!=null ? addCommas(data[index].gagal) : "");
                //         $('#personil').val(data[index].idpersonil);
                //         // $('#keterangan').val(data.keterangan);
                //     }
                // }
            });
        })
    });

    $('#btnsimpan2').click(function (e) {
        e.preventDefault();
        $("#btnsimpan2").html('Mengirim');
        let id = $('#idproject').val();

        $.ajax({
            data: $('#form-film').serialize(),
            url: "<?php echo e(url('project/storefilm')); ?>",
            type: "POST",
            dataType: 'json',
            success: function (data) {
                if(data.success){
                    // $('#modal-xl2').modal('hide');
                    $('#jenis_film').val("");
                    $('#ambil_film').val("");
                    $('#produksi_film').val("");
                    $('#sisa_film').val("");
                    $('#gagal_film').val("");


                    showMessage2(data.pesan, "success");
                    tablefilm.ajax.reload();
                    // table.draw();
                }else{
                    showMessage2(data.pesan, "error");
                }
                $("#btnsimpan2").html('Simpan');
            },
            error: function (err) {
                $( ".ferror" ).remove();
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="'+i+'"]');
                        el.after($('<span style="color: red;" class= "ferror">'+error[0]+'</span>'));
                    });
                }
                $("#btnsimpan2").html('Simpan');
            }
        });
    });

    $('body').on('click', '.detailData', function () {
        clearMessage();
        $('.modal-body').html('');
        let id = $(this).data('id');
        $('.modal-title').html("Detail Project# "+id);
        $('.modal-body').load("<?php echo e(url('project')); ?>/"+id+"/show");
        $('#btnsimpan').hide();
    });

    $('body').on('click', '.deleteData', function () {
        var id = $(this).data("id");
        let conf = confirm("Apakah Anda ingin menghapus data ini?");
        
        if(conf){
            $.ajax({
                type: "GET",
                url: "<?php echo e(url('project')); ?>"+'/'+id+"/destroy",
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

    $('body').on('click', '.deleteDataFilm', function () {
        var id = $(this).data("id");
        let conf = confirm("Apakah Anda ingin menghapus data ini?");
        
        if(conf){
            $.ajax({
                type: "GET",
                url: "<?php echo e(url('detail-film-project')); ?>"+'/'+id+"/destroy",
                success: function (data) {
                    tablefilm.ajax.reload();
                },
                error: function (data) {
                    console.log('Error:', data);
                }
            });
        }
        
    });
     
  });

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

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.content', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/MAMP/htdocs/terra12/resources/views/project/index.blade.php ENDPATH**/ ?>