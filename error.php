<?php
/**
 * ============================================================
 * Halaman Error Custom (400, 403, 404, 500, 503) — SIAKAD
 * Sistem Informasi Monitoring Akademik Sekolah
 * ------------------------------------------------------------
 * Penulis : Bagus Budi Satoto (Web Developer)
 * Email   : bagusbudi1308@gmail.com
 * ============================================================
 */

$raw_code = isset($_GET['code']) ? (int)$_GET['code'] : (isset($_SERVER['REDIRECT_STATUS']) ? (int)$_SERVER['REDIRECT_STATUS'] : 404);

$error_catalog = [
    400 => [
        'title' => 'Permintaan Tidak Valid',
        'desc'  => 'Server tidak dapat memproses permintaan Anda karena format parameter tidak sesuai.',
        'icon'  => 'fa-exclamation-circle',
        'color' => '#fb8c00',
    ],
    403 => [
        'title' => 'Akses Ditolak',
        'desc'  => 'Maaf, Anda tidak memiliki izin untuk mengakses direktori atau halaman ini.',
        'icon'  => 'fa-ban',
        'color' => '#e53935',
    ],
    404 => [
        'title' => 'Halaman Tidak Ditemukan',
        'desc'  => 'Halaman atau berkas yang Anda cari mungkin telah dipindahkan, dihapus, atau alamat URL salah.',
        'icon'  => 'fa-search',
        'color' => '#1e88e5',
    ],
    500 => [
        'title' => 'Kesalahan Internal Server',
        'desc'  => 'Terjadi gangguan pada server saat memproses permintaan Anda. Silakan coba beberapa saat lagi.',
        'icon'  => 'fa-cogs',
        'color' => '#8e24aa',
    ],
    503 => [
        'title' => 'Layanan Sedang Pemeliharaan',
        'desc'  => 'Sistem SIAKAD sedang dalam pemeliharaan atau mengalami beban tinggi. Silakan coba kembali nanti.',
        'icon'  => 'fa-wrench',
        'color' => '#546e7a',
    ],
];

$code = array_key_exists($raw_code, $error_catalog) ? $raw_code : 404;
$info = $error_catalog[$code];
http_response_code($code);

// Deteksi base path relatif agar aset CSS tetap termuat dari sub-URL mana pun
$script_dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$base_href  = ($script_dir === '' ? '' : $script_dir) . '/';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $code . ' - ' . htmlspecialchars($info['title'], ENT_QUOTES, 'UTF-8'); ?> | SIAKAD</title>
  <base href="<?php echo htmlspecialchars($base_href, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="stylesheet" type="text/css" href="asset/css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="asset/css/plugins/font-awesome.min.css"/>
  <link rel="shortcut icon" href="asset/img/tutwuri.png">
  <style>
    body {
      background: linear-gradient(135deg, #f4f7fb 0%, #e6eef8 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 20px;
    }
    .error-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 10px 35px rgba(28, 45, 72, 0.12);
      max-width: 540px;
      width: 100%;
      padding: 40px 32px;
      text-align: center;
    }
    .error-badge {
      width: 84px;
      height: 84px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 36px;
      margin-bottom: 18px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
    }
    .error-code {
      font-size: 64px;
      font-weight: 800;
      line-height: 1;
      margin: 0 0 10px 0;
      color: #2c3e50;
      letter-spacing: -2px;
    }
    .error-title {
      font-size: 22px;
      font-weight: 600;
      color: #34495e;
      margin: 0 0 12px 0;
    }
    .error-desc {
      font-size: 14px;
      color: #6c7a89;
      line-height: 1.6;
      margin-bottom: 28px;
    }
    .error-actions .btn {
      border-radius: 24px;
      padding: 10px 22px;
      font-weight: 600;
      margin: 4px;
    }
    .error-footer {
      margin-top: 28px;
      padding-top: 16px;
      border-top: 1px solid #eef1f5;
      font-size: 12px;
      color: #95a5a6;
    }
  </style>
</head>
<body>
  <div class="error-card">
    <div class="error-badge" style="background-color: <?php echo $info['color']; ?>;">
      <i class="fa <?php echo $info['icon']; ?>"></i>
    </div>
    <h1 class="error-code"><?php echo $code; ?></h1>
    <h2 class="error-title"><?php echo htmlspecialchars($info['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
    <p class="error-desc"><?php echo htmlspecialchars($info['desc'], ENT_QUOTES, 'UTF-8'); ?></p>
    <div class="error-actions">
      <button type="button" onclick="history.back();" class="btn btn-default">
        <i class="fa fa-arrow-left"></i> Kembali
      </button>
      <a href="Index.php" class="btn btn-primary">
        <i class="fa fa-home"></i> Ke Halaman Utama
      </a>
    </div>
    <div class="error-footer">
      Sistem Informasi Monitoring Akademik Sekolah (SIAKAD)
    </div>
  </div>
</body>
</html>
