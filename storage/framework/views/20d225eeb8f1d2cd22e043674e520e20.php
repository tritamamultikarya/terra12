<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="index3.html" class="brand-link">
    
    <span class="brand-text font-weight-light"><center><b><?php echo e(Session::get('nama')); ?></b></center></span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <br>
    <!-- Sidebar user panel (optional) -->
    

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
          <a href="<?php echo e(url('home')); ?>" class="nav-link <?php echo e((request()->is('home*')) ? 'active' : ''); ?>">
            <i class="nav-icon far fa fa-tachometer-alt"></i>
            <p>
              Dasboard
            </p>
          </a>
        </li>
        <?php if(Session::get('role')=="Direktur"): ?>
        
        
        <li class="nav-item">
          <a href="<?php echo e(url('barang-jasa')); ?>" class="nav-link <?php echo e((request()->is('barang-jasa*')) ? 'active' : ''); ?>">
            <i class="nav-icon far fa fa-building"></i>
            <p>
              Barang/Jasa
            </p>
          </a>
        </li>
          <li class="nav-item <?php echo e((request()->is('kategoriproduk*')) || (request()->is('kategori_produk_toko*')) || (request()->is('produks*')) || (request()->is('produktokos*')) || (request()->is('stokproduk*')) ? 'menu-open' : ''); ?>">
            <a href="#" class="nav-link <?php echo e((request()->is('kategoriproduk*')) || (request()->is('kategori_produk_toko*')) || (request()->is('produks*')) || (request()->is('produktokos*')) || (request()->is('stokproduk*')) ? 'active' : ''); ?>">
              <i class="nav-icon fas fa-cubes"></i>
              <p>
                Produk
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo e(url('kategoriproduk')); ?>" class="nav-link <?php echo e((request()->is('kategoriproduk*')) ? 'active' : ''); ?>">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Kategori Produk
                  </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo e(url('kategori_produk_toko')); ?>" class="nav-link <?php echo e((request()->is('kategori_produk_toko*')) ? 'active' : ''); ?>">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Kategori Produk Toko
                  </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo e(url('produks')); ?>" class="nav-link <?php echo e((request()->is('produks*')) ? 'active' : ''); ?>">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                   Daftar Produk
                  </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo e(url('produktokos')); ?>" class="nav-link <?php echo e((request()->is('produktokos*')) ? 'active' : ''); ?>">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                   Produk Toko
                  </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo e(url('stokproduk')); ?>" class="nav-link <?php echo e((request()->is('stokproduk*')) ? 'active' : ''); ?>">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                   Stok Produk
                  </p>
                </a>
              </li>
            </ul>
          </li>
          
          <li class="nav-item">
            <a href="<?php echo e(url('metodepembayaran')); ?>" class="nav-link <?php echo e((request()->is('metodepembayaran*')) ? 'active' : ''); ?>">
              <i class="nav-icon far fa fa-credit-card"></i>
              <p>
               Metode Pembayaran
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo e(url('pesanan')); ?>" class="nav-link <?php echo e((request()->is('pesanan*')) ? 'active' : ''); ?>">
              <i class="nav-icon far fa fa-shopping-basket"></i>
              <p>
               Pesanan
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo e(url('ppn')); ?>" class="nav-link <?php echo e((request()->is('ppn*')) ? 'active' : ''); ?>">
              <i class="nav-icon far fa fa-tag"></i>
              <p>
               Ppn
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo e(url('satuan')); ?>" class="nav-link <?php echo e((request()->is('satuan*')) ? 'active' : ''); ?>">
              <i class="nav-icon far fa fa-tree"></i>
              <p>
               Satuan
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo e(url('kotakmasuk')); ?>" class="nav-link <?php echo e((request()->is('kotakmasuk*')) ? 'active' : ''); ?>">
              <i class="nav-icon far fa fa-paper-plane"></i>
              <p>
               Kirim Pesan
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo e(url('karyawan')); ?>" class="nav-link <?php echo e((request()->is('karyawan*')) ? 'active' : ''); ?>">
              <i class="nav-icon far fa fa-user"></i>
              <p>
              User
              </p>
            </a>
          </li>
          <!-- <li class="nav-item">
            <a href="<?php echo e(url('pegawai')); ?>" class="nav-link <?php echo e((request()->is('pegawai*')) ? 'active' : ''); ?>">
              <i class="nav-icon far fa-user"></i>
              <p>
                Pegawai
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="<?php echo e(url('jabatan')); ?>" class="nav-link <?php echo e((request()->is('jabatan*')) ? 'active' : ''); ?>">
              <i class="nav-icon far fa-chart-bar"></i>
              <p>
                Jabatan
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="<?php echo e(url('kontrakkerja')); ?>" class="nav-link <?php echo e((request()->is('kontrakkerja*')) ? 'active' : ''); ?>">
              <i class="nav-icon far fa fa-book"></i>
              <p>
                Kontrak Kerja
              </p>
            </a>
          </li>
          <li class="nav-item <?php echo e((request()->is('kriteriapenilaian*')) || (request()->is('penilaian*')) ? 'menu-open' : ''); ?>">
            <a href="#" class="nav-link <?php echo e((request()->is('kriteriapenilaian*')) || (request()->is('penilaian*')) ? 'active' : ''); ?>">
              <i class="nav-icon fas fa-edit"></i>
              <p>
                Penilaian Karyawan
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo e(url('kriteriapenilaian')); ?>" class="nav-link <?php echo e((request()->is('kriteriapenilaian*')) ? 'active' : ''); ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>
                    Kriteria Penilaian
                  </p>
                </a>
              </li>
              <li class="nav-item">
              <a href="<?php echo e(url('penilaian')); ?>" class="nav-link <?php echo e((request()->is('penilaian*')) ? 'active' : ''); ?>">
                <i class="far fa-circle nav-icon"></i>
                <p>
                  Penilaian
                </p>
              </a>
            </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="<?php echo e(url('cuti')); ?>" class="nav-link <?php echo e((request()->is('cuti*')) ? 'active' : ''); ?>">
              <i class="nav-icon far fa fa-table"></i>
              <p>
                Cuti
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="<?php echo e(url('lokasi_perusahaan')); ?>" class="nav-link <?php echo e((request()->is('lokasi_perusahaan*')) ? 'active' : ''); ?>">
              <i class="nav-icon far fa fa-building"></i>
              <p>
                Lokasi Perusahaan
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="<?php echo e(url('absensi')); ?>" class="nav-link <?php echo e((request()->is('absensi*')) ? 'active' : ''); ?>">
              <i class="nav-icon far fa fa-tags"></i>
              <p>
                Absensi
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo e(url('resetpassword')); ?>" class="nav-link <?php echo e((request()->is('resetpassword*')) ? 'active' : ''); ?>">
              <i class="nav-icon fas fa-ellipsis-h"></i>
              <p>
                Reset Password
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo e(url('gantipassword')); ?>" class="nav-link <?php echo e((request()->is('gantipassword*')) ? 'active' : ''); ?>">
              <i class="nav-icon fas fa-sync-alt"></i>
              <p>
                Ganti Password
              </p>
            </a>
          </li> -->

        <?php endif; ?>

        <?php if(Session::get('role')=="Kasir"): ?>
          <li class="nav-item">
            <a href="<?php echo e(url('transaksi')); ?>" class="nav-link <?php echo e((request()->is('transaksi*')) ? 'active' : ''); ?>">
              <i class="nav-icon far fa fa-tachometer-alt"></i>
              <p>
                Transaksi
              </p>
            </a>
          </li>
        <?php endif; ?>

        <?php if(Session::get('role')=="Manager Operasional"): ?>
          <li class="nav-item">
            <a href="<?php echo e(url('client')); ?>" class="nav-link <?php echo e((request()->is('client*')) ? 'active' : ''); ?>">
              <i class="nav-icon far fa fa-building"></i>
              <p>
                Client
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo e(url('project')); ?>" class="nav-link <?php echo e((request()->is('project*')) ? 'active' : ''); ?>">
              <i class="nav-icon ion ion-outlet"></i>
              <p>
                Project
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo e(url('personil')); ?>" class="nav-link <?php echo e((request()->is('personil*')) ? 'active' : ''); ?>">
              <i class="nav-icon ion ion-android-contact"></i>
              <p>
                Personil
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo e(url('daerah-project')); ?>" class="nav-link <?php echo e((request()->is('daerah-project*')) ? 'active' : ''); ?>">
              <i class="nav-icon ion ion-navigate"></i>
              <p>
                Daerah Project
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="<?php echo e(url('daerah-personil')); ?>" class="nav-link <?php echo e((request()->is('daerah-personil*')) ? 'active' : ''); ?>">
              <i class="nav-icon ion ion-map"></i>
              <p>
                Daerah Personil
              </p>
            </a>
          </li>

          <li class="nav-item <?php echo e((request()->is('penjadwalan')) || (request()->is('informasi-jadwal')) || (request()->is('detail-pekerjaan')) ? 'menu-open' : ''); ?>">
            <a href="#" class="nav-link <?php echo e((request()->is('penjadwalan')) || (request()->is('informasi-jadwal')) || (request()->is('detail-pekerjaan')) ? 'active' : ''); ?>">
              <i class="nav-icon ion ion-clock"></i>
              <p>
                Penjadwalan
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo e(url('penjadwalan')); ?>" class="nav-link <?php echo e((request()->is('penjadwalan*')) ? 'active' : ''); ?>">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Personil
                  </p>
                </a>
              </li>
              
              <li class="nav-item">
                <a href="<?php echo e(url('informasi-jadwal')); ?>" class="nav-link <?php echo e((request()->is('informasi-jadwal*')) ? 'active' : ''); ?>">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Informasi
                  </p>
                </a>
              </li>

              <li class="nav-item">
                <a href="<?php echo e(url('detail-pekerjaan')); ?>" class="nav-link <?php echo e((request()->is('detail-pekerjaan*')) ? 'active' : ''); ?>">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Pekerjaan
                  </p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item <?php echo e((request()->is('timesheet')) || (request()->is('perhitungan-timesheet')) || (request()->is('laporan-film')) || (request()->is('daily-report')) || (request()->is('laporan-reshoot-produksi')) ? 'menu-open' : ''); ?>">
            <a href="#" class="nav-link <?php echo e((request()->is('barang')) || (request()->is('barang-masuk-keluar')) ? 'active' : ''); ?>">
              <i class="nav-icon fas fa-cubes"></i>
              <p>
                Timesheet
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo e(url('daily-report')); ?>" class="nav-link <?php echo e((request()->is('daily-report*')) ? 'active' : ''); ?>">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Daily Report 
                  </p>
                </a>
              </li>
              
              <li class="nav-item">
                <a href="<?php echo e(url('timesheet')); ?>" class="nav-link <?php echo e((request()->is('timesheet*')) ? 'active' : ''); ?>">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Laporan 
                  </p>
                </a>
              </li>

              <li class="nav-item">
                <a href="<?php echo e(url('perhitungan-timesheet')); ?>" class="nav-link <?php echo e((request()->is('perhitungan-timesheet*')) ? 'active' : ''); ?>">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Perhitungan 
                  </p>
                </a>
              </li>

              <li class="nav-item">
                <a href="<?php echo e(url('laporan-film')); ?>" class="nav-link <?php echo e((request()->is('laporan-film*')) ? 'active' : ''); ?>">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Film 
                  </p>
                </a>
              </li>

              <li class="nav-item">
                <a href="<?php echo e(url('laporan-reshoot-produksi')); ?>" class="nav-link <?php echo e((request()->is('laporan-reshoot-produksi*')) ? 'active' : ''); ?>">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Film Reshoot
                  </p>
                </a>
              </li>
              
              
            </ul>
          </li>
          <li class="nav-item">
            <a href="<?php echo e(url('isotop')); ?>" class="nav-link <?php echo e((request()->is('isotop*')) ? 'active' : ''); ?>">
              <i class="nav-icon far fa fa-camera"></i>
              <p>
                Isotop
              </p>
            </a>
          </li>
        <?php endif; ?>

        <?php if(Session::get('role')=="Keuangan"): ?>
          <li class="nav-item">
            <a href="<?php echo e(url('client')); ?>" class="nav-link <?php echo e((request()->is('client*')) ? 'active' : ''); ?>">
              <i class="nav-icon far fa fa-building"></i>
              <p>
                Client
              </p>
            </a>        
          </li>
          <li class="nav-item">
            <a href="<?php echo e(url('project')); ?>" class="nav-link <?php echo e((request()->is('project*')) ? 'active' : ''); ?>">
              <i class="nav-icon ion ion-outlet"></i>
              <p>
                Project
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo e(url('invoice')); ?>" class="nav-link <?php echo e((request()->is('invoice*')) ? 'active' : ''); ?>">
              <i class="nav-icon ion ion-cash"></i>
              <p>
                Invoice
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo e(url('deskripsi-item')); ?>" class="nav-link <?php echo e((request()->is('deskripsi-item*')) ? 'active' : ''); ?>">
              <i class="nav-icon far ion-android-list"></i>
              <p>
                Deskripsi Item
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo e(url('deskripsi-lainnya')); ?>" class="nav-link <?php echo e((request()->is('deskripsi-lainnya*')) ? 'active' : ''); ?>">
              <i class="nav-icon far ion-android-list"></i>
              <p>
                Deskripsi Lainnya
              </p>
            </a>
          </li>
          <li class="nav-item <?php echo e((request()->is('timesheet')) || (request()->is('perhitungan-timesheet')) || (request()->is('laporan-film')) || (request()->is('daily-report')) || (request()->is('laporan-reshoot-produksi')) ? 'menu-open' : ''); ?>">
            <a href="#" class="nav-link <?php echo e((request()->is('barang')) || (request()->is('barang-masuk-keluar')) ? 'active' : ''); ?>">
              <i class="nav-icon fas fa-cubes"></i>
              <p>
                Timesheet
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
            
              <li class="nav-item">
                <a href="<?php echo e(url('timesheet')); ?>" class="nav-link <?php echo e((request()->is('timesheet*')) ? 'active' : ''); ?>">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Laporan 
                  </p>
                </a>
              </li>
              
              <li class="nav-item">
                <a href="<?php echo e(url('daily-report')); ?>" class="nav-link <?php echo e((request()->is('daily-report*')) ? 'active' : ''); ?>">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Daily Report 
                  </p>
                </a>
              </li>

              <li class="nav-item">
                <a href="<?php echo e(url('perhitungan-timesheet')); ?>" class="nav-link <?php echo e((request()->is('perhitungan-timesheet*')) ? 'active' : ''); ?>">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Perhitungan 
                  </p>
                </a>
              </li>

              <li class="nav-item">
                <a href="<?php echo e(url('laporan-film')); ?>" class="nav-link <?php echo e((request()->is('laporan-film*')) ? 'active' : ''); ?>">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Film 
                  </p>
                </a>
              </li>

              <li class="nav-item">
                <a href="<?php echo e(url('laporan-reshoot-produksi')); ?>" class="nav-link <?php echo e((request()->is('laporan-reshoot-produksi*')) ? 'active' : ''); ?>">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Film Reshoot
                  </p>
                </a>
              </li>
              
              
              
            </ul>
          </li>
          <li class="nav-item">
            <a href="<?php echo e(url('isotop')); ?>" class="nav-link <?php echo e((request()->is('isotop*')) ? 'active' : ''); ?>">
              <i class="nav-icon far fa fa-camera"></i>
              <p>
                Isotop
              </p>
            </a>
          </li>
          
        <?php endif; ?>
        
        <?php if(Session::get('role')!="Gudang"): ?>
          <li class="nav-item">
            <a href="<?php echo e(url('tracking')); ?>" class="nav-link <?php echo e((request()->is('tracking*')) ? 'active' : ''); ?>">
              <i class="nav-icon ion ion-fork-repo"></i>
              <p>
                Tracking Project
              </p>
            </a>
          </li>
        <?php endif; ?>

        <?php if(Session::get('role')=="Admin"): ?>
          

          <li class="nav-item">
            <a href="<?php echo e(url('karyawan')); ?>" class="nav-link <?php echo e((request()->is('karyawan*')) ? 'active' : ''); ?>">
              <i class="nav-icon far fa fa-user"></i>
              <p>
                Karyawan
              </p>
            </a>
          </li>

        <?php endif; ?>

        <?php if(Session::get('role')=="Gudang" || Session::get('role')=="Manager Operasional"): ?>
        <li class="nav-item <?php echo e((request()->is('barang')) || (request()->is('kategori-barang')) || (request()->is('barang-masuk-keluar')) ? 'menu-open' : ''); ?>">
            <a href="#" class="nav-link <?php echo e((request()->is('barang')) || (request()->is('barang-masuk-keluar')) ? 'active' : ''); ?>">
              <i class="nav-icon fas fa-cubes"></i>
              <p>
                Barang
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <?php if(Session::get('role')=="Gudang"): ?>
              <li class="nav-item">
                <a href="<?php echo e(url('kategori-barang')); ?>" class="nav-link <?php echo e((request()->is('kategori-barang')) ? 'active' : ''); ?>">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Kategori Barang
                  </p>
                </a>
              </li>
              <?php endif; ?>
              <?php if(Session::get('role')=="Gudang" || Session::get('role')=="Manager Operasional"): ?>
              <li class="nav-item">
                <a href="<?php echo e(url('barang')); ?>" class="nav-link <?php echo e((request()->is('barang')) ? 'active' : ''); ?>">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Daftar Barang
                  </p>
                </a>
              </li>
              <?php endif; ?>
              <?php if(Session::get('role')=="Gudang"): ?>
              <li class="nav-item">
                <a href="<?php echo e(url('personil')); ?>" class="nav-link <?php echo e((request()->is('personil*')) ? 'active' : ''); ?>">
                  <i class="nav-icon ion ion-android-contact"></i>
                  <p>
                    Personil
                  </p>
                </a>
              </li>  
              <li class="nav-item">
                <a href="<?php echo e(url('barang-masuk-keluar')); ?>" class="nav-link <?php echo e((request()->is('barang-masuk-keluar')) ? 'active' : ''); ?>">
                  <i class="nav-icon far fa fa-circle"></i>
                  <p>
                    Barang Masuk/Keluar
                  </p>
                </a>
              </li>
              <?php endif; ?>
              
            </ul>
          </li>
        <?php endif; ?>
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
</aside><?php /**PATH /Applications/MAMP/htdocs/terra12/resources/views/layouts/sidebar.blade.php ENDPATH**/ ?>