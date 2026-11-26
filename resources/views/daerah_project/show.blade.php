<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
        {{-- @foreach($data as $vdata) --}}
            <table class="table table-striped table-product">
                <tbody>
                    <tr>
                        <td><b>Nama Daerah</b></td>
                        <td>{{ $data[0]->nama_daerah }}</td>
                    </tr>
                    <tr>
                        <td><b>Latitude</b></td>
                        <td>{{ $data[0]->latitude }}</td>
                    </tr>
                    <tr>
                        <td><b>Longitude</b></td>
                        <td>{{ $data[0]->longitude }}</td>
                    </tr>
                    
                </tbody>
            </table>
        {{-- @endforeach --}}
    </div>
</div>