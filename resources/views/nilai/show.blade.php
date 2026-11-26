<div class="col-lg-12 col-md-12 col-sm-12">
    <div class="table-responsive">
        @foreach($data as $vdata)
            <table class="table table-striped table-product">
                <tbody>
                    <tr>
                        <td width="390">Label</td>
                        <td>{{ $data[0]->label }}</td>
                    </tr>
                    <tr>
                        <td width="390">Nilai</td>
                        <td>{{ $data[0]->nilai }}</td>
                    </tr>
                    
                </tbody>
            </table>
        @endforeach
    </div>
</div>