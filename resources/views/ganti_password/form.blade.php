@extends('layouts.content')

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Ganti Password</h1>
            </div>
        </div>
    </div><!-- /.container-fluid -->
</section>

<div class="card">
    <!-- /.card-header -->
    <div class="card-body">
        <form id="form" enctype = multipart/form-data>
            <div id="alertmodal">
            </div>
            
            {!! html()->hidden('id')->id('id') !!}

            <div class="form-group">
                {!! html()->label('Password Lama: *') !!}
                {!! html()->password('password_lama')->class('form-control') !!}
            </div>
            <div class="form-group">
                {!! html()->label('Password Baru: *') !!}
                {!! html()->password('password_baru')->class('form-control') !!}
            </div>
            <div class="form-group">
                {!! html()->label('Ulang Password Baru: *') !!}
                {!! html()->password('ulang_password_baru')->class('form-control') !!}
            </div>

            <button type="button" class="btn btn-primary" id="btnsimpan">Simpan</button>
        </form>
    </div>
</div>

<script>
  $(function () {

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#btnsimpan').click(function (e) {
        e.preventDefault();
        $("#btnsimpan").html('Mengirim');
        let id = $('#id').val();
        var form = $('#form')[0];
        var formData = new FormData(form);
        let url = "{{ url('gantipassword/update') }}";

        $.ajax({
            data: formData,
            url: url,
            type: "POST",
            // dataType: 'json',
            cache:false,
            contentType: false,
            processData: false,
            success: function (data) {
                if(data.success){
                    $('#form').trigger("reset");
                    showMessage(data.pesan, "success");
                }else{
                    $('#btnsimpan').html('Simpan');
                    showMessage(data.pesan, "error");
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
});
</script>

@endsection