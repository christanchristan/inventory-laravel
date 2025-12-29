<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>Inventory Management System</title>

  <!-- Fonts -->
 <link rel="shortcut icon" type="image/jpg" href="{{asset('dist/img/inventoryUoG.png')}}"/>

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="{{asset('plugins/overlayScrollbars/css/OverlayScrollbars.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('dist/css/adminlte.min.css')}}">
    <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="{{asset('plugins/stylecss.css')}}">
  <script src = "{{asset('dist/js/jqueryajax.min.js')}}"></script></head>
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-dark">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <h4 class="text-center text-white"> የጎንደር ዩኒቨርሲቲ ንብረት ክፍል አስተዳደር</h4>
      </li>
    </ul>

    <!-- Right navbar links -->
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-1 pb-1 mb-2 d-flex">
        <div class="image">
          <img src="{{asset(Auth::user()->profile_photo_path)}}" class="rounded-circle" alt=""  width="304" height="236">
        </div>
        <div class="info">
          <p class="d-block text-white">{{Auth::user()->name}} {{Auth::user()->lastname}}</p>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="ፈልግ" aria-label="Search">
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
          <li class="nav-item">
            <a href="{{url('/')}}" class="nav-link">
            <i class="fas fa-warehouse"></i>
              <p>ዳሽቦርድ</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
            <i class="fas fa-layer-group"></i>
              <p class="text"> ምድቦች
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
              <a href="{{url('/categories')}}" class="nav-link">
              <i class="fas fa-wallet"></i>
              <p class="text"> ሁሉም ምድቦች</p>
            </a>
              </li>
              <li class="nav-item">
                <a href="{{url('/add/category')}}" class="nav-link">
                <i class="fas fa-plus-square"></i>
                  <p class="text"> ምድቦች አክል</p>
                  </a>
              </li>
            </ul>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="fas fa-sitemap"></i>
              <p> ገቢ ዕቃዎች</p>
              <i class="right fas fa-angle-left"></i>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
              <a href="{{url('register/items')}}" class="nav-link">
              <i class="fas fa-wallet"></i>
              <p> ሁሉም ዕቃዎች</p>
            </a>
              </li>
              <li class="nav-item">
              <a href="{{url('/item')}}" class="nav-link">
              <i class="fas fa-plus-square"></i>
              <p>ዕቃዎችን አክል</p>
               </a>
              </li>
            </ul>
          </li>

          <li class="nav-item">
            <a href="{{url('/entryreport')}}" class="nav-link">
              <i class="fas fa-chart-area"></i>
              <p> ሪፖርት</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ url('/profile/show/'.Auth::user()->id) }}" class="nav-link">
             <i class="fas fa-id-card"></i> <p>ፕሮፋይል</p>
            </a>
          </li>
          <li class="nav-item">
              <form method="POST" action="{{ route('logout') }}">
                    @csrf
                <a href="{{ route('logout') }}"
                          onclick="event.preventDefault();
                                this.closest('form').submit();" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i><p> ዘግተው ይውጡ</p>
                </a>
              </form>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
  <!-- /.content-wrapper -->
  <div class="content-wrapper">
 @yield("content")

  <!-- Main Footer -->
  <footer class="main-footer">
    <strong>Copyright &copy;2025 UoG Inventory Management System.</strong>
    Walia Digital Solution .
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
<!-- Bootstrap -->
<script src="{{asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- overlayScrollbars -->
<script src="{{asset('plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{asset('dist/js/adminlte.js')}}"></script>

<!-- PAGE PLUGINS -->
<!-- jQuery Mapael -->
<script src="{{asset('plugins/jquery-mousewheel/jquery.mousewheel.js')}}"></script>
<script src="{{asset('plugins/raphael/raphael.min.js')}}"></script>
<script src="{{asset('plugins/jquery-mapael/jquery.mapael.min.js')}}"></script>
<script src="{{asset('plugins/jquery-mapael/maps/usa_states.min.js')}}"></script>
<!-- ChartJS -->
<script src="{{asset('plugins/chart.js/Chart.min.js')}}"></script>

<!-- AdminLTE for demo purposes -->
<script src="{{asset('dist/js/demo.js')}}"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="{{asset('dist/js/pages/dashboard2.js')}}"></script>
<script src="{{asset('dist/js/canvasjs.min.js')}}"> </script>
<script src="{{asset('dist/js/webcam.min.js')}}"> </script>
</body>
</html>