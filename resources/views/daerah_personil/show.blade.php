<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
            <table class="table table-striped table-product">
                <tbody>
                    <tr>
                        <td><b>Personil</b></td>
                        <td>{{ $data[0]->personil[0]->nama }}</td>
                    </tr>
                    <tr>
                        <td><b>Daerah</b></td>
                        <td>{{ $data[0]->daerahproject[0]->nama_daerah }}</td>
                    </tr>
                    <tr>
                        <td><b>Status</b></td>
                        <td>{{ $data[0]->status }}</td>
                    </tr>
                    
                </tbody>
            </table>
    </div>
</div>