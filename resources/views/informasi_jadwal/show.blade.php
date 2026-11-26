<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
        @foreach($data as $vdata)
            <table class="table table-striped table-product">
                <tbody>
                    <tr>
                        <td><b>Pembuka</b></td>
                        <td>{{ $data[0]->pembuka }}</td>
                    </tr>
                    <tr>
                        <td><b>Penutup</b></td>
                        <td>{{ $data[0]->penutup }}</td>
                    </tr>
                    
                </tbody>
            </table>
        @endforeach
    </div>
</div>