<?php $__env->startSection('content'); ?>
<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Client</h1>
            </div>
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-xl" id="btntambah">
                    <i class="fa fa-plus"> </i> Tambah Client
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
    <h3 class="card-title">Daftar Client</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
    <table id="data-table" class="data-table table table-bordered table-striped">
        <thead>
            <tr>
            <th>ID</th>
            <th>Nama Perusahaan</th>
            
            <th>PIC</th>
            <th>No. Telp</th>
            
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
        ajax: "<?php echo e(url('client')); ?>",
        columns: [
            {data: 'id', name: 'id', visible: false},
            {data: 'nama_perusahaan', name: 'nama_perusahaan'},
            // {data: 'alamat', name: 'alamat'},
            {data: 'pic', name: 'pic'},
            {data: 'no_telp', name: 'no_telp'},
            // {data: 'email', name: 'email'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });
     
    $('#btntambah').click(function () {
        clearMessage();
        $('.modal-body').html("");
        $('.modal-title').html("Tambah Client");
        $('.modal-body').load("<?php echo e(url('client/create')); ?>");
    });
    
    $('#btnsimpan').click(function (e) {
        e.preventDefault();
        $("#btnsimpan").html('Mengirim');
        let id = $('#id').val();
        let url = "<?php echo e(url('client/store')); ?>";

        if(id!=""){
            url = "<?php echo e(url('client/update')); ?>";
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
            error: function (data) {
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    console.log(err.responseJSON);
                    $('#success_message').fadeIn().html(err.responseJSON.message);
                    
                    // you can loop through the errors object and show it to the user
                    console.warn(err.responseJSON.errors);
                    // display errors on each form field
                    $.each(err.responseJSON.errors, function (i, error) {
                        var el = $(document).find('[name="'+i+'"]');
                        el.after($('<span style="color: red;">'+error[0]+'</span>'));
                    });
                }
                console.log('Error:', data);
                $('#btnsimpan').html('Simpan');
            }
        });
    });

    $('body').on('click', '.editData', function () {
        clearMessage();
        $('.modal-body').html("");
        $('#btnsimpan').show();
        let id = $(this).data('id');
        $.get("<?php echo e(url('client')); ?>" +'/' + id +'/edit', function (data) {
            $('.modal-title').html("Edit Client# "+id);
            $('.modal-body').load("<?php echo e(url('client/create')); ?>", function(){
                $('#id').val(data[0].id);
                $('#nama_perusahaan').val(data[0].nama_perusahaan);
                $('#pic').val(data[0].pic);
                $('#alamat').val(data[0].alamat);
                $('#no_telp').val(data[0].no_telp);
                $('#email').val(data[0].email);
            });
        });
    });

    $('body').on('click', '.detailData', function () {
        clearMessage();
        $('.modal-body').html("");
        let id = $(this).data('id');
        $('.modal-title').html("Detail Client# "+id);
        $('.modal-body').load("<?php echo e(url('client')); ?>/"+id+"/show");
        $('#btnsimpan').hide();
    });

    $('body').on('click', '.deleteData', function () {
      
        var id = $(this).data("id");
        let conf = confirm("Apakah Anda ingin menghapus data ini?");
        
        if(conf){
            $.ajax({
                type: "GET",
                url: "<?php echo e(url('client')); ?>"+'/'+id+"/destroy",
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

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.content', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/MAMP/htdocs/terra12/resources/views/client/index.blade.php ENDPATH**/ ?>