<form id="form" enctype = "multipart/form-data">
    <?php echo html()->hidden('id')->id('id'); ?>

    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                
                <div class="form-group">
                    <?php echo html()->label('Client: *'); ?>

                    <?php echo html()->select('client')
                        ->options($dataperusahaan)
                        ->placeholder("Pilih")
                        ->class('form-control custom-select')
                        ->id('client'); ?>

                </div>
                <div class="form-group">
                    <?php echo html()->label('No. PO: '); ?>

                    <?php echo html()->text('no_po')->class('form-control'); ?>

                </div>

                <div class="form-group">
                    <?php echo html()->label('File PO: '); ?>

                    <?php echo html()->file('file_po')->class('form-control'); ?>

                </div>
                
                
            </div>
            <div class="col-md-6"> 
                
                
                <div class="form-group">
                    <?php echo html()->label('Tanggal Mulai: *'); ?>

                    <div class="input-group date" id="tanggal_mulai" data-target-input="nearest">
                        <?php echo html()->text('tanggal_mulai', date('d-m-Y'))->class("form-control datetimepicker-input")->id('tanggal_mulai')->data('target', '#tanggal_mulai')->data('toggle', 'datetimepicker'); ?>

                        <div class="input-group-append" data-target="#tanggal_mulai" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <?php echo html()->label('Tanggal Selesai: *'); ?>

                    <div class="input-group date" id="tanggal_selesai" data-target-input="nearest">
                        <?php echo html()->text('tanggal_selesai', date('d-m-Y'))->class("form-control datetimepicker-input")->id('tanggal_selesai')->data('target', '#tanggal_selesai')->data('toggle', 'datetimepicker'); ?>

                        <div class="input-group-append" data-target="#tanggal_selesai" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <?php echo html()->label('Pekerjaan: *'); ?>

                    <?php echo html()->text('pekerjaan')->class('form-control'); ?>

                </div>
            </div>
        </div>
        
        <div class="form-group">
            <?php echo html()->label('Keterangan: *'); ?>

            <?php echo html()->textarea('keterangan')->class("form-control rows=3"); ?>

        </div>
        
    </div>
</form>

<script>
    $(function () {
        $('#client').select2({ dropdownParent: "#modal-xl" });

        $('#tanggal_mulai').datetimepicker({
            format: 'DD-MM-YYYY'
        });

        $('#tanggal_selesai').datetimepicker({
            format: 'DD-MM-YYYY'
        });

        $("#nominal").keyup(function(){
            if($(this).val()!=""){
                $(this).val(addCommas(parseInt($(this).val().replaceAll('.', ''))));
            }
            
        });


        // var i = 0;
       
        // $("#add").click(function(){
    
        //     ++i;
    
        //     $("#dynamicTable").append("<tr><td><?php echo $datapersonil; ?></td><td><button type='button' class='btn btn-danger remove-tr'>Hapus</button></td></tr>");
        // });
    
        // $(document).on('click', '.remove-tr', function(){  
        //     $(this).parents('tr').remove();
        // });  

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
</script><?php /**PATH /Applications/MAMP/htdocs/terra12/resources/views/project/form.blade.php ENDPATH**/ ?>