<?php
/**
 * Template Halaman Ganti Password Mandiri — SIAKAD
 * Penulis : Bagus Budi Satoto (Web Developer)
 * Email   : bagusbudi1308@gmail.com
 */
function render_ganti_password_page($conn, $portal_hint, $portal_label, $avatar_path = '') {
    $result = handle_change_password($conn, $portal_hint);
    $nama_tampil = htmlspecialchars($_SESSION['nama_login'] ?? ($_SESSION['nama_sekolah'] ?? 'Pengguna'), ENT_QUOTES, 'UTF-8');
    $foto_tampil = $avatar_path !== '' ? $avatar_path : 'asset/img/logomi.png';
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ganti Kata Sandi - SIAKAD</title>
  <link rel="stylesheet" type="text/css" href="asset/css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="asset/css/plugins/font-awesome.min.css"/>
  <link rel="stylesheet" type="text/css" href="asset/css/plugins/simple-line-icons.css"/>
  <link rel="stylesheet" type="text/css" href="asset/css/plugins/animate.min.css"/>
  <link href="asset/css/style.css" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="../asset/css/dark-mode.css"/>
  <link rel="shortcut icon" href="asset/img/logomi.png">
</head>
<body id="mimin" class="dashboard">
  <nav class="navbar navbar-default header navbar-fixed-top">
    <div class="col-md-12 nav-wrapper">
      <div class="navbar-header" style="width:100%;">
        <a href="index.php" class="navbar-brand">
          <b>SIAKAD — <?php echo htmlspecialchars($portal_label, ENT_QUOTES, 'UTF-8'); ?></b>
        </a>
        <ul class="nav navbar-nav navbar-right user-nav" style="margin-right:5%;">
          <li class="user-name"><span><?php echo $nama_tampil; ?></span></li>
          <li class="dropdown avatar-dropdown">
            <img src="<?php echo htmlspecialchars($foto_tampil, ENT_QUOTES, 'UTF-8'); ?>" class="img-circle avatar" alt="user" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"/>
            <ul class="dropdown-menu user-dropdown">
              <li><a href="index.php"><span class="fa fa-home"></span> Dashboard</a></li>
              <li><a href="ganti_password.php"><span class="fa fa-key"></span> Ganti Password</a></li>
              <li role="separator" class="divider"></li>
              <li class="more">
                <ul>
                  <li><a href="index.php"><span class="fa fa-home"></span></a></li>
                  <li><a href="lockscreen.php"><span class="fa fa-lock"></span></a></li>
                  <li><a href="../"><span class="fa fa-power-off"></span></a></li>
                </ul>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container" style="padding-top:80px; padding-bottom:40px;">
    <div class="row">
      <?php render_change_password_card($result, $portal_label); ?>
    </div>
  </div>

  <script src="asset/js/jquery.min.js"></script>
  <script src="asset/js/bootstrap.min.js"></script>
  <script src="../asset/js/dark-mode.js"></script>
</body>
</html>
    <?php
}
