<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= isset($title)?$title:'Attendance' ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/fontawesome-free/css/all.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/select2/css/select2.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/dist/css/adminlte.min.css') ?>">
	
	<script src="<?= base_url('assets/adminlte/plugins/jquery/jquery.min.js') ?>"></script>
	<script src="<?= base_url('assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
	<script src="<?= base_url('assets/adminlte/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
	<script src="<?= base_url('assets/adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
	<script src="<?= base_url('assets/adminlte/plugins/select2/js/select2.full.min.js') ?>"></script>
	<script src="<?= base_url('assets/adminlte/dist/js/adminlte.min.js') ?>"></script>
	<script>
    const API_BASE = "http://backend.tld:5000/index.php/";
  </script>
	
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li>
    </ul>
  </nav>

  <!-- Sidebar -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= site_url() ?>" class="brand-link">
      <span class="brand-text font-weight-light">Attendance</span>
    </a>
    <div class="sidebar">
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column">
					<li class="nav-item">
						<a href="<?= site_url() ?>" class="nav-link">
							<i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
						</a>
					</li>
          <li class="nav-item"><a href="<?= site_url('departments') ?>" class="nav-link"><i class="nav-icon fas fa-sitemap"></i><p>Departments</p></a></li>
          <li class="nav-item"><a href="<?= site_url('employees') ?>" class="nav-link"><i class="nav-icon fas fa-users"></i><p>Employees</p></a></li>
          <li class="nav-item"><a href="<?= site_url('attendance') ?>" class="nav-link"><i class="nav-icon fas fa-user-check"></i><p>Attendance</p></a></li>
          <li class="nav-item"><a href="<?= site_url('logs') ?>" class="nav-link"><i class="nav-icon fas fa-list"></i><p>Logs</p></a></li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Content -->
  <div class="content-wrapper p-3">
    <?= isset($content)?$content:'' ?>
  </div>

  <footer class="main-footer small"><b>Attendance</b> • CI3 + AdminLTE 3</footer>
</div>

<!-- <script>const API_BASE = "http://backend.tld:5000/";</script> -->
</body>
</html>
