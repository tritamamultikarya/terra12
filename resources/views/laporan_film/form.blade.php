<form id="form">
    {!! html()->hidden('id')->id('id') !!}
    <div class="card-body">
        <div class="form-group">
            {!! html()->label('Aktual Film Pendek: *') !!}
            {!! html()->text('aktual_film_pendek')->class('form-control') !!}
        </div>

        <div class="form-group">
            {!! html()->label('Aktual Film Panjang: *') !!}
            {!! html()->text('aktual_film_panjang')->class('form-control') !!}
        </div>
        
    </div>
</form>
{{-- @php
    print_r($data);
@endphp --}}
{{-- <form id="form">
<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
        <table class="table table-striped table-product">
            <tbody>
                <tr>
                    <td width="390">Klien</td>
                    <td>{{ $data[0]->client[0]->nama_perusahaan }}</td>
                </tr>
                <tr>
                    <td>Project</td>
                    <td>{{ $data[0]->nama_project }}</td>
                </tr>
                <tr>
                    <td>Lokasi</td>
                    <td>{{ $data[0]->lokasi }}</td>
                </tr>
                <tr>
                    <td>Pekerjaan</td>
                    <td>{{ $data[0]->pekerjaan[0]->nama_pekerjaan }}</td>
                </tr>
                <tr>
                    <td>Shift</td>
                    <td>{{ $data[0]->shift }}</td>
                </tr>
                
            </tbody>
        </table>
    </div>
</div>
</form> --}}