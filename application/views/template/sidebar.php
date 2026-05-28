<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$role = $this->session->userdata('role');
$current_controller = $this->router->fetch_class();
$current_method = $this->router->fetch_method();
?>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <span class="nav-link text-dark font-weight-bold">
          <i class="fas fa-user-circle mr-1"></i>
          <?php echo $this->session->userdata('nama'); ?> (<?php echo strtoupper($role); ?>)
        </span>
      </li>
      <li class="nav-item">
        <a class="nav-link text-danger" href="<?php echo site_url('auth/logout'); ?>" role="button" onclick="return confirm('Apakah Anda yakin ingin keluar?');">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar">
    <!-- Brand Logo -->
    <a href="<?php echo site_url('dashboard'); ?>" class="brand-link">
      <img src="<?php echo base_url('assets/dist/img/AdminLTELogo.png'); ?>" alt="Logo" class="brand-image" style="opacity: .9">
      <span class="brand-text">Ziyad Aircond</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="<?php echo base_url('assets/dist/img/avatar5.png'); ?>" class="img-circle" alt="User Image" onerror="this.src='<?php echo base_url('assets/dist/img/user2-160x160.jpg'); ?>'">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?php echo $this->session->userdata('nama'); ?></a>
          <span class="text-xs text-muted"><i class="fa fa-circle text-success text-xs"></i> <?php echo ucfirst($role); ?></span>
        </div>
      </div>

      <!-- Sidebar Search -->
      <div class="sidebar-search-container">
        <input type="text" class="sidebar-search-input" placeholder="Cari menu..." onkeyup="filterSidebarMenu(this.value)">
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          
          <li class="nav-item">
            <a href="<?php echo site_url('dashboard'); ?>" class="nav-link <?php echo $current_controller === 'dashboard' ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>

          <!-- ADMIN MENU -->
          <?php if ($role === 'admin'): ?>
            <li class="nav-header">DATA MASTER</li>
            
            <li class="nav-item">
              <a href="<?php echo site_url('kriteria'); ?>" class="nav-link <?php echo $current_controller === 'kriteria' ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-list-ul"></i>
                <p>Kelola Kriteria</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="<?php echo site_url('sub_kriteria'); ?>" class="nav-link <?php echo $current_controller === 'sub_kriteria' ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-layer-group"></i>
                <p>Kelola Sub-Kriteria</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="<?php echo site_url('harga_referensi'); ?>" class="nav-link <?php echo $current_controller === 'harga_referensi' ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-tags"></i>
                <p>Harga Referensi</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="<?php echo site_url('penjual'); ?>" class="nav-link <?php echo $current_controller === 'penjual' ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-store"></i>
                <p>Kelola Penjual</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="<?php echo site_url('user'); ?>" class="nav-link <?php echo $current_controller === 'user' ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-users"></i>
                <p>Kelola User</p>
              </a>
            </li>

            <li class="nav-header">TRANSAKSI & PENILAIAN</li>

            <li class="nav-item">
              <a href="<?php echo site_url('periode'); ?>" class="nav-link <?php echo $current_controller === 'periode' ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-calendar-alt"></i>
                <p>Periode & Unit AC</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="<?php echo site_url('penilaian'); ?>" class="nav-link <?php echo $current_controller === 'penilaian' ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-edit"></i>
                <p>Pengecekan (Teknisi)</p>
              </a>
            </li>

            <li class="nav-header">PROSES SPK</li>

            <li class="nav-item">
              <a href="<?php echo site_url('topsis'); ?>" class="nav-link <?php echo $current_controller === 'topsis' ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-calculator"></i>
                <p>Perhitungan TOPSIS</p>
              </a>
            </li>

          <?php endif; ?>

          <!-- TEKNISI MENU -->
          <?php if ($role === 'teknisi'): ?>
            <li class="nav-header">TRANSAKSI & PENILAIAN</li>

            <li class="nav-item">
              <a href="<?php echo site_url('periode'); ?>" class="nav-link <?php echo $current_controller === 'periode' ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-calendar-alt"></i>
                <p>Periode & Unit AC</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="<?php echo site_url('penilaian'); ?>" class="nav-link <?php echo $current_controller === 'penilaian' ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-tools"></i>
                <p>Pengecekan AC</p>
              </a>
            </li>
          <?php endif; ?>

          <!-- OWNER MENU -->
          <?php if ($role === 'owner'): ?>
            <li class="nav-header">HASIL & REKOMENDASI</li>

            <li class="nav-item">
              <a href="<?php echo site_url('periode'); ?>" class="nav-link <?php echo $current_controller === 'periode' ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-calendar-alt"></i>
                <p>Periode Penilaian</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="<?php echo site_url('topsis'); ?>" class="nav-link <?php echo $current_controller === 'topsis' ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-trophy"></i>
                <p>Hasil Ranking TOPSIS</p>
              </a>
            </li>
          <?php endif; ?>

          <li class="nav-header">AKSES</li>
          <li class="nav-item">
            <a href="<?php echo site_url('auth/logout'); ?>" class="nav-link text-danger" onclick="return confirm('Apakah Anda yakin ingin keluar?');">
              <i class="nav-icon fas fa-power-off text-danger"></i>
              <p>Keluar / Logout</p>
            </a>
          </li>

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
