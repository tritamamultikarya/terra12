<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
        @foreach($data as $vdata)
            <table class="table table-striped table-product">
                <tbody>
                    <tr>
                        <td><b>Kode Isotop</b></td>
                        <td>{{ $data[0]->kode_isotop }}</td>
                    </tr>
                    <tr>
                        <td><b>No. Seri Camera</b></td>
                        <td>{{ $data[0]->no_seri_camera }}</td>
                    </tr>
                    <tr>
                        <td><b>Tanggal Awal Isotop</b></td>
                        <td>{{ $data[0]->tanggal_awal_isotop }}</td>
                    </tr>
                    {{-- <tr>
                        <td><b>Currie Awal</b></td>
                        <td>{{ $data[0]->currie_awal }}</td>
                    </tr>
                    <tr>
                        <td><b>Decay Chart</b></td>
                        <td>{{ $data[0]->decay_chart }}</td>
                    </tr> --}}
                </tbody>
            </table>
        @endforeach
    </div>
</div>