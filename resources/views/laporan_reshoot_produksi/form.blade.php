<form id="form">
    {!! Form::hidden('id', '', ['id'=>'id']) !!}
    <div class="card-body">
        <div class="form-group">
            {!! Form::label('aktual_film_pendek', 'Aktual Film Pendek: *') !!}
            {!! Form::text('aktual_film_pendek', null, ['class' => 'form-control']) !!}
        </div>

        <div class="form-group">
            {!! Form::label('aktual_film_panjang', 'Aktual Film Panjang: *') !!}
            {!! Form::text('aktual_film_panjang', null, ['class' => 'form-control']) !!}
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