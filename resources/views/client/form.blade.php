<form id="form">
    {!! html()->hidden('id')->id('id') !!}
    <div class="card-body">
        <div class="form-group">
            {!! html()->label('Nama Perusahaan: *') !!}
            {!! html()->text('nama_perusahaan')->class('form-control') !!}
        </div>
        <div class="form-group">
            {!! html()->label('PIC:') !!}
            {!! html()->text('pic')->class('form-control') !!}
        </div>
        <div class="form-group">
            {!! html()->label('No. Telp:') !!}
            {!! html()->text('no_telp')->class('form-control') !!}
        </div>
        <div class="form-group">
            {!! html()->label('E-mail:') !!}
            {!! html()->text('email')->class('form-control') !!}
        </div>
        <div class="form-group">
            {!! html()->label('Alamat:') !!}
            {!! html()->textarea('alamat')->class("form-control rows='2'") !!}
        </div>
        
    </div>
</form>

<script>
    $(document).ready(function(){
        $('#nama_perusahaan').keyup(function(){
            $(this).val($(this).val().toUpperCase());
        });
    });
</script>