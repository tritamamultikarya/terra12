<form id="form-status">
    {!! html()->hidden('idproject')->id('idproject') !!}
    <div class="card-body">
        <div class="form-group">
            {!! html()->label('Status: *') !!}
            {!! html()->select('status')
                ->options(['invoice_dikirim'=>'Invoice Dikirim', 'lunas'=>'Lunas'])
                ->placeholder("Pilih")
                ->class('form-control custom-select')
                ->id('status') !!}
        </div>

        <div class="form-group" id="stanggalpelunasan">
            {!! html()->label('Tanggal Pelunasan: *') !!}
            {!! html()->text('tanggal_pelunasan', date('d-m-Y'))->class("form-control datetimepicker-input data-target='#tanggal_pelunasan' data-toggle='datetimepicker'")->id('tanggal_pelunasan') !!}

            {{-- <div class="input-group date" id="tanggal_pelunasan" data-target-input="nearest">
                <div class="input-group-append" data-target="#tanggal_pelunasan" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                </div>
                
                
            </div> --}}
        </div>

        <div class="form-group">
            {!! html()->label('Keterangan(Optional):') !!}
            {!! html()->textarea('keterangan')->class('form-control row=3') !!}
        </div>
    </div>
</form>

<script>
$(function () {
    $('#stanggalpelunasan').hide();

    $('#tanggal_pelunasan').datetimepicker({
        format: 'DD-MM-YYYY'
    });

    $('#status').on('change', function() {
        if($(this).val()=="lunas"){
            $('#stanggalpelunasan').show();
        }else{
            $('#stanggalpelunasan').hide();
        }
    });
});

</script>
