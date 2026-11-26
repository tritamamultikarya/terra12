<form id="form" enctype = multipart/form-data>
    {!! html()->hidden('id')->id('id') !!}
    <div class="card-body">
        <div class="form-group">
            {!! html()->label('Kode Isotop: *') !!}
            {!! html()->text('kode_isotop')->class('form-control') !!}
        </div>
        <div class="form-group">
            {!! html()->label('No. Seri Camera: *') !!}
            {!! html()->text('no_seri_camera')->class('form-control') !!}
        </div>
        <div class="form-group">
            <div class="form-group">
                {!! html()->label('Tanggal Awal Isotop: *') !!}
                <div class="input-group date" id="tanggal" data-target-input="nearest">
                    {!! html()->text('tanggal_awal_isotop', date('d-m-Y'))->class("form-control datetimepicker-input")->id('tanggal_awal_isotop')->data('target', '#tanggal_awal_isotop')->data('toggle', 'datetimepicker') !!}
                    <div class="input-group-append" data-target="#tanggal_awal_isotop" data-toggle="datetimepicker">
                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-group">
            {!! html()->label('Currie Awal: *') !!}
            {!! html()->text('currie_awal')->class('form-control') !!}
        </div>
        <div class="form-group">
            {!! html()->label('Lokasi: *') !!}
            {!! html()->select('lokasi')
                ->options($datadaerah)
                ->placeholder("Pilih")
                ->class('form-control custom-select')
                ->id('lokasi') !!}
        </div>
        <div class="form-group">
            {!! html()->label('Decay Chart: *') !!}
            {!! html()->file('decay_chart')->class('form-control') !!}
        </div>
    </div>
</form>

<script>
$(function () {
    $('#tanggal_awal_isotop').datetimepicker({
        format: 'DD-MM-YYYY'
    });

    $('#lokasi').select2();
});
</script>