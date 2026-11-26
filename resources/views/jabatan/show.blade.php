<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
        @foreach($data as $vdata)
            <table class="table table-striped table-product">
                <tbody>
                    <tr>
                        <td width="390">Nama Jabatan</td>
                        <td>{{ $data[0]->nama_jabatan }}</td>
                    </tr>
                    
                </tbody>
            </table>
        @endforeach
    </div>
</div>