@php
  $domain = str_replace('/index.php', '', Request::root());
@endphp

<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title>Login And Register</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-alpha1/dist/css/bootstrap.min.css">
        

		<!-- MATERIAL DESIGN ICONIC FONT -->
		<link rel="stylesheet" href="{{ $domain }}/public/pluginlogin/fonts/material-design-iconic-font/css/material-design-iconic-font.min.css">
		
		<!-- STYLE CSS -->
		<link rel="stylesheet" href="{{ $domain }}/public/pluginlogin/css/style.css">

        <style>
            body{

            background-color: #000;
            }


            .card{

            width: 400px;
            border:none;

            }




            .btr{

            border-top-right-radius: 5px !important;
            }


            .btl{

            border-top-left-radius: 5px !important;
            }

            .btn-dark {
                color: #fff;
                background-color: #000000;
                border-color: #000000;
            }


            .btn-dark:hover {
                color: #fff;
                background-color: #990000;
                border-color: #990000;
            }


            .nav-pills{

                display:table !important;
                width:100%;
            }

            .nav-pills .nav-link {
                border-radius: 0px;
                border-bottom: 1px solid #990000;

            }

            .nav-item{
                display: table-cell;
                background: rgb(29, 28, 28);
                color: #990000;
            }

            .form input{
                margin-bottom: 12px;
                border-radius: 3px;
            }


            /* .form{
                padding: 10px;
                height: 300px;
            }

            .form input{
                margin-bottom: 12px;
                border-radius: 3px;
            }


            .form input:focus{
                box-shadow: none;
            }


            .form button{

                margin-top: 20px;
            } */

            .nav-pills .nav-link.active, .nav-pills .show>.nav-link {
                color: #fff;
                background-color: rgb(193, 2, 2);
            }

            a{
                /* height: 50px; */
                color: red;
                font-size: 12pt;
            }

            a:hover{
                color: white;
            }

            /* .nav-item a:active{
                background: black;
            } */
        </style>
	</head>

	<body>

		<div class="wrapper">
			<div class="inner">
				<div class="image-holder">
					<img src="{{ $domain }}/public/pluginlogin/images/registration-form-6.jpg" alt="" width="258" height="480">
				</div>
                <div class="d-flex justify-content-center align-items-center mt-5">
                    <div class="card">
                        <center><p class="text-black" style="font-size: 18pt;">TERRA Reporting System</p></center><br>
                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                            <li class="nav-item text-center">
                                <a class="nav-link active btl" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">Login</a>
                            </li>
                            <li class="nav-item text-center">
                                <a class="nav-link btr" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab" aria-controls="pills-profile" aria-selected="false">Signup</a>
                            </li>
                        
                        </ul>
                        
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                             
                                <div class="form">
                                    <center><p class="text-black">Silahkan login untuk masuk ke aplikasi</p></center>
                                    @if(session('error'))
                                        <div class="alert alert-danger">
                                            <b>Opps!</b> {{ session('error') }}
                                        </div>
                                    @endif
                                        <form action="{{ url('login') }}" method="post" style="margin-left: 50px; vertical-align: top;">
                                            <input type="hidden" name="_token" id="_token" value="{{ csrf_token() }}">
                                            <input type="text" name="username" id="username" class="form-control" placeholder="Username">
                                            <input type="password" name="password" id="password" class="form-control" placeholder="Password">

                                            <button type="submit" value="submit" name="submit" class="btn btn-dark btn-block">Login</button>
                                        </form>    
                                </div>

                            

                            </div>
                            <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                            

                            <div class="form px-4">

                                <div class="form-group">
                                    {!! html()->label('Nama Perusahaan: *') !!}
                                    {!! html()->text('nama_perusahaan')->class('form-control') !!}

                                </div>
                                <div class="form-group">
                                    {!! html()->label('Alamat: *') !!}
                                    {!! html()->textarea('alamat')->class('form-control') !!}
                                </div>
                                <div class="form-group">
                                    {!! html()->label('No. Telp: *') !!}
                                    {!! html()->text('no_telp')->class('form-control') !!}
                                </div>
                                <div class="form-group">
                                    {!! html()->label('E-mail: *') !!}
                                    {!! html()->text('email')->class('form-control') !!}
                                </div>
                                <div class="form-group">
                                    {!! html()->label('Provinsi: *') !!}
                                    {!! html()->select('provinsi', [])->class('form-control custom-select')->id('provinsi') !!}
                                </div>
                                <div class="form-group">
                                    {!! html()->label('Kabupaten/Kota: *') !!}
                                    {!! html()->select('kabupaten_kota', [], null, ['placeholder' => 'Pilih', 'class' => 'form-control custom-select', 'id'=>'kabupaten_kota']) !!}
                                </div>
                                {{-- <div class="form-group">
                                    {!! html()->label('Lat:') !!}
                                    {!! html()->text('lat')->class('form-control') !!}
                                </div>
                                <div class="form-group">
                                    {!! html()->label('Long:') !!}
                                    {!! html()->text('long')->class('form-control') !!}
                                </div> --}}

                                <button class="btn btn-dark btn-block">Signup</button>
                                

                            </div>
                        </div>
                    </div>
                </div>
			</div>
		</div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
		<script src="{{ $domain }}/public/pluginlogin/js/jquery-3.3.1.min.js"></script>
		<script src="{{ $domain }}/public/pluginlogin/js/main.js"></script>
	</body><!-- This templates was made by Colorlib (https://colorlib.com) -->
</html>