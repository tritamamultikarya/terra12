<form id="form-film">
    {!! html()->hidden('idproject')->id('idproject') !!}
    <div class="card-body">
        <div class="row"> 
            {{-- <div class="form-group">
                {!! Form::label('status', 'Status: *') !!}
                {!! Form::select('status', ['sedang berlangsung'=>'Sedang Berlangsung', 'pending'=>'Pending', 'dokumen_diproses'=>'Dokumen Diproses', 'dokumen_complete'=>'Dokumen Complete'], null, ['placeholder' => 'Pilih', 'class' => 'form-control custom-select', 'id'=>'status']) !!}
            </div> --}}
            {{-- <div class="row col-md-12">
                
            </div> --}}
            {{-- <div class="row col-md-6 mr-1">
                <div class="row">
                    <div class="form-group col-md-12">
                        {!! Form::label('ambil_film_dari', 'Ambil Film Dari: *') !!}
                        {!! Form::select('ambil_film_dari', $datapersonil, null, ['placeholder' => 'Pilih', 'class' => 'form-control custom-select', 'id'=>'ambil_film_dari']) !!}
                    </div>
                    <hr>
                    <div class="form-group col-md-12">
                        {!! Form::label('jenis_film', 'Jenis Film: *') !!}
                        {!! Form::select('jenis_film', $datafilm, null, ['placeholder' => 'Pilih', 'class' => 'form-control custom-select', 'id'=>'jenis_film']) !!}
                    </div>
                </div>
            </div> --}}

            <div class="row col-md-6">
                <div class="row">
                    <div class="form-group col-md-6">
                        {!! html()->label('Ambil: *') !!}
                        {!! html()->text('ambil_film', 0)->class("form-control text-right onkeypress='return isNumber(event)'") !!}
                    </div>

                    <div class="form-group col-md-6">
                        {!! html()->label('Produksi: *') !!}
                        {!! html()->text('produksi_film', 0)->class("form-control text-right onkeypress='return isNumber(event)'") !!}
                    </div>
            
                    <div class="form-group col-md-6">
                        {!! html()->label('Sisa: *') !!}
                        {!! html()->text('sisa_film', 0)->class("form-control text-right onkeypress='return isNumber(event)'") !!}
                    </div>
            
                    <div class="form-group col-md-6">
                        {!! html()->label('Gagal: *') !!}
                        {!! html()->text('gagal_film', 0)->class("form-control text-right onkeypress='return isNumber(event)'")->readonly() !!}
                    </div>
                </div>
            </div>

            <div class="row col-md-6 ml-1">
                <div class="row">
                    <div class="form-group col-md-12">
                        {!! html()->label('Jenis Film: *') !!}
                        {!! html()->select('jenis_film')
                            ->options($datafilm)
                            ->placeholder("Pilih")
                            ->class('form-control custom-select')
                            ->id('jenis_film') !!}
                    </div>

                    <div class="form-group col-md-12">
                        {!! html()->label('Tanggal: *') !!}
                        {!! html()->text('tanggal', date('d-m-Y'))->class("form-control datetimepicker-input data-target='#tanggal' data-toggle='datetimepicker'")->id('tanggal') !!}
                    </div>
                </div>
            </div>

            <div class="row col-md-12">
                {{-- <p><b><h5>Personil</h5></b></p> --}}
                <table class="table table-bordered" id="dynamicTable">  
                    <tr>
                        <th>Nama Personil</th>
                        <th style="width: 5%;">Aksi</th>
                    </tr>
                    <tr>  
                        <td>
                            {!! html()->select('personil[0]')
                            ->options($datapersonil)
                            ->placeholder("Pilih")
                            ->class('form-control custom-select')
                            ->id('client') !!} 
                        <td><button type="button" name="add" id="add" class="btn btn-success">Tambah</button></td>  
                    </tr>  
                    <tr>  
                        <td>
                            {!! html()->select('personil[1]')
                            ->options($datapersonil)
                            ->placeholder("Pilih")
                            ->class('form-control custom-select')
                            ->id('client') !!} 
                        </td>  
                        <td><button type='button' class='btn btn-danger remove-tr'>Hapus</button></td>  
                    </tr>  
                    <tr>  
                        <td>
                            {!! html()->select('personil[2]')
                            ->options($datapersonil)
                            ->placeholder("Pilih")
                            ->class('form-control custom-select')
                            ->id('client') !!} 
                        </td>  
                        <td><button type='button' class='btn btn-danger remove-tr'>Hapus</button></td>  
                    </tr>  
                </table>
            </div>

            {{-- <div class="row col-md-12">
                <div class="form-group col-md-6">
                    {!! Form::label('personil', 'Personil: *') !!}
                    {!! Form::select('personil', $datapersonil, null, ['placeholder' => 'Pilih', 'class' => 'form-control custom-select', 'id'=>'personil']) !!}
                </div>

                <div class="form-group col-md-6">
                    {!! Form::label('tanggal', 'Tanggal: *') !!}
                    {!! Form::text('tanggal', date('d-m-Y'), ['class' => 'form-control datetimepicker-input', 'id'=>'tanggal', 'data-target'=> '#tanggal', 'data-toggle'=> 'datetimepicker']) !!}
                </div>
            </div> --}}
            
        </div>

        <hr>

        <table id="data-table-film" class="data-table-film table table-bordered table-striped">
            <thead>
                <tr>
                <th>ID</th>
                {{-- <th>Ambil Dari</th> --}}
                <th style="width:5%"></th>
                <th style="width:10%">Ambil</th>
                <th style="width:10%">Produksi</th>
                <th style="width:10%; text-align:right;">Sisa</th>
                <th style="width:10%; text-align:right;">Gagal</th>
                <th>Jenis Film</th>
                <th style="width:15%">Tanggal</th>
                <th style="width:5%">Aksi</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="5" style="text-align:left;">Total:</th>
                    <th>{{ $totalgagal }}</th>
                    <th colspan="3"></th>
                </tr>
            </tfoot>
        </table>

        {{-- <div class="form-group">
            {!! Form::label('keterangan', 'Keterangan:') !!}
            {!! Form::textarea('keterangan', null, ['class' => 'form-control', 'rows'=>2]) !!}
        </div> --}}
    </div>
