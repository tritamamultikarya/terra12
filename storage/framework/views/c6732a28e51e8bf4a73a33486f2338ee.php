<?php
  $domain = str_replace('/index.php', '', Request::root());
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title>APP TERRA SAMUDRA ENG</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo e($domain); ?>/public/plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="<?php echo e($domain); ?>/public/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="<?php echo e($domain); ?>/public/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="<?php echo e($domain); ?>/public/plugins/jqvmap/jqvmap.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="<?php echo e($domain); ?>/public/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="<?php echo e($domain); ?>/public/plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="<?php echo e($domain); ?>/public/plugins/summernote/summernote-bs4.min.css">

  <link rel="stylesheet" href="<?php echo e($domain); ?>/public/plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="<?php echo e($domain); ?>/public/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">

  <!-- daterange picker -->
  <link rel="stylesheet" href="<?php echo e($domain); ?>/public/plugins/daterangepicker/daterangepicker.css">
  
  <!-- DataTables -->
  <link rel="stylesheet" href="<?php echo e($domain); ?>/public/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="<?php echo e($domain); ?>/public/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="<?php echo e($domain); ?>/public/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo e($domain); ?>/public/dist/css/adminlte.min.css">

  <!-- jQuery -->
  <script src="<?php echo e($domain); ?>/public/plugins/jquery/jquery.min.js"></script>
  <!-- jQuery UI 1.11.4 -->
  <script src="<?php echo e($domain); ?>/public/plugins/jquery-ui/jquery-ui.min.js"></script>

  <script src="<?php echo e($domain); ?>/public/plugins/select2/js/select2.full.min.js"></script>

  <!-- date-range-picker -->
  <script src="<?php echo e($domain); ?>/public/plugins/daterangepicker/daterangepicker.js"></script>

  <!-- DataTables  & Plugins -->
  <script src="<?php echo e($domain); ?>/public/plugins/datatables/jquery.dataTables.min.js"></script>
  <script src="<?php echo e($domain); ?>/public/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
  <script src="<?php echo e($domain); ?>/public/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
  <script src="<?php echo e($domain); ?>/public/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
  <script src="<?php echo e($domain); ?>/public/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
  <script src="<?php echo e($domain); ?>/public/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
  <script src="<?php echo e($domain); ?>/public/plugins/jszip/jszip.min.js"></script>
  <script src="<?php echo e($domain); ?>/public/plugins/pdfmake/pdfmake.min.js"></script>
  <script src="<?php echo e($domain); ?>/public/plugins/pdfmake/vfs_fonts.js"></script>
  <script src="<?php echo e($domain); ?>/public/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
  <script src="<?php echo e($domain); ?>/public/plugins/datatables-buttons/js/buttons.print.min.js"></script>
  <script src="<?php echo e($domain); ?>/public/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
  <script src="<?php echo e($domain); ?>/public/alert/alert.js"></script>

  <link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>

  <script src="https://unpkg.com/html5-qrcode"></script>

  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

  <style>
    /* [class*=sidebar-dark-] {
      background-color: #ffe6e6;
    } */

    .form-control-sidebar {
      background-color: #fff5f5 !important;
      border: 1px solid #9a0000 !important;
      /* color: #fff !important; */
    }

    [class*=sidebar-dark-] .sidebar a {
      color: #fff;
    }

    [class*=sidebar-dark] .btn-sidebar, [class*=sidebar-dark] .form-control-sidebar {
      background-color: #9a0000;
      border: 1px solid #9a0000;
      color: #fff;
    }

    .content-wrapper {
      background-color: #fff5f5;
    }

    .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link.active, .sidebar-light-primary .nav-sidebar>.nav-item>.nav-link.active {
      background-color: #9a0000;
      color: #fff;
    }

    [class*=sidebar-dark-] .nav-treeview>.nav-item>.nav-link {
      color: #ffffff;
    }

    .nav-treeview {
      margin-left: 10px;
    }



    .jumbotron {
      background: #6b7381;
      color: #bdc1c8;
    }
    .jumbotron h1 {
      color: #fff;
    }
    .example {
      margin: 4rem auto;
    }
    .example > .row {
      margin-top: 2rem;
      height: 5rem;
      vertical-align: middle;
      text-align: center;
      border: 1px solid rgba(189, 193, 200, 0.5);
    }
    .example > .row:first-of-type {
      border: none;
      height: auto;
      text-align: left;
    }
    .example h3 {
      font-weight: 400;
    }
    .example h3 > small {
      font-weight: 200;
      font-size: 0.75em;
      color: #939aa5;
    }
    .example h6 {
      font-weight: 700;
      font-size: 0.65rem;
      letter-spacing: 3.32px;
      text-transform: uppercase;
      color: #bdc1c8;
      margin: 0;
      line-height: 5rem;
    }
    .example .btn-toggle {
      top: 50%;
      transform: translateY(-50%);
    }
    .btn-toggle {
      margin: 0 4rem;
      padding: 0;
      position: relative;
      border: none;
      height: 1.5rem;
      width: 3rem;
      border-radius: 1.5rem;
      color: #6b7381;
      background: #bdc1c8;
    }
    .btn-toggle:focus,
    .btn-toggle.focus,
    .btn-toggle:focus.active,
    .btn-toggle.focus.active {
      outline: none;
    }
    .btn-toggle:before,
    .btn-toggle:after {
      line-height: 1.5rem;
      width: 4rem;
      text-align: center;
      font-weight: 600;
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 2px;
      position: absolute;
      bottom: 0;
      transition: opacity 0.25s;
    }
    .btn-toggle:before {
      content: "Off";
      left: -4rem;
    }
    .btn-toggle:after {
      content: "On";
      right: -4rem;
      opacity: 0.5;
    }
    .btn-toggle > .handle {
      position: absolute;
      top: 0.1875rem;
      left: 0.1875rem;
      width: 1.125rem;
      height: 1.125rem;
      border-radius: 1.125rem;
      background: #fff;
      transition: left 0.25s;
    }
    .btn-toggle.active {
      transition: background-color 0.25s;
    }
    .btn-toggle.active > .handle {
      left: 1.6875rem;
      transition: left 0.25s;
    }
    .btn-toggle.active:before {
      opacity: 0.5;
    }
    .btn-toggle.active:after {
      opacity: 1;
    }
    .btn-toggle.btn-sm:before,
    .btn-toggle.btn-sm:after {
      line-height: -0.5rem;
      color: #fff;
      letter-spacing: 0.75px;
      left: 0.4125rem;
      width: 2.325rem;
    }
    .btn-toggle.btn-sm:before {
      text-align: right;
    }
    .btn-toggle.btn-sm:after {
      text-align: left;
      opacity: 0;
    }
    .btn-toggle.btn-sm.active:before {
      opacity: 0;
    }
    .btn-toggle.btn-sm.active:after {
      opacity: 1;
    }
    .btn-toggle.btn-xs:before,
    .btn-toggle.btn-xs:after {
      display: none;
    }
    .btn-toggle:before,
    .btn-toggle:after {
      color: #6b7381;
    }
    .btn-toggle.active {
      background-color: #29b5a8;
    }
    .btn-toggle.btn-lg {
      margin: 0 5rem;
      padding: 0;
      position: relative;
      border: none;
      height: 2.5rem;
      width: 5rem;
      border-radius: 2.5rem;
    }
    .btn-toggle.btn-lg:focus,
    .btn-toggle.btn-lg.focus,
    .btn-toggle.btn-lg:focus.active,
    .btn-toggle.btn-lg.focus.active {
      outline: none;
    }
    .btn-toggle.btn-lg:before,
    .btn-toggle.btn-lg:after {
      line-height: 2.5rem;
      width: 5rem;
      text-align: center;
      font-weight: 600;
      font-size: 1rem;
      text-transform: uppercase;
      letter-spacing: 2px;
      position: absolute;
      bottom: 0;
      transition: opacity 0.25s;
    }
    .btn-toggle.btn-lg:before {
      content: "Off";
      left: -5rem;
    }
    .btn-toggle.btn-lg:after {
      content: "On";
      right: -5rem;
      opacity: 0.5;
    }
    .btn-toggle.btn-lg > .handle {
      position: absolute;
      top: 0.3125rem;
      left: 0.3125rem;
      width: 1.875rem;
      height: 1.875rem;
      border-radius: 1.875rem;
      background: #fff;
      transition: left 0.25s;
    }
    .btn-toggle.btn-lg.active {
      transition: background-color 0.25s;
    }
    .btn-toggle.btn-lg.active > .handle {
      left: 2.8125rem;
      transition: left 0.25s;
    }
    .btn-toggle.btn-lg.active:before {
      opacity: 0.5;
    }
    .btn-toggle.btn-lg.active:after {
      opacity: 1;
    }
    .btn-toggle.btn-lg.btn-sm:before,
    .btn-toggle.btn-lg.btn-sm:after {
      line-height: 0.5rem;
      color: #fff;
      letter-spacing: 0.75px;
      left: 0.6875rem;
      width: 3.875rem;
    }
    .btn-toggle.btn-lg.btn-sm:before {
      text-align: right;
    }
    .btn-toggle.btn-lg.btn-sm:after {
      text-align: left;
      opacity: 0;
    }
    .btn-toggle.btn-lg.btn-sm.active:before {
      opacity: 0;
    }
    .btn-toggle.btn-lg.btn-sm.active:after {
      opacity: 1;
    }
    .btn-toggle.btn-lg.btn-xs:before,
    .btn-toggle.btn-lg.btn-xs:after {
      display: none;
    }
    .btn-toggle.btn-sm {
      margin: 0 0.5rem;
      padding: 0;
      position: relative;
      border: none;
      height: 1.5rem;
      width: 3rem;
      border-radius: 1.5rem;
    }
    .btn-toggle.btn-sm:focus,
    .btn-toggle.btn-sm.focus,
    .btn-toggle.btn-sm:focus.active,
    .btn-toggle.btn-sm.focus.active {
      outline: none;
    }
    .btn-toggle.btn-sm:before,
    .btn-toggle.btn-sm:after {
      line-height: 1.5rem;
      width: 0.5rem;
      text-align: center;
      font-weight: 600;
      font-size: 0.55rem;
      text-transform: uppercase;
      letter-spacing: 2px;
      position: absolute;
      bottom: 0;
      transition: opacity 0.25s;
    }
    .btn-toggle.btn-sm:before {
      content: "Off";
      left: -0.5rem;
    }
    .btn-toggle.btn-sm:after {
      content: "On";
      right: -0.5rem;
      opacity: 0.5;
    }
    .btn-toggle.btn-sm > .handle {
      position: absolute;
      top: 0.1875rem;
      left: 0.1875rem;
      width: 1.125rem;
      height: 1.125rem;
      border-radius: 1.125rem;
      background: #fff;
      transition: left 0.25s;
    }
    .btn-toggle.btn-sm.active {
      transition: background-color 0.25s;
    }
    .btn-toggle.btn-sm.active > .handle {
      left: 1.6875rem;
      transition: left 0.25s;
    }
    .btn-toggle.btn-sm.active:before {
      opacity: 0.5;
    }
    .btn-toggle.btn-sm.active:after {
      opacity: 1;
    }
    .btn-toggle.btn-sm.btn-sm:before,
    .btn-toggle.btn-sm.btn-sm:after {
      line-height: -0.5rem;
      color: #fff;
      letter-spacing: 0.75px;
      left: 0.4125rem;
      width: 2.325rem;
    }
    .btn-toggle.btn-sm.btn-sm:before {
      text-align: right;
    }
    .btn-toggle.btn-sm.btn-sm:after {
      text-align: left;
      opacity: 0;
    }
    .btn-toggle.btn-sm.btn-sm.active:before {
      opacity: 0;
    }
    .btn-toggle.btn-sm.btn-sm.active:after {
      opacity: 1;
    }
    .btn-toggle.btn-sm.btn-xs:before,
    .btn-toggle.btn-sm.btn-xs:after {
      display: none;
    }
    .btn-toggle.btn-xs {
      margin: 0 0;
      padding: 0;
      position: relative;
      border: none;
      height: 1rem;
      width: 2rem;
      border-radius: 1rem;
    }
    .btn-toggle.btn-xs:focus,
    .btn-toggle.btn-xs.focus,
    .btn-toggle.btn-xs:focus.active,
    .btn-toggle.btn-xs.focus.active {
      outline: none;
    }
    .btn-toggle.btn-xs:before,
    .btn-toggle.btn-xs:after {
      line-height: 1rem;
      width: 0;
      text-align: center;
      font-weight: 600;
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 2px;
      position: absolute;
      bottom: 0;
      transition: opacity 0.25s;
    }
    .btn-toggle.btn-xs:before {
      content: "Off";
      left: 0;
    }
    .btn-toggle.btn-xs:after {
      content: "On";
      right: 0;
      opacity: 0.5;
    }
    .btn-toggle.btn-xs > .handle {
      position: absolute;
      top: 0.125rem;
      left: 0.125rem;
      width: 0.75rem;
      height: 0.75rem;
      border-radius: 0.75rem;
      background: #fff;
      transition: left 0.25s;
    }
    .btn-toggle.btn-xs.active {
      transition: background-color 0.25s;
    }
    .btn-toggle.btn-xs.active > .handle {
      left: 1.125rem;
      transition: left 0.25s;
    }
    .btn-toggle.btn-xs.active:before {
      opacity: 0.5;
    }
    .btn-toggle.btn-xs.active:after {
      opacity: 1;
    }
    .btn-toggle.btn-xs.btn-sm:before,
    .btn-toggle.btn-xs.btn-sm:after {
      line-height: -1rem;
      color: #fff;
      letter-spacing: 0.75px;
      left: 0.275rem;
      width: 1.55rem;
    }
    .btn-toggle.btn-xs.btn-sm:before {
      text-align: right;
    }
    .btn-toggle.btn-xs.btn-sm:after {
      text-align: left;
      opacity: 0;
    }
    .btn-toggle.btn-xs.btn-sm.active:before {
      opacity: 0;
    }
    .btn-toggle.btn-xs.btn-sm.active:after {
      opacity: 1;
    }
    .btn-toggle.btn-xs.btn-xs:before,
    .btn-toggle.btn-xs.btn-xs:after {
      display: none;
    }
    .btn-toggle.btn-secondary {
      color: #6b7381;
      background: #bdc1c8;
    }
    .btn-toggle.btn-secondary:before,
    .btn-toggle.btn-secondary:after {
      color: #6b7381;
    }
    .btn-toggle.btn-secondary.active {
      background-color: #ff8300;
    }

  </style>

  <script>
    var tabeldetailproject;
    var tableproject;
    var tablefilm;
    var nitem=0;
    var nsubitem=0;
    var jumlahpekerjaan=0;
  </script>
  
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <label class="animation__shake h2 text-danger">TERRA SAMUDRA</label>
    
  </div>

  <?php echo $__env->make('layouts.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <section class="content">
        <?php echo $__env->yieldContent('content'); ?>
    </section>
  </div>

  <?php echo $__env->make('layouts.modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>  

  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <strong>Copyright &copy; 2023 TERRA SAMUDRA ENG.</strong>
    
    <div class="float-right d-none d-sm-inline-block">
      
    </div>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="<?php echo e($domain); ?>/public/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="<?php echo e($domain); ?>/public/plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="<?php echo e($domain); ?>/public/plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="<?php echo e($domain); ?>/public/plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="<?php echo e($domain); ?>/public/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="<?php echo e($domain); ?>/public/plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="<?php echo e($domain); ?>/public/plugins/moment/moment.min.js"></script>
<script src="<?php echo e($domain); ?>/public/plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="<?php echo e($domain); ?>/public/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="<?php echo e($domain); ?>/public/plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="<?php echo e($domain); ?>/public/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo e($domain); ?>/public/dist/js/adminlte.js"></script>
<!-- AdminLTE for demo purposes -->
<!-- <script src="public/dist/js/demo.js"></script> -->
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="<?php echo e($domain); ?>/public/dist/js/pages/dashboard.js"></script>
</body>
</html>

<?php /**PATH /Applications/MAMP/htdocs/terra12/resources/views/layouts/content.blade.php ENDPATH**/ ?>