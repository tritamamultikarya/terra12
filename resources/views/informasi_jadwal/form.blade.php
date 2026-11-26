<form id="form" enctype = multipart/form-data>
    {!! html()->hidden('id')->id('id') !!}
    <div class="card-body">
        <div class="form-group">
            {!! html()->label('Pembuka: *') !!}
            {!! html()->textarea('pembuka')->class('form-control') !!}
        </div>

        <div class="form-group">
            {!! html()->label('Penutup: *') !!}
            {!! html()->textarea('penutup')->class('form-control') !!}
        </div>
    </div>
</form>