</form>

<script>
    $(function () {
        var isi = "";
        var voption = "{!! $voption !!}";
        // alert(voption);
        // console.log(voption);
        // voption.forEach(function(post) {
        //     console.log(post);
        // });

        $('#ambil_film_dari').select2();

        $('#personil').select2();

        $("#ambil_film").keyup(function(){
            if($(this).val()!=""){
                $(this).val(addCommas(parseInt($(this).val().replaceAll('.', ''))));
            }
            
        });

        $("#sisa_film").keyup(function(){
            if($(this).val()!=""){
                $(this).val(addCommas(parseInt($(this).val().replaceAll('.', ''))));
                $("#gagal_film").val(addCommas(parseInt($("#ambil_film").val().replaceAll('.', '')) - parseInt($("#produksi_film").val().replaceAll('.', '')) - parseInt($(this).val().replaceAll('.', ''))));
            }
            
        });

        $("#produksi_film").keyup(function(){
            if($(this).val()!=""){
                $(this).val(addCommas(parseInt($(this).val().replaceAll('.', ''))));
                $("#sisa_film").val(addCommas(parseInt($("#ambil_film").val().replaceAll('.', '')) - parseInt($(this).val().replaceAll('.', ''))));
                $("#gagal_film").val("0");
            }
            
        });

        $("#gagal_film").keyup(function(){
            if($(this).val()!=""){
                $(this).val(addCommas(parseInt($(this).val().replaceAll('.', ''))));
                
            }
            
        });

        $('#tanggal').datetimepicker({
            format: 'DD-MM-YYYY'
        });

        tablefilm = $('.data-table-film').DataTable({
            processing: true,
            serverSide: true,
            autoWidth: false,
            lengthMenu: [[5, 10, 50, 100], [5, 10, 50, 100]],
            searching: true, 
            paging: true, 
            info: false,
            responsive: true,
            ajax: {
                "url": "{{ url('detail-film-project') }}",
                "type": "GET",
                "data": function(d){
                    d.idproject = $('#idproject').val();
                }
            },
            // ajax: "{{ url('project') }}",
            columns: [
                {data: 'id', name: 'id', visible: false},
                {
                    class: 'dt-control',
                    orderable: false,
                    data: null,
                    defaultContent: ''
                },
                // {data: 'ambildari.0.nama', name: 'ambildari.0.nama'},
                {data: 'ambil', name: 'ambil', className: "text-right"},
                {data: 'produksi', name: 'produksi', className: "text-right"},
                {data: 'sisa', name: 'sisa', className: "text-right"},
                {data: 'gagal', name: 'gagal', className: "text-right"},
                {data: 'barang.0.nama_barang', name: 'barang.0.nama_barang'},
                // {data: 'personil.0.nama', name: 'personil.0.nama'},
                {data: 'tanggal', name: 'tanggal', render: function(data, type, row){
                    return moment(data).format("DD-MM-YYYY");
                    }
                },
                // {data: 'keterangan', name: 'keterangan'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            columnDefs: [
                {
                    targets: [2,3,4,5],
                    render: $.fn.dataTable.render.number('.', ',', 0, ''),
                }
            ],
            order: [[6, 'desc']]
        });

        const detailRows = [];

        function format(d) {
            
            // $.get("{{ url('detail-personil-project') }}/"+d.id+"/show", function (data) {
            //     isi = data.idpersonil;
            // });
            var vpersonil = "<h5><b>Personil:</b></h5>";
            var div = $('<div/>')
                .addClass( 'loading' )
                .text( 'Loading...' );
        
            $.ajax( {
                url: "{{ url('detail-personil-project') }}/"+d.id+"/show",
               
                dataType: 'json',
                success: function ( json ) {
                    
                    for (let index = 0; index < json.length; index++) {
                        vpersonil=vpersonil+"<li>"+json[index].personil[0].nama+"</li>";
                        
                    }

                    div
                        .html( vpersonil )
                        .removeClass( 'loading' );
                }
            } );
        
            return div;
        }

        tablefilm.on('click', 'tbody td.dt-control', function () {
            let tr = event.target.closest('tr');
            let row = tablefilm.row(tr);
            let idx = detailRows.indexOf(tr.id);
        
            if (row.child.isShown()) {
                tr.classList.remove('details');
                row.child.hide();
        
                // Remove from the 'open' array
                detailRows.splice(idx, 1);
            }
            else {
                tr.classList.add('details');
                row.child(format(row.data())).show();
        
                // Add to the 'open' array
                if (idx === -1) {
                    detailRows.push(tr.id);
                }
            }
        });
        
        // On each draw, loop over the `detailRows` array and show any child rows
        tablefilm.on('draw', () => {
            detailRows.forEach((id, i) => {
                let el = document.querySelector('#' + id + ' td.dt-control');
        
                if (el) {
                    el.dispatchEvent(new Event('click', { bubbles: true }));
                }
            });
        });

        var i = 2;

        $("#add").click(function(){
            // alert("test");
            ++i;
            // var vselect = "{{ Form::select('personil[]', $datapersonil, null, ['placeholder' => 'Pilih', 'class' => 'form-control custom-select', 'id'=>'personil']) }}";
            $("#dynamicTable").append("<tr><td><select id='personil' name='personil["+i+"]' class='form-control custom-select'>"+voption+"</select></td><td><button type='button' class='btn btn-danger remove-tr'>Hapus</button></td></tr>");
        });
    
        $(document).on('click', '.remove-tr', function(){  
            $(this).parents('tr').remove();
        });  

    });
    
    function isNumber(evt) {
        evt = (evt) ? evt : window.event;
        var charCode = (evt.which) ? evt.which : evt.keyCode;
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
            return false;
        }
        return true;
    }

    function addCommas(nStr){
        nStr += '';
        x = nStr.split(',');
        x1 = x[0];
        x2 = x.length > 1 ? ',' + x[1] : '';
        var rgx = /(\d+)(\d{3})/;
        while (rgx.test(x1)) {
            x1 = x1.replace(rgx, '$1' + '.' + '$2');
        }
        return x1 + x2;
    }
</script>