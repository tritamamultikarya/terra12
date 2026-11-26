<form id="form">
    <?php echo html()->hidden('id')->id('id'); ?>

    <div class="card-body">
        <div class="form-group">
            <?php echo html()->label('Nama Perusahaan: *'); ?>

            <?php echo html()->text('nama_perusahaan')->class('form-control'); ?>

        </div>
        <div class="form-group">
            <?php echo html()->label('PIC:'); ?>

            <?php echo html()->text('pic')->class('form-control'); ?>

        </div>
        <div class="form-group">
            <?php echo html()->label('No. Telp:'); ?>

            <?php echo html()->text('no_telp')->class('form-control'); ?>

        </div>
        <div class="form-group">
            <?php echo html()->label('E-mail:'); ?>

            <?php echo html()->text('email')->class('form-control'); ?>

        </div>
        <div class="form-group">
            <?php echo html()->label('Alamat:'); ?>

            <?php echo html()->textarea('alamat')->class("form-control rows='2'"); ?>

        </div>
        
    </div>
</form>

<script>
    $(document).ready(function(){
        $('#nama_perusahaan').keyup(function(){
            $(this).val($(this).val().toUpperCase());
        });
    });
</script><?php /**PATH /Applications/MAMP/htdocs/terra12/resources/views/client/form.blade.php ENDPATH**/ ?>