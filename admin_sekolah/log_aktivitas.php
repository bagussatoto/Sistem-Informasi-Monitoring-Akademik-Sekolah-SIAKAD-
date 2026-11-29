<?php
/**
 * ============================================================
 * Halaman Log Aktivitas & Audit Trail — SIAKAD (Admin Sekolah)
 * Sistem Informasi Monitoring Akademik Sekolah
 * ------------------------------------------------------------
 * Penulis : Bagus Budi Satoto (Web Developer)
 * Email   : bagusbudi1308@gmail.com
 * ============================================================
 */

include_once("proses/koneksi.php");
include_once(__DIR__ . "/../includes/audit_helper.php");
session_start();

// Proteksi sesi
$npsn = isset($_SESSION['npsn']) ? $_SESSION['npsn'] : '';
if (empty($npsn)) {
    header("location:../");
    exit;
}

ensure_audit_table($conn);

$npsn_safe = mysqli_real_escape_string($conn, $npsn);
$filter_aksi = isset($_GET['aksi']) ? trim($_GET['aksi']) : '';
$search_q    = isset($_GET['q']) ? trim($_GET['q']) : '';

// Bangun klausa WHERE
$where_clauses = ["npsn = '$npsn_safe'"];
if ($filter_aksi !== '') {
    $aksi_safe = mysqli_real_escape_string($conn, $filter_aksi);
    $where_clauses[] = "aksi = '$aksi_safe'";
}
if ($search_q !== '') {
    $q_safe = mysqli_real_escape_string($conn, $search_q);
    $where_clauses[] = "(nama_user LIKE '%$q_safe%' OR user_id LIKE '%$q_safe%' OR modul LIKE '%$q_safe%' OR keterangan LIKE '%$q_safe%' OR ip_address LIKE '%$q_safe%')";
}
$where_sql = implode(" AND ", $where_clauses);

// ── Ekspor CSV jika diminta ───────────────────────────────
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $filename = 'audit_trail_sekolah_' . $npsn . '_' . date('Ymd_His') . '.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $out = fopen('php://output', 'w');
    fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM
    fputcsv($out, ['ID Log', 'Waktu', 'User ID', 'Nama Pengguna', 'Peran', 'Aksi', 'Modul', 'Keterangan', 'IP Address']);

    $res_exp = mysqli_query($conn, "SELECT id_log, waktu, user_id, nama_user, role, aksi, modul, keterangan, ip_address FROM tb_log_aktivitas WHERE $where_sql ORDER BY id_log DESC LIMIT 2000");
    while ($row = mysqli_fetch_assoc($res_exp)) {
        fputcsv($out, $row);
    }
    fclose($out);
    exit;
}

// ── Statistik Cepat ───────────────────────────────────────
$today = date('Y-m-d');
$stat_today = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM tb_log_aktivitas WHERE npsn = '$npsn_safe' AND DATE(waktu) = '$today'"))['c'] ?? 0;
$stat_login = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM tb_log_aktivitas WHERE npsn = '$npsn_safe' AND aksi = 'LOGIN'"))['c'] ?? 0;
$stat_crud  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM tb_log_aktivitas WHERE npsn = '$npsn_safe' AND aksi IN ('TAMBAH','EDIT','HAPUS')"))['c'] ?? 0;
$stat_cetak = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM tb_log_aktivitas WHERE npsn = '$npsn_safe' AND aksi IN ('CETAK','BACKUP')"))['c'] ?? 0;

// ── Query Data Log ────────────────────────────────────────
$logs_res = mysqli_query($conn, "SELECT * FROM tb_log_aktivitas WHERE $where_sql ORDER BY id_log DESC LIMIT 300");

$profil_result = mysqli_query($conn, "SELECT nama_sekolah, foto FROM tb_sekolah WHERE npsn='$npsn_safe'");
$profil_row    = mysqli_fetch_array($profil_result);

function badge_aksi($aksi) {
    switch ($aksi) {
        case 'LOGIN':       return '<span class="label label-success"><i class="fa fa-sign-in"></i> LOGIN</span>';
        case 'LOGIN_GAGAL': return '<span class="label label-danger"><i class="fa fa-warning"></i> LOGIN GAGAL</span>';
        case 'TAMBAH':      return '<span class="label label-primary"><i class="fa fa-plus"></i> TAMBAH</span>';
        case 'EDIT':        return '<span class="label label-info"><i class="fa fa-pencil"></i> EDIT</span>';
        case 'HAPUS':       return '<span class="label label-danger"><i class="fa fa-trash"></i> HAPUS</span>';
        case 'CETAK':       return '<span class="label label-default"><i class="fa fa-print"></i> CETAK</span>';
        case 'BACKUP':      return '<span class="label label-warning"><i class="fa fa-database"></i> BACKUP</span>';
        default:            return '<span class="label label-default">' . htmlspecialchars($aksi) . '</span>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Log Aktivitas & Audit Trail — SIAKAD</title>
  <link rel="stylesheet" href="asset/css/bootstrap.min.css">
  <link rel="stylesheet" href="asset/css/plugins/font-awesome.min.css"/>
  <link rel="stylesheet" href="asset/css/plugins/animate.min.css"/>
  <link href="asset/css/style.css" rel="stylesheet">
  <link rel="shortcut icon" href="asset/img/logomi.png">
  <style>
    .audit-card { border-radius: 10px; padding: 24px; background: #fff; box-shadow: 0 4px 20px rgba(0,0,0,0.06); margin-top: 20px; }
    .mini-stat { background: #f8fafc; border-radius: 8px; padding: 16px; border-left: 4px solid #2980b9; margin-bottom: 15px; }
    .mini-stat.green { border-left-color: #27ae60; }
    .mini-stat.orange { border-left-color: #e67e22; }
    .mini-stat.purple { border-left-color: #8e44ad; }
    .mini-stat h3 { margin: 0; font-weight: 700; color: #2c3e50; }
    .mini-stat p { margin: 4px 0 0; color: #7f8c8d; font-size: 0.9em; }
    .table-audit th { background: #f1f5f9; color: #334155; font-weight: 600; }
    .table-audit td { vertical-align: middle !important; font-size: 0.92em; }
  </style>
  <link rel="stylesheet" type="text/css" href="../asset/css/dark-mode.css"/>
</head>
<body id="mimin" class="dashboard">

  <nav class="navbar navbar-default header navbar-fixed-top">
    <div class="col-md-12 nav-wrapper">
      <div class="navbar-header" style="width:100%;">
        <div class="opener-left-menu is-open">
          <span class="top"></span><span class="middle"></span><span class="bottom"></span>
        </div>
        <a href="index.php" class="navbar-brand"><b>SISTEM INFORMASI MONITORING AKADEMIK SISWA</b></a>
        <ul class="nav navbar-nav navbar-right user-nav" style="margin-right:5%;">
          <li class="user-name"><span><?php echo htmlspecialchars($profil_row['nama_sekolah'] ?? ''); ?></span></li>
          <li class="dropdown avatar-dropdown">
            <img src="asset/foto/sekolah/<?php echo htmlspecialchars($profil_row['foto'] ?? ''); ?>" class="img-circle avatar" alt="foto" data-toggle="dropdown"/>
            <ul class="dropdown-menu user-dropdown">
              <li><a href="profile_sekolah.php"><span class="fa fa-user"></span> Profil</a></li>
              <li role="separator" class="divider"></li>
              <li><a href="../"><span class="fa fa-sign-out"></span> Keluar</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container-fluid mimin-wrapper">
    <div id="left-menu">
      <div class="sub-left-menu scroll">
        <ul class="nav nav-list">
          <li><div class="left-bg"></div></li>
          <li class="time">
            <h1 class="animated fadeInLeft" id="jam">--:--</h1>
            <p class="animated fadeInRight" id="tgl"></p>
          </li>
          <li class="ripple"><a href="index.php"><span class="fa-home fa"></span> Dashboard</a></li>
          <li class="ripple"><a class="tree-toggle nav-header"><span class="fa fa-graduation-cap"></span> Data Siswa <span class="fa-angle-right fa right-arrow text-right"></span></a>
            <ul class="nav nav-list tree"><li><a href="data_siswa.php">Data Induk Siswa</a></li></ul>
          </li>
          <li class="ripple"><a class="tree-toggle nav-header"><span class="fa fa-users"></span> Data Karyawan <span class="fa-angle-right fa right-arrow text-right"></span></a>
            <ul class="nav nav-list tree">
              <li><a href="data_karyawan.php">Data Induk Karyawan</a></li>
              <li><a href="data_guru.php">Data Guru</a></li>
            </ul>
          </li>
          <li class="ripple"><a class="tree-toggle nav-header"><span class="fa fa-pencil"></span> Data Akademik <span class="fa-angle-right fa right-arrow text-right"></span></a>
            <ul class="nav nav-list tree">
              <li><a href="data_pelajaran.php">Data Mata Pelajaran</a></li>
              <li><a href="data_jadwal.php">Data Jadwal</a></li>
              <li><a href="data_kelas.php">Data Jurusan Kelas</a></li>
              <li><a href="data_absensi.php">Data Absensi Siswa</a></li>
              <li><a href="data_nilai_siswa.php">Data Nilai Siswa</a></li>
            </ul>
          </li>
          <li class="ripple"><a class="tree-toggle nav-header"><span class="fa fa-money"></span> Data Administrasi <span class="fa-angle-right fa right-arrow text-right"></span></a>
            <ul class="nav nav-list tree">
              <li><a href="data_tagihan.php">Data Tagihan</a></li>
              <li><a href="data_administrasi.php">Data Pembayaran Siswa</a></li>
            </ul>
          </li>
          <li class="active ripple"><a href="log_aktivitas.php"><span class="fa fa-history"></span> Log Aktivitas</a></li>
          <li><a href="backup_database.php"><span class="fa fa-database"></span> Backup Database</a></li>
          <li><a href="tentang.php">Tentang Aplikasi</a></li>
        </ul>
      </div>
    </div>

    <div id="content">
      <div class="col-md-12">
        <ol class="breadcrumb animated fadeInDown" style="margin-top:15px;">
          <li><a href="index.php"><span class="fa fa-home"></span> Dashboard</a></li>
          <li class="active"><span class="fa fa-history"></span> Log Aktivitas & Audit Trail</li>
        </ol>

        <div class="audit-card animated fadeInUp">
          <div class="row">
            <div class="col-md-8">
              <h3 style="margin-top:0; font-weight:700; color:#2c3e50;">
                <span class="fa fa-history" style="color:#2980b9;"></span> Log Aktivitas & Audit Trail Sekolah
              </h3>
              <p style="color:#7f8c8d;">Rekam jejak seluruh aktivitas pengguna, perubahan data akademik/keuangan, pencetakan dokumen, dan keamanan login.</p>
            </div>
            <div class="col-md-4 text-right">
              <a href="log_aktivitas.php?export=csv&aksi=<?php echo urlencode($filter_aksi); ?>&q=<?php echo urlencode($search_q); ?>" class="btn btn-success btn-round">
                <span class="fa fa-file-excel-o"></span> Ekspor Audit CSV
              </a>
            </div>
          </div>

          <div class="row" style="margin-top:15px;">
            <div class="col-md-3 col-sm-6">
              <div class="mini-stat">
                <h3><?php echo number_format($stat_today); ?></h3>
                <p><i class="fa fa-calendar-check-o"></i> Aktivitas Hari Ini</p>
              </div>
            </div>
            <div class="col-md-3 col-sm-6">
              <div class="mini-stat green">
                <h3><?php echo number_format($stat_login); ?></h3>
                <p><i class="fa fa-sign-in"></i> Total Sesi Login</p>
              </div>
            </div>
            <div class="col-md-3 col-sm-6">
              <div class="mini-stat orange">
                <h3><?php echo number_format($stat_crud); ?></h3>
                <p><i class="fa fa-edit"></i> Perubahan Data (CRUD)</p>
              </div>
            </div>
            <div class="col-md-3 col-sm-6">
              <div class="mini-stat purple">
                <h3><?php echo number_format($stat_cetak); ?></h3>
                <p><i class="fa fa-print"></i> Cetak Dokumen & Backup</p>
              </div>
            </div>
          </div>

          <!-- Filter Bar -->
          <form method="GET" action="log_aktivitas.php" class="form-inline" style="background:#f8fafc; padding:12px 15px; border-radius:6px; margin-bottom:20px;">
            <div class="form-group" style="margin-right:10px;">
              <label for="aksi" style="margin-right:5px;">Filter Aksi:</label>
              <select name="aksi" id="aksi" class="form-control">
                <option value="">Semua Aksi</option>
                <?php
                $opsi_aksi = ['LOGIN', 'LOGIN_GAGAL', 'TAMBAH', 'EDIT', 'HAPUS', 'CETAK', 'BACKUP'];
                foreach ($opsi_aksi as $opt) {
                    $sel = ($filter_aksi === $opt) ? 'selected' : '';
                    echo "<option value=\"$opt\" $sel>$opt</option>";
                }
                ?>
              </select>
            </div>
            <div class="form-group" style="margin-right:10px;">
              <input type="text" name="q" class="form-control" placeholder="Cari user, modul, atau keterangan..." value="<?php echo htmlspecialchars($search_q); ?>" style="min-width:260px;">
            </div>
            <button type="submit" class="btn btn-primary"><span class="fa fa-search"></span> Tampilkan</button>
            <?php if ($filter_aksi !== '' || $search_q !== ''): ?>
              <a href="log_aktivitas.php" class="btn btn-default">Reset</a>
            <?php endif; ?>
          </form>

          <!-- Tabel Log -->
          <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover table-audit">
              <thead>
                <tr>
                  <th width="145">Waktu</th>
                  <th>Pengguna</th>
                  <th>Peran</th>
                  <th width="110" class="text-center">Aksi</th>
                  <th>Modul</th>
                  <th>Keterangan Aktivitas</th>
                  <th width="120">IP Address</th>
                </tr>
              </thead>
              <tbody>
                <?php if ($logs_res && mysqli_num_rows($logs_res) > 0): ?>
                  <?php while ($row = mysqli_fetch_assoc($logs_res)): ?>
                    <tr>
                      <td>
                        <small><?php echo date('d/m/Y H:i:s', strtotime($row['waktu'])); ?></small>
                      </td>
                      <td>
                        <strong><?php echo htmlspecialchars($row['nama_user']); ?></strong><br>
                        <small class="text-muted">ID: <?php echo htmlspecialchars($row['user_id']); ?></small>
                      </td>
                      <td><?php echo htmlspecialchars($row['role']); ?></td>
                      <td class="text-center"><?php echo badge_aksi($row['aksi']); ?></td>
                      <td><strong><?php echo htmlspecialchars($row['modul']); ?></strong></td>
                      <td><?php echo htmlspecialchars($row['keterangan']); ?></td>
                      <td><code><?php echo htmlspecialchars($row['ip_address']); ?></code></td>
                    </tr>
                  <?php endwhile; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="7" class="text-center" style="padding:30px; color:#999;">
                      <i class="fa fa-info-circle fa-2x"></i><br><br>
                      Belum ada catatan aktivitas yang tercatat untuk filter ini.
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
          <small class="text-muted">Menampilkan maksimal 300 catatan aktivitas terbaru. Gunakan tombol Ekspor Audit CSV untuk mengunduh hingga 2.000 entri.</small>
        </div>
      </div>
    </div>
  </div>

  <script src="asset/js/jquery.min.js"></script>
  <script src="asset/js/bootstrap.min.js"></script>
  <script src="asset/js/main.js"></script>
  <script>
    function updateJam() {
      var now = new Date();
      document.getElementById('jam').textContent = String(now.getHours()).padStart(2,'0') + ':' + String(now.getMinutes()).padStart(2,'0');
      var days = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
      var months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
      document.getElementById('tgl').textContent = days[now.getDay()] + ', ' + months[now.getMonth()] + ' ' + now.getDate() + 'th ' + now.getFullYear();
    }
    updateJam(); setInterval(updateJam, 1000);
  </script>
<script src="../asset/js/dark-mode.js"></script>
</body>
</html>
