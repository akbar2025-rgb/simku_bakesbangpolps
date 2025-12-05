<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Manajemen - Sistem Informasi Keuangan</title>

  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="../assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/bower_components/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="../assets/bower_components/Ionicons/css/ionicons.min.css">
  <link rel="stylesheet" href="../assets/dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="../assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
  <link rel="stylesheet" href="../assets/dist/css/skins/_all-skins.min.css">
  <link rel="stylesheet" href="../assets/bower_components/morris.js/morris.css">
  <link rel="stylesheet" href="../assets/bower_components/jvectormap/jquery-jvectormap.css">
  <link rel="stylesheet" href="../assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
  <link rel="stylesheet" href="../assets/bower_components/bootstrap-daterangepicker/daterangepicker.css">
  <link rel="stylesheet" href="../assets/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

  <?php
  include '../koneksi.php';
  session_start();
  if ($_SESSION['status'] != "manajemen_logedin") {
    header("location:../index.php?alert=belum_login");
  }
  ?>

    <style>
    /* === PENGATURAN WARNA GLOBAL === */
    :root {
      --warna-utama: #800000;      /* Merah Hati */
      --warna-gelap: #660000;      /* Merah Hati Tua */
      --warna-sangat-gelap: #500000; /* Merah Hati Sangat Tua */
      --warna-ungu: #8e44ad;       /* Ungu Wisteria */
      --warna-ungu-terang: #9b59b6; /* Ungu Amethyst */
      --warna-hijau-muda: #D5F5E3;  /* Hijau Mint Lembut */
    }

    /* === FORCE OVERRIDE SEMUA WARNA BIRU ADMINLTE === */

    /* Override untuk semua elemen treeview - prioritas tertinggi */
    .skin-blue .main-sidebar .sidebar .sidebar-menu .treeview > a,
    .skin-blue .main-sidebar .sidebar .sidebar-menu .treeview:not(.menu-open) > a {
      background-color: transparent !important;
      color: #fff !important;
      border-left: none !important;
    }

    /* Override hover untuk treeview tertutup */
    .skin-blue .main-sidebar .sidebar .sidebar-menu .treeview:not(.menu-open):hover > a,
    .skin-blue .main-sidebar .sidebar .sidebar-menu .treeview:not(.menu-open) > a:hover {
      background-color: var(--warna-sangat-gelap) !important;
      color: #fff !important;
      border-left: none !important;
    }

    /* Override untuk treeview yang sedang terbuka */
    .skin-blue .main-sidebar .sidebar .sidebar-menu .treeview.menu-open > a {
      background-color: var(--warna-sangat-gelap) !important;
      color: #fff !important;
      border-left: none !important;
    }

    /* Override container treeview-menu */
    .skin-blue .main-sidebar .sidebar .sidebar-menu .treeview.menu-open > .treeview-menu {
      background-color: var(--warna-gelap) !important;
      border: none !important;
    }

    /* Override semua submenu dalam treeview */
    .skin-blue .main-sidebar .sidebar .sidebar-menu .treeview-menu > li > a {
      background-color: var(--warna-gelap) !important;
      color: #ddd !important;
      border-left: none !important;
      border-right: none !important;
      border-top: none !important;
      border-bottom: none !important;
    }

    /* Override hover submenu */
    .skin-blue .main-sidebar .sidebar .sidebar-menu .treeview-menu > li:hover > a,
    .skin-blue .main-sidebar .sidebar .sidebar-menu .treeview-menu > li > a:hover {
      background-color: var(--warna-sangat-gelap) !important;
      color: #fff !important;
      border-left: none !important;
      border-right: none !important;
      border-top: none !important;
      border-bottom: none !important;
    }

    /* Override active submenu */
    .skin-blue .main-sidebar .sidebar .sidebar-menu .treeview-menu > li.active > a {
      background-color: var(--warna-utama) !important;
      color: #fff !important;
      border-left: 3px solid #fff !important;
      border-right: none !important;
      border-top: none !important;
      border-bottom: none !important;
    }

    /* Force override untuk menghilangkan background pada li */
    .skin-blue .main-sidebar .sidebar .sidebar-menu .treeview-menu > li {
      background: none !important;
    }

    .skin-blue .main-sidebar .sidebar .sidebar-menu .treeview-menu > li:hover {
      background: none !important;
    }

    /* ULTIMATE FORCE - Override untuk semua state treeview */
    .skin-blue .sidebar-menu > li.treeview > a {
      background-color: transparent !important;
      color: #b8c7ce !important;
    }

    /* Override hover untuk treeview */
    .skin-blue .sidebar-menu > li.treeview > a:hover,
    .skin-blue .sidebar-menu > li.treeview:hover > a {
      background-color: var(--warna-sangat-gelap) !important;
      color: #fff !important;
    }

    /* Override active untuk treeview */
    .skin-blue .sidebar-menu > li.treeview.active > a {
      background-color: var(--warna-sangat-gelap) !important;
      color: #fff !important;
    }

    /* KHUSUS untuk .menu-open - baik ketika buka maupun tutup */
    .skin-blue .sidebar-menu > li.treeview.menu-open > a {
      background-color: var(--warna-sangat-gelap) !important;
      color: #fff !important;
    }

    /* Perbaikan untuk treeview ke-5 (DATA PENGGUNA) - pastikan warnanya putih ketika hover/active */
    .skin-blue .sidebar-menu > li.treeview:nth-of-type(5) > a:hover,
    .skin-blue .sidebar-menu > li.treeview:nth-of-type(5).menu-open > a,
    .skin-blue .sidebar-menu > li.treeview:nth-of-type(5).active > a {
      background-color: var(--warna-sangat-gelap) !important;
      color: #fff !important;
    }

    /* Untuk normal state, biarkan warna default sidebar */
    .skin-blue .sidebar-menu > li.treeview:nth-of-type(5) > a {
      background-color: transparent !important;
      color: #b8c7ce !important;
    }

    /* Force override ketika menu-open tapi sedang closing */
    .skin-blue .sidebar-menu > li.treeview.menu-open:not(:hover) > a {
      background-color: var(--warna-sangat-gelap) !important;
      color: #fff !important;
    }

    /* Override untuk transisi closing */
    .skin-blue .sidebar-menu > li.treeview.menu-open .treeview-menu {
      background-color: var(--warna-gelap) !important;
    }

    /* Force override dengan timing yang berbeda */
    .skin-blue .sidebar-menu li.treeview.menu-open > a,
    .skin-blue .sidebar-menu li.treeview.menu-open > a:not(:hover),
    .skin-blue .sidebar-menu li.treeview.menu-open > a:focus {
      background-color: var(--warna-sangat-gelap) !important;
      color: #fff !important;
      transition: none !important;
    }

    /* Khusus untuk link dengan href tertentu */
    .skin-blue .sidebar-menu .treeview-menu > li > a[href*="hutang.php"]:hover,
    .skin-blue .sidebar-menu .treeview-menu > li > a[href*="piutang.php"]:hover,
    .skin-blue .sidebar-menu .treeview-menu > li > a[href*="transaksi_bsi.php"]:hover,
    .skin-blue .sidebar-menu .treeview-menu > li > a[href*="transaksi_bca.php"]:hover,
    .skin-blue .sidebar-menu .treeview-menu > li > a[href*="transaksi_cash.php"]:hover,
    .skin-blue .sidebar-menu .treeview-menu > li > a[href*="user.php"]:hover,
    .skin-blue .sidebar-menu .treeview-menu > li > a[href*="user_tambah.php"]:hover {
      background-color: var(--warna-utama) !important;
      color: #fff !important;
      border-left: 2px solid #fff !important;
    }

    /* === KUSTOMISASI KOTAK UNGU (SELURUH PEMASUKAN & PENGELUARAN) === */
    /* Ini menargetkan kotak ke-5 (Pemasukan) dan ke-6 (Pengeluaran) */
    .row > .col-lg-3:nth-child(4) .small-box,
    .row > .col-lg-3:nth-child(8) .small-box {
        background: linear-gradient(45deg, var(--warna-ungu), var(--warna-ungu-terang)) !important;
    }

    /* === HEADER & NAVBAR === */
    .skin-blue .main-header .navbar,
    .skin-blue .main-header .logo {
      background-color: var(--warna-utama) !important;
    }
    .skin-blue .main-header .logo:hover,
    .skin-blue .main-header .navbar .sidebar-toggle:hover {
      background-color: var(--warna-gelap) !important;
    }
    
    /* === SIDEBAR === */
    .skin-blue .main-sidebar,
    .skin-blue .wrapper {
        background-color: var(--warna-gelap) !important;
    }
    .sidebar-menu > li.header {
        color: #ddd !important;
        background: var(--warna-utama) !important;
    }
    .sidebar-menu > li > a {
        color: #fff !important;
    }
    .sidebar-menu > li:hover > a,
    .sidebar-menu > li.active > a {
        color: #fff !important;
        background: var(--warna-sangat-gelap) !important;
    }
    .sidebar-menu .treeview-menu > li > a {
        color: #ddd !important;
    }
    .sidebar-menu .treeview-menu > li.active > a,
    .sidebar-menu .treeview-menu > li > a:hover {
        color: #fff !important;
        background: var(--warna-sangat-gelap) !important;
    }
    
    /* === KONTEN HALAMAN (TOMBOL, BOX, TABEL) === */
    .box.box-info {
        border-top-color: var(--warna-utama) !important;
    }
    .btn-info, .btn-primary {
        background-color: var(--warna-utama) !important;
        border-color: var(--warna-gelap) !important;
    }
    .btn-info:hover, .btn-primary:hover {
        background-color: var(--warna-gelap) !important;
    }
    .pagination > .active > a, 
    .pagination > .active > a:hover {
        background-color: var(--warna-utama) !important;
        border-color: var(--warna-utama) !important;
    }
    .nav-tabs-custom > .nav-tabs > li.active {
        border-top-color: var(--warna-utama) !important;
    }

    /* === LATAR BELAKANG KONTEN UTAMA === */
    .content-wrapper {
        background-color: #FDF2F2 !important; /* Warna dasar jika gradasi tidak didukung */
        background: linear-gradient(180deg, #FDF2F2, #FADADD) !important; /* Gradasi Merah Muda Lembut */
    }
    .box {
        box-shadow: 0 4px 8px rgba(0,0,0,0.05); /* Menambah bayangan agar box terlihat 'mengambang' */
    }

    /* === KUSTOMISASI DATEPICKER (KALENDER) === */
    .datepicker-days .table-condensed th.prev:hover,
    .datepicker-days .table-condensed th.datepicker-switch:hover,
    .datepicker-days .table-condensed th.next:hover,
    .datepicker-days .table-condensed td.day:hover,
    .datepicker span:hover {
        background: var(--warna-hijau-muda) !important;
        color: #333 !important;
        border-radius: 4px;
    }
    .datepicker table tr td.active,
    .datepicker table tr td.active:hover,
    .datepicker table tr td.active.disabled,
    .datepicker table tr td.active.disabled:hover {
        background-color: var(--warna-utama) !important;
        background-image: none;
        color: #fff !important;
    }
  </style>
</head>

<body class="hold-transition skin-blue sidebar-mini">

  <style>
    #table-datatable {
      width: 100% !important;
    }

    #table-datatable .sorting_disabled {
      border: 1px solid #f4f4f4;
    }
  </style>
  <div class="wrapper">

    <header class="main-header">
      <a href="index.php" class="logo">
        <span class="logo-mini"><b><i class="fa fa-money"></i></b> </span>
        <span class="logo-lg"><b>SIMKU</b></span>
      </a>
      <nav class="navbar navbar-static-top">
        <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
          <span class="sr-only">Toggle navigation</span>
        </a>

        <div class="navbar-custom-menu">
          <ul class="nav navbar-nav">

            <li class="dropdown user user-menu">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <?php
                $id_user = $_SESSION['id'];
                $profil = mysqli_query($koneksi, "select * from user where user_id='$id_user'");
                $profil = mysqli_fetch_assoc($profil);
                if ($profil['user_foto'] == "") {
                ?>
                  <img src="../gambar/sistem/user.png" class="user-image">
                <?php } else { ?>
                  <img src="../gambar/user/<?php echo $profil['user_foto'] ?>" class="user-image">
                <?php } ?>
                <span class="hidden-xs"><?php echo $_SESSION['nama']; ?> - <?php echo $_SESSION['level']; ?></span>
              </a>
            </li>
            <li>
              <a href="logout.php" onclick="return confirm('Apakah Anda yakin untuk logout?')"><i class="fa fa-sign-out"></i> LOGOUT</a>
            </li>
          </ul>
        </div>
      </nav>
    </header>

    <aside class="main-sidebar">
      <section class="sidebar">
        <div class="user-panel">
          <div class="pull-left image">
            <?php
            $id_user = $_SESSION['id'];
            $profil = mysqli_query($koneksi, "select * from user where user_id='$id_user'");
            $profil = mysqli_fetch_assoc($profil);
            if ($profil['user_foto'] == "") {
            ?>
              <img src="../gambar/sistem/user.png" class="img-circle">
            <?php } else { ?>
              <img src="../gambar/user/<?php echo $profil['user_foto'] ?>" class="img-circle" style="max-height:45px">
            <?php } ?>
          </div>
          <div class="pull-left info">
            <p><?php echo $_SESSION['nama']; ?></p>
            <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
          </div>
        </div>

        <ul class="sidebar-menu" data-widget="tree">
          <li class="header">MAIN NAVIGATION</li>

          <li>
            <a href="index.php">
              <i class="fa fa-dashboard"></i> <span>DASHBOARD</span>
            </a>
          </li>

          <li>
            <a href="kategori.php">
              <i class="fa fa-folder"></i> <span>DATA KATEGORI</span>
            </a>
          </li>

          <li>
            <a href="transaksi.php">
              <i class="fa fa-folder"></i> <span>DATA TRANSAKSI</span>
            </a>
          </li>

          <li class="treeview">
            <a href="#">
              <i class="fa fa-hand-paper-o"></i>
              <span>HUTANG PIUTANG</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu" style="display: none;">
              <li><a href="hutang.php"><i class="fa fa-circle-o"></i> Catatan Hutang</a></li>
              <li><a href="piutang.php"><i class="fa fa-circle-o"></i> Catatan Piutang</a></li>
            </ul>
          </li>

          <li class="treeview">
            <a href="#">
              <i class="fa fa-dollar"></i>
              <span>RINCIAN TRANSAKSI</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu" style="display: none;">
              <li><a href="transaksi_bsi.php"><i class="fa fa-circle-o"></i> BANK BSI</a></li>
              <li><a href="transaksi_bca.php"><i class="fa fa-circle-o"></i> BANK BCA</a></li>
              <li><a href="transaksi_cash.php"><i class="fa fa-circle-o"></i> CASH</a></li>
            </ul>
          </li>
          <li>
            <a href="bank.php">
              <i class="fa fa-building"></i> <span>REKENING BANK</span>
            </a>
          </li>

          <li>
            <a href="laporan.php">
              <i class="fa fa-file"></i> <span>LAPORAN</span>
            </a>
          </li>

          <li>
            <a href="gantipassword.php">
              <i class="fa fa-lock"></i> <span>GANTI PASSWORD</span>
            </a>
          </li>

          <li>
            <a href="logout.php" onclick="return confirm('Apakah Anda yakin untuk logout?')">
              <i class="fa fa-sign-out"></i> <span>LOGOUT</span>
            </a>
          </li>


        </ul>
      </section>
      <!-- /.sidebar -->
    </aside>