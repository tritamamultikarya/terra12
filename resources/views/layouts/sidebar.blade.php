<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="index3.html" class="brand-link">
    {{-- <img src="public/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8"> --}}
    <span class="brand-text font-weight-light"><center><b>{{ Session::get('nama') }}</b></center></span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <br>
    <!-- Sidebar user panel (optional) -->
    {{-- <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="public/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
      </div>
      <div class="info">
        <a href="#" class="d-block">Alexander Pierce</a>
      </div>
    </div> --}}

    <!-- SidebarSearch Form -->
    <div class="form-inline">
      <div class="input-group" data-widget="sidebar-search">
        <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
        <div class="input-group-append">
          <button class="btn btn-sidebar">
            <i class="fas fa-search fa-fw"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <!-- Add icons to the links using the .nav-icon class
             with font-awesome or any other icon font library -->
          <li class="nav-item">
          <a href="{{ url('home') }}" class="nav-link {{ (request()->is('home*')) ? 'active' : '' }}">
            <i class="nav-icon far fa fa-tachometer-alt"></i>
            <p>
              Dasboard
            </p>
          </a>
        </li>
        @if(Session::get('role')=="Direktur")
        {{-- <li class="nav-item">
          <a href="{{ url('home') }}" class="nav-link {{ (request()->is('home*')) ? 'active' : '' }}">
            <i class="nav-icon far fa fa-tachometer-alt"></i>
            <p>
              Dasboard
            </p>
          </a>
        </li> --}}
        
        <li class="nav-item">
          <a href="{{ url('barang-jasa') }}" class="nav-link {{ (request()->is('barang-jasa*')) ? 'active' : '' }}">
            <i class="nav-icon far fa fa-building"></i>
            <p>
              Barang/Jasa
            </p>
          </a>
        </li>
          <li class="nav-item {{ (request()->is('kategoriproduk*')) || (request()->is('kategori_produk_toko*')) || (request()->is('produks*')) || (request()->is('produktokos*')) || (request()->is('stokproduk*')) ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ (request()->is('kategoriproduk*')) || (request()->is('kategori_produk_toko*')) || (request()->is('produks*')) || (request()->is('produktokos*')) || (request()->is('stokproduk*')) ? 'active' : '' }}">
              <i class="nav-icon fas fa-cubes"></i>
              <p>
                Produk
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ url('kategoriproduk') }}" class="nav-link {{ (request()->is('kategoriproduk*')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Kategori Produk
                  </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('kategori_produk_toko') }}" class="nav-link {{ (request()->is('kategori_produk_toko*')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Kategori Produk Toko
                  </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('produks') }}" class="nav-link {{ (request()->is('produks*')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                   Daftar Produk
                  </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('produktokos') }}" class="nav-link {{ (request()->is('produktokos*')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                   Produk Toko
                  </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ url('stokproduk') }}" class="nav-link {{ (request()->is('stokproduk*')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                   Stok Produk
                  </p>
                </a>
              </li>
            </ul>
          </li>
          
          <li class="nav-item">
            <a href="{{ url('metodepembayaran') }}" class="nav-link {{ (request()->is('metodepembayaran*')) ? 'active' : '' }}">
              <i class="nav-icon far fa fa-credit-card"></i>
              <p>
               Metode Pembayaran
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('pesanan') }}" class="nav-link {{ (request()->is('pesanan*')) ? 'active' : '' }}">
              <i class="nav-icon far fa fa-shopping-basket"></i>
              <p>
               Pesanan
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('ppn') }}" class="nav-link {{ (request()->is('ppn*')) ? 'active' : '' }}">
              <i class="nav-icon far fa fa-tag"></i>
              <p>
               Ppn
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('satuan') }}" class="nav-link {{ (request()->is('satuan*')) ? 'active' : '' }}">
              <i class="nav-icon far fa fa-tree"></i>
              <p>
               Satuan
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('kotakmasuk') }}" class="nav-link {{ (request()->is('kotakmasuk*')) ? 'active' : '' }}">
              <i class="nav-icon far fa fa-paper-plane"></i>
              <p>
               Kirim Pesan
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('karyawan') }}" class="nav-link {{ (request()->is('karyawan*')) ? 'active' : '' }}">
              <i class="nav-icon far fa fa-user"></i>
              <p>
              User
              </p>
            </a>
          </li>
          <!-- <li class="nav-item">
            <a href="{{ url('pegawai') }}" class="nav-link {{ (request()->is('pegawai*')) ? 'active' : '' }}">
              <i class="nav-icon far fa-user"></i>
              <p>
                Pegawai
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ url('jabatan') }}" class="nav-link {{ (request()->is('jabatan*')) ? 'active' : '' }}">
              <i class="nav-icon far fa-chart-bar"></i>
              <p>
                Jabatan
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ url('kontrakkerja') }}" class="nav-link {{ (request()->is('kontrakkerja*')) ? 'active' : '' }}">
              <i class="nav-icon far fa fa-book"></i>
              <p>
                Kontrak Kerja
              </p>
            </a>
          </li>
          <li class="nav-item {{ (request()->is('kriteriapenilaian*')) || (request()->is('penilaian*')) ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ (request()->is('kriteriapenilaian*')) || (request()->is('penilaian*')) ? 'active' : '' }}">
              <i class="nav-icon fas fa-edit"></i>
              <p>
                Penilaian Karyawan
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ url('kriteriapenilaian') }}" class="nav-link {{ (request()->is('kriteriapenilaian*')) ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>
                    Kriteria Penilaian
                  </p>
                </a>
              </li>
              <li class="nav-item">
              <a href="{{ url('penilaian') }}" class="nav-link {{ (request()->is('penilaian*')) ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>
                  Penilaian
                </p>
              </a>
            </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="{{ url('cuti') }}" class="nav-link {{ (request()->is('cuti*')) ? 'active' : '' }}">
              <i class="nav-icon far fa fa-table"></i>
              <p>
                Cuti
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ url('lokasi_perusahaan') }}" class="nav-link {{ (request()->is('lokasi_perusahaan*')) ? 'active' : '' }}">
              <i class="nav-icon far fa fa-building"></i>
              <p>
                Lokasi Perusahaan
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ url('absensi') }}" class="nav-link {{ (request()->is('absensi*')) ? 'active' : '' }}">
              <i class="nav-icon far fa fa-tags"></i>
              <p>
                Absensi
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('resetpassword') }}" class="nav-link {{ (request()->is('resetpassword*')) ? 'active' : '' }}">
              <i class="nav-icon fas fa-ellipsis-h"></i>
              <p>
                Reset Password
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('gantipassword') }}" class="nav-link {{ (request()->is('gantipassword*')) ? 'active' : '' }}">
              <i class="nav-icon fas fa-sync-alt"></i>
              <p>
                Ganti Password
              </p>
            </a>
          </li> -->

        @endif

        @if(Session::get('role')=="Kasir")
          <li class="nav-item">
            <a href="{{ url('transaksi') }}" class="nav-link {{ (request()->is('transaksi*')) ? 'active' : '' }}">
              <i class="nav-icon far fa fa-tachometer-alt"></i>
              <p>
                Transaksi
              </p>
            </a>
          </li>
        @endif

        @if(Session::get('role')=="Manager Operasional")
          <li class="nav-item">
            <a href="{{ url('client') }}" class="nav-link {{ (request()->is('client*')) ? 'active' : '' }}">
              <i class="nav-icon far fa fa-building"></i>
              <p>
                Client
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('project') }}" class="nav-link {{ (request()->is('project*')) ? 'active' : '' }}">
              <i class="nav-icon ion ion-outlet"></i>
              <p>
                Project
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('personil') }}" class="nav-link {{ (request()->is('personil*')) ? 'active' : '' }}">
              <i class="nav-icon ion ion-android-contact"></i>
              <p>
                Personil
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('daerah-project') }}" class="nav-link {{ (request()->is('daerah-project*')) ? 'active' : '' }}">
              <i class="nav-icon ion ion-navigate"></i>
              <p>
                Daerah Project
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ url('daerah-personil') }}" class="nav-link {{ (request()->is('daerah-personil*')) ? 'active' : '' }}">
              <i class="nav-icon ion ion-map"></i>
              <p>
                Daerah Personil
              </p>
            </a>
          </li>

          <li class="nav-item {{ (request()->is('penjadwalan')) || (request()->is('informasi-jadwal')) || (request()->is('detail-pekerjaan')) ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ (request()->is('penjadwalan')) || (request()->is('informasi-jadwal')) || (request()->is('detail-pekerjaan')) ? 'active' : '' }}">
              <i class="nav-icon ion ion-clock"></i>
              <p>
                Penjadwalan
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ url('penjadwalan') }}" class="nav-link {{ (request()->is('penjadwalan*')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Personil
                  </p>
                </a>
              </li>
              
              <li class="nav-item">
                <a href="{{ url('informasi-jadwal') }}" class="nav-link {{ (request()->is('informasi-jadwal*')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Informasi
                  </p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ url('detail-pekerjaan') }}" class="nav-link {{ (request()->is('detail-pekerjaan*')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Pekerjaan
                  </p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item {{ (request()->is('timesheet')) || (request()->is('perhitungan-timesheet')) || (request()->is('laporan-film')) || (request()->is('daily-report')) || (request()->is('laporan-reshoot-produksi')) ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ (request()->is('barang')) || (request()->is('barang-masuk-keluar')) ? 'active' : '' }}">
              <i class="nav-icon fas fa-cubes"></i>
              <p>
                Timesheet
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ url('daily-report') }}" class="nav-link {{ (request()->is('daily-report*')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Daily Report 
                  </p>
                </a>
              </li>
              
              <li class="nav-item">
                <a href="{{ url('timesheet') }}" class="nav-link {{ (request()->is('timesheet*')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Laporan 
                  </p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ url('perhitungan-timesheet') }}" class="nav-link {{ (request()->is('perhitungan-timesheet*')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Perhitungan 
                  </p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ url('laporan-film') }}" class="nav-link {{ (request()->is('laporan-film*')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Film 
                  </p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ url('laporan-reshoot-produksi') }}" class="nav-link {{ (request()->is('laporan-reshoot-produksi*')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Film Reshoot
                  </p>
                </a>
              </li>
              
              {{-- <li class="nav-item">
                <a href="{{ url('produks') }}" class="nav-link {{ (request()->is('produks*')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                  Barang Keluar
                  </p>
                </a>
              </li> --}}
            </ul>
          </li>
          <li class="nav-item">
            <a href="{{ url('isotop') }}" class="nav-link {{ (request()->is('isotop*')) ? 'active' : '' }}">
              <i class="nav-icon far fa fa-camera"></i>
              <p>
                Isotop
              </p>
            </a>
          </li>
        @endif

        @if(Session::get('role')=="Keuangan")
          <li class="nav-item">
            <a href="{{ url('client') }}" class="nav-link {{ (request()->is('client*')) ? 'active' : '' }}">
              <i class="nav-icon far fa fa-building"></i>
              <p>
                Client
              </p>
            </a>        
          </li>
          <li class="nav-item">
            <a href="{{ url('project') }}" class="nav-link {{ (request()->is('project*')) ? 'active' : '' }}">
              <i class="nav-icon ion ion-outlet"></i>
              <p>
                Project
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('invoice') }}" class="nav-link {{ (request()->is('invoice*')) ? 'active' : '' }}">
              <i class="nav-icon ion ion-cash"></i>
              <p>
                Invoice
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('deskripsi-item') }}" class="nav-link {{ (request()->is('deskripsi-item*')) ? 'active' : '' }}">
              <i class="nav-icon far ion-android-list"></i>
              <p>
                Deskripsi Item
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('deskripsi-lainnya') }}" class="nav-link {{ (request()->is('deskripsi-lainnya*')) ? 'active' : '' }}">
              <i class="nav-icon far ion-android-list"></i>
              <p>
                Deskripsi Lainnya
              </p>
            </a>
          </li>
          <li class="nav-item {{ (request()->is('timesheet')) || (request()->is('perhitungan-timesheet')) || (request()->is('laporan-film')) || (request()->is('daily-report')) || (request()->is('laporan-reshoot-produksi')) ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ (request()->is('barang')) || (request()->is('barang-masuk-keluar')) ? 'active' : '' }}">
              <i class="nav-icon fas fa-cubes"></i>
              <p>
                Timesheet
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
            
              <li class="nav-item">
                <a href="{{ url('timesheet') }}" class="nav-link {{ (request()->is('timesheet*')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Laporan 
                  </p>
                </a>
              </li>
              
              <li class="nav-item">
                <a href="{{ url('daily-report') }}" class="nav-link {{ (request()->is('daily-report*')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Daily Report 
                  </p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ url('perhitungan-timesheet') }}" class="nav-link {{ (request()->is('perhitungan-timesheet*')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Perhitungan 
                  </p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ url('laporan-film') }}" class="nav-link {{ (request()->is('laporan-film*')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Film 
                  </p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ url('laporan-reshoot-produksi') }}" class="nav-link {{ (request()->is('laporan-reshoot-produksi*')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Film Reshoot
                  </p>
                </a>
              </li>
              
              
              {{-- <li class="nav-item">
                <a href="{{ url('produks') }}" class="nav-link {{ (request()->is('produks*')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                  Barang Keluar
                  </p>
                </a>
              </li> --}}
            </ul>
          </li>
          <li class="nav-item">
            <a href="{{ url('isotop') }}" class="nav-link {{ (request()->is('isotop*')) ? 'active' : '' }}">
              <i class="nav-icon far fa fa-camera"></i>
              <p>
                Isotop
              </p>
            </a>
          </li>
          
        @endif
        
        @if(Session::get('role')!="Gudang")
          <li class="nav-item">
            <a href="{{ url('tracking') }}" class="nav-link {{ (request()->is('tracking*')) ? 'active' : '' }}">
              <i class="nav-icon ion ion-fork-repo"></i>
              <p>
                Tracking Project
              </p>
            </a>
          </li>
        @endif

        @if(Session::get('role')=="Admin")
          {{-- <li class="nav-item">
            <a href="{{ url('perusahaan') }}" class="nav-link {{ (request()->is('perusahaan*')) ? 'active' : '' }}">
              <i class="nav-icon far fa fa-building"></i>
              <p>
                Perusahaan
              </p>
            </a>
          </li> --}}

          <li class="nav-item">
            <a href="{{ url('karyawan') }}" class="nav-link {{ (request()->is('karyawan*')) ? 'active' : '' }}">
              <i class="nav-icon far fa fa-user"></i>
              <p>
                Karyawan
              </p>
            </a>
          </li>

        @endif

        @if(Session::get('role')=="Gudang" || Session::get('role')=="Manager Operasional")
        <li class="nav-item {{ (request()->is('barang')) || (request()->is('kategori-barang')) || (request()->is('barang-masuk-keluar')) ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ (request()->is('barang')) || (request()->is('barang-masuk-keluar')) ? 'active' : '' }}">
              <i class="nav-icon fas fa-cubes"></i>
              <p>
                Barang
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              @if(Session::get('role')=="Gudang")
              <li class="nav-item">
                <a href="{{ url('kategori-barang') }}" class="nav-link {{ (request()->is('kategori-barang')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Kategori Barang
                  </p>
                </a>
              </li>
              @endif
              @if(Session::get('role')=="Gudang" || Session::get('role')=="Manager Operasional")
              <li class="nav-item">
                <a href="{{ url('barang') }}" class="nav-link {{ (request()->is('barang')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Daftar Barang
                  </p>
                </a>
              </li>
              @endif
              @if(Session::get('role')=="Gudang")
              <li class="nav-item">
                <a href="{{ url('personil') }}" class="nav-link {{ (request()->is('personil*')) ? 'active' : '' }}">
                  <i class="nav-icon ion ion-android-contact"></i>
                  <p>
                    Personil
                  </p>
                </a>
              </li>  
              <li class="nav-item">
                <a href="{{ url('barang-masuk-keluar') }}" class="nav-link {{ (request()->is('barang-masuk-keluar')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Barang Masuk/Keluar
                  </p>
                </a>
              </li>
              @endif
              {{-- <li class="nav-item">
                <a href="{{ url('film') }}" class="nav-link {{ (request()->is('film*')) ? 'active' : '' }}">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                  Top Up Film
                  </p>
                </a>
              </li> --}}
            </ul>
          </li>
        @endif
        <!-- 
          <li class="nav-item menu-open">
          <a href="#" class="nav-link active">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>
              Dashboard
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="./index.html" class="nav-link active">
                <i class="far fa-circle nav-icon"></i>
                <p>Dashboard v1</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="./index2.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Dashboard v2</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="./index3.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Dashboard v3</p>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a href="pages/widgets.html" class="nav-link">
            <i class="nav-icon fas fa-th"></i>
            <p>
              Widgets
              <span class="right badge badge-danger">New</span>
            </p>
          </a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-copy"></i>
            <p>
              Layout Options
              <i class="fas fa-angle-left right"></i>
              <span class="badge badge-info right">6</span>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="pages/layout/top-nav.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Top Navigation</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/layout/top-nav-sidebar.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Top Navigation + Sidebar</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/layout/boxed.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Boxed</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/layout/fixed-sidebar.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Fixed Sidebar</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/layout/fixed-sidebar-custom.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Fixed Sidebar <small>+ Custom Area</small></p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/layout/fixed-topnav.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Fixed Navbar</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/layout/fixed-footer.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Fixed Footer</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/layout/collapsed-sidebar.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Collapsed Sidebar</p>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-chart-pie"></i>
            <p>
              Charts
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="pages/charts/chartjs.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>ChartJS</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/charts/flot.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Flot</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/charts/inline.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Inline</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/charts/uplot.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>uPlot</p>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-tree"></i>
            <p>
              UI Elements
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="pages/UI/general.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>General</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/UI/icons.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Icons</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/UI/buttons.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Buttons</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/UI/sliders.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Sliders</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/UI/modals.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Modals & Alerts</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/UI/navbar.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Navbar & Tabs</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/UI/timeline.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Timeline</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/UI/ribbons.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Ribbons</p>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-edit"></i>
            <p>
              Forms
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="pages/forms/general.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>General Elements</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/forms/advanced.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Advanced Elements</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/forms/editors.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Editors</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/forms/validation.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Validation</p>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-table"></i>
            <p>
              Tables
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="pages/tables/simple.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Simple Tables</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/tables/data.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>DataTables</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/tables/jsgrid.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>jsGrid</p>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-header">EXAMPLES</li>
        <li class="nav-item">
          <a href="pages/calendar.html" class="nav-link">
            <i class="nav-icon far fa-calendar-alt"></i>
            <p>
              Calendar
              <span class="badge badge-info right">2</span>
            </p>
          </a>
        </li>
        <li class="nav-item">
          <a href="pages/gallery.html" class="nav-link">
            <i class="nav-icon far fa-image"></i>
            <p>
              Gallery
            </p>
          </a>
        </li>
        <li class="nav-item">
          <a href="pages/kanban.html" class="nav-link">
            <i class="nav-icon fas fa-columns"></i>
            <p>
              Kanban Board
            </p>
          </a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon far fa-envelope"></i>
            <p>
              Mailbox
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="pages/mailbox/mailbox.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Inbox</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/mailbox/compose.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Compose</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/mailbox/read-mail.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Read</p>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-book"></i>
            <p>
              Pages
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="pages/examples/invoice.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Invoice</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/examples/profile.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Profile</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/examples/e-commerce.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>E-commerce</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/examples/projects.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Projects</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/examples/project-add.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Project Add</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/examples/project-edit.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Project Edit</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/examples/project-detail.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Project Detail</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/examples/contacts.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Contacts</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/examples/faq.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>FAQ</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/examples/contact-us.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Contact us</p>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon far fa-plus-square"></i>
            <p>
              Extras
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="#" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>
                  Login & Register v1
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="pages/examples/login.html" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Login v1</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="pages/examples/register.html" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Register v1</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="pages/examples/forgot-password.html" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Forgot Password v1</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="pages/examples/recover-password.html" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Recover Password v1</p>
                  </a>
                </li>
              </ul>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>
                  Login & Register v2
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="pages/examples/login-v2.html" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Login v2</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="pages/examples/register-v2.html" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Register v2</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="pages/examples/forgot-password-v2.html" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Forgot Password v2</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="pages/examples/recover-password-v2.html" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Recover Password v2</p>
                  </a>
                </li>
              </ul>
            </li>
            <li class="nav-item">
              <a href="pages/examples/lockscreen.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Lockscreen</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/examples/legacy-user-menu.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Legacy User Menu</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/examples/language-menu.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Language Menu</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/examples/404.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Error 404</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/examples/500.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Error 500</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/examples/pace.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Pace</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/examples/blank.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Blank Page</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="starter.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Starter Page</p>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-search"></i>
            <p>
              Search
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="pages/search/simple.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Simple Search</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="pages/search/enhanced.html" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Enhanced</p>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-header">MISCELLANEOUS</li>
        <li class="nav-item">
          <a href="iframe.html" class="nav-link">
            <i class="nav-icon fas fa-ellipsis-h"></i>
            <p>Tabbed IFrame Plugin</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="https://adminlte.io/docs/3.1/" class="nav-link">
            <i class="nav-icon fas fa-file"></i>
            <p>Documentation</p>
          </a>
        </li>
        <li class="nav-header">MULTI LEVEL EXAMPLE</li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="fas fa-circle nav-icon"></i>
            <p>Level 1</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-circle"></i>
            <p>
              Level 1
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="#" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Level 2</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>
                  Level 2
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="#" class="nav-link">
                    <i class="far fa-dot-circle nav-icon"></i>
                    <p>Level 3</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#" class="nav-link">
                    <i class="far fa-dot-circle nav-icon"></i>
                    <p>Level 3</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#" class="nav-link">
                    <i class="far fa-dot-circle nav-icon"></i>
                    <p>Level 3</p>
                  </a>
                </li>
              </ul>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Level 2</p>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="fas fa-circle nav-icon"></i>
            <p>Level 1</p>
          </a>
        </li>
        <li class="nav-header">LABELS</li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon far fa-circle text-danger"></i>
            <p class="text">Important</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon far fa-circle text-warning"></i>
            <p>Warning</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon far fa-circle text-info"></i>
            <p>Informational</p>
          </a>
        </li> -->
      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>