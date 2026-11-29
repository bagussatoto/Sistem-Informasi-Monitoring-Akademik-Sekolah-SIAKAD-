<?php
/**
 * ============================================================
 * Helper Statistik & Grafik Dashboard (Chart.js) — SIAKAD
 * Sistem Informasi Monitoring Akademik Sekolah
 * ------------------------------------------------------------
 * Penulis : Bagus Budi Satoto (Web Developer)
 * Email   : bagusbudi1308@gmail.com
 * ------------------------------------------------------------
 * Fitur:
 *   - Agregasi KPI utama (Total Siswa, Rata-rata Nilai, Kehadiran,
 *     Total Pembayaran Masuk) menggunakan Prepared Statements
 *   - 6 Dataset Grafik Interaktif:
 *       1. Distribusi Siswa per Kelas (Bar)
 *       2. Distribusi Siswa per Jurusan (Doughnut)
 *       3. Rekapitulasi Absensi Siswa (Doughnut)
 *       4. Distribusi Predikat Nilai Akademik (Bar)
 *       5. Tren Pembayaran Administrasi Bulanan (Line)
 *       6. Komposisi Gender Siswa L/P (Pie)
 *   - Mendukung mode per-sekolah ($npsn) & global ($npsn = null)
 * ============================================================
 */

if (!function_exists('dashboard_query_all')) {
    /**
     * Menjalankan query SELECT dengan atau tanpa filter NPSN secara aman.
     */
    function dashboard_query_all($conn, $sql, $types = '', $params = []) {
        $rows = [];
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) {
            return $rows;
        }
        if ($types !== '' && !empty($params)) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($res) {
            while ($r = mysqli_fetch_assoc($res)) {
                $rows[] = $r;
            }
        }
        mysqli_stmt_close($stmt);
        return $rows;
    }
}

if (!function_exists('get_dashboard_stats')) {
    /**
     * Mengumpulkan seluruh metrik KPI dan data grafik untuk dashboard.
     *
     * @param mysqli $conn
     * @param string|int|null $npsn Jika null/kosong, agregasi seluruh sekolah (Admin Utama).
     * @return array
     */
    function get_dashboard_stats($conn, $npsn = null) {
        $has_npsn = ($npsn !== null && $npsn !== '');
        $types    = $has_npsn ? 's' : '';
        $params   = $has_npsn ? [(string)$npsn] : [];

        // 1. Siswa per Kelas
        $where_s = $has_npsn ? 'WHERE s.npsn = ?' : '';
        $kelas_rows = dashboard_query_all(
            $conn,
            "SELECT COALESCE(NULLIF(k.nama_kelas, ''), 'Belum Diatur') AS label, COUNT(s.nipd) AS total
             FROM tb_siswa s
             LEFT JOIN tb_kelas k ON s.id_kelas = k.id_kelas
             $where_s
             GROUP BY label
             ORDER BY total DESC, label ASC",
            $types,
            $params
        );

        // 2. Siswa per Jurusan
        $jurusan_rows = dashboard_query_all(
            $conn,
            "SELECT COALESCE(NULLIF(j.nama_jurusan, ''), 'Umum') AS label, COUNT(s.nipd) AS total
             FROM tb_siswa s
             LEFT JOIN tb_jurusan j ON s.id_jurusan = j.id_jurusan
             $where_s
             GROUP BY label
             ORDER BY total DESC, label ASC",
            $types,
            $params
        );

        // 3. Komposisi Gender Siswa (L/P)
        $gender_rows = dashboard_query_all(
            $conn,
            "SELECT UPPER(TRIM(COALESCE(s.jk, ''))) AS jk_code, COUNT(s.nipd) AS total
             FROM tb_siswa s
             $where_s
             GROUP BY jk_code",
            $types,
            $params
        );
        $laki = 0;
        $perempuan = 0;
        $lainnya = 0;
        foreach ($gender_rows as $gr) {
            if ($gr['jk_code'] === 'L') {
                $laki += (int)$gr['total'];
            } elseif ($gr['jk_code'] === 'P') {
                $perempuan += (int)$gr['total'];
            } else {
                $lainnya += (int)$gr['total'];
            }
        }
        $total_siswa = $laki + $perempuan + $lainnya;
        $gender_labels = ['Laki-laki', 'Perempuan'];
        $gender_data   = [$laki, $perempuan];
        if ($lainnya > 0) {
            $gender_labels[] = 'Belum Diisi';
            $gender_data[]   = $lainnya;
        }

        // 4. Rekapitulasi Absensi
        $where_a = $has_npsn ? "WHERE a.npsn = ? AND a.keterangan != ''" : "WHERE a.keterangan != ''";
        $absensi_rows = dashboard_query_all(
            $conn,
            "SELECT UPPER(TRIM(a.keterangan)) AS ket, COUNT(*) AS total
             FROM tb_absensi a
             $where_a
             GROUP BY ket",
            $types,
            $params
        );
        $absensi_map = ['M' => 0, 'S' => 0, 'I' => 0, 'A' => 0];
        foreach ($absensi_rows as $ar) {
            if (isset($absensi_map[$ar['ket']])) {
                $absensi_map[$ar['ket']] = (int)$ar['total'];
            }
        }
        $total_absensi = array_sum($absensi_map);
        $persen_hadir  = $total_absensi > 0 ? round(($absensi_map['M'] / $total_absensi) * 100, 1) : 0;

        // 5. Distribusi Predikat Nilai & Rata-rata Nilai
        $where_n = $has_npsn ? "WHERE n.npsn = ? AND n.bobot != ''" : "WHERE n.bobot != ''";
        $nilai_rows = dashboard_query_all(
            $conn,
            "SELECT UPPER(TRIM(n.bobot)) AS label, COUNT(*) AS total
             FROM tb_nilai_akademik n
             $where_n
             GROUP BY label
             ORDER BY label ASC",
            $types,
            $params
        );
        $where_avg = $has_npsn ? "WHERE npsn = ? AND nilai > 0" : "WHERE nilai > 0";
        $avg_rows = dashboard_query_all(
            $conn,
            "SELECT AVG(nilai) AS rata_rata, COUNT(*) AS total_entri FROM tb_nilai_akademik $where_avg",
            $types,
            $params
        );
        $rata_nilai = (!empty($avg_rows) && $avg_rows[0]['rata_rata'] !== null)
            ? round((float)$avg_rows[0]['rata_rata'], 1)
            : 0;
        $total_entri_nilai = !empty($avg_rows) ? (int)$avg_rows[0]['total_entri'] : 0;

        // 6. Tren Pembayaran Administrasi Bulanan
        $where_p = $has_npsn ? "WHERE npsn = ? AND nominal_pembayaran > 0" : "WHERE nominal_pembayaran > 0";
        $pay_rows = dashboard_query_all(
            $conn,
            "SELECT tanggal_pembayaran, nominal_pembayaran FROM tb_pembayaran $where_p",
            $types,
            $params
        );
        $total_pembayaran = 0;
        $monthly_totals   = [];
        foreach ($pay_rows as $pr) {
            $nom = (int)$pr['nominal_pembayaran'];
            $total_pembayaran += $nom;
            $tgl = trim((string)($pr['tanggal_pembayaran'] ?? ''));
            if ($tgl !== '') {
                $dt = DateTime::createFromFormat('d/m/Y', $tgl);
                if (!$dt) {
                    $dt = DateTime::createFromFormat('Y-m-d', $tgl);
                }
                if ($dt) {
                    $ym = $dt->format('Y-m');
                    if (!isset($monthly_totals[$ym])) {
                        $monthly_totals[$ym] = 0;
                    }
                    $monthly_totals[$ym] += $nom;
                }
            }
        }
        ksort($monthly_totals);
        // Batasi maksimal 12 bulan terakhir agar grafik tetap rapi
        if (count($monthly_totals) > 12) {
            $monthly_totals = array_slice($monthly_totals, -12, 12, true);
        }
        $bulan_indo = [
            '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
            '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu',
            '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des'
        ];
        $pay_labels = [];
        $pay_data   = [];
        foreach ($monthly_totals as $ym => $sum) {
            $parts = explode('-', $ym);
            $lbl = (isset($bulan_indo[$parts[1]]) ? $bulan_indo[$parts[1]] : $parts[1]) . ' ' . $parts[0];
            $pay_labels[] = $lbl;
            $pay_data[]   = $sum;
        }

        // Format array untuk Chart.js
        $kelas_labels = [];
        $kelas_data   = [];
        foreach ($kelas_rows as $kr) {
            $kelas_labels[] = $kr['label'];
            $kelas_data[]   = (int)$kr['total'];
        }

        $jurusan_labels = [];
        $jurusan_data   = [];
        foreach ($jurusan_rows as $jr) {
            $jurusan_labels[] = $jr['label'];
            $jurusan_data[]   = (int)$jr['total'];
        }

        $nilai_labels = [];
        $nilai_data   = [];
        foreach ($nilai_rows as $nr) {
            $nilai_labels[] = 'Predikat ' . $nr['label'];
            $nilai_data[]   = (int)$nr['total'];
        }

        return [
            'kpi' => [
                'total_siswa'       => $total_siswa,
                'laki'              => $laki,
                'perempuan'         => $perempuan,
                'rata_nilai'        => $rata_nilai,
                'total_entri_nilai' => $total_entri_nilai,
                'persen_hadir'      => $persen_hadir,
                'total_absensi'     => $total_absensi,
                'total_pembayaran'  => $total_pembayaran,
            ],
            'charts' => [
                'kelas' => [
                    'labels' => $kelas_labels,
                    'data'   => $kelas_data,
                ],
                'jurusan' => [
                    'labels' => $jurusan_labels,
                    'data'   => $jurusan_data,
                ],
                'absensi' => [
                    'labels' => ['Masuk (Hadir)', 'Sakit', 'Izin', 'Alpha'],
                    'data'   => [$absensi_map['M'], $absensi_map['S'], $absensi_map['I'], $absensi_map['A']],
                ],
                'nilai' => [
                    'labels' => $nilai_labels,
                    'data'   => $nilai_data,
                ],
                'pembayaran' => [
                    'labels' => $pay_labels,
                    'data'   => $pay_data,
                ],
                'gender' => [
                    'labels' => $gender_labels,
                    'data'   => $gender_data,
                ],
            ],
        ];
    }
}

if (!function_exists('render_dashboard_charts_html')) {
    /**
     * Merender blok KPI Summary Cards & 6 Panel Grafik Statistik (Bootstrap 3).
     */
    function render_dashboard_charts_html($stats, $judul_section = 'Dashboard Statistik & Analitik Sekolah') {
        $kpi = $stats['kpi'];
        $rp_total = 'Rp ' . number_format($kpi['total_pembayaran'], 0, ',', '.');
        ?>
        <div class="col-md-12 col-sm-12" style="padding: 15px 15px 0 15px;">
          <div class="panel" style="border-radius:4px; margin-bottom:15px;">
            <div class="panel-heading bg-white" style="border-bottom:1px solid #eee; padding:12px 20px;">
              <h4 style="margin:0; font-weight:600; color:#2c3e50;">
                <span class="fa fa-bar-chart" style="color:#2196F3; margin-right:8px;"></span>
                <?php echo htmlspecialchars($judul_section, ENT_QUOTES, 'UTF-8'); ?>
              </h4>
            </div>
            <div class="panel-body" style="padding:15px 20px 5px 20px;">
              <!-- KPI Summary Cards -->
              <div class="row">
                <div class="col-md-3 col-sm-6 col-xs-12" style="margin-bottom:15px;">
                  <div style="background:linear-gradient(135deg,#1e88e5,#42a5f5); color:#fff; padding:16px; border-radius:6px; box-shadow:0 2px 6px rgba(30,136,229,0.25);">
                    <div style="font-size:12px; text-transform:uppercase; opacity:0.9;">Total Siswa Terdaftar</div>
                    <div style="font-size:26px; font-weight:700; margin:4px 0;"><?php echo number_format($kpi['total_siswa'], 0, ',', '.'); ?></div>
                    <div style="font-size:12px; opacity:0.9;"><span class="fa fa-male"></span> L: <?php echo $kpi['laki']; ?> &nbsp;|&nbsp; <span class="fa fa-female"></span> P: <?php echo $kpi['perempuan']; ?></div>
                  </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12" style="margin-bottom:15px;">
                  <div style="background:linear-gradient(135deg,#43a047,#66bb6a); color:#fff; padding:16px; border-radius:6px; box-shadow:0 2px 6px rgba(67,160,71,0.25);">
                    <div style="font-size:12px; text-transform:uppercase; opacity:0.9;">Tingkat Kehadiran</div>
                    <div style="font-size:26px; font-weight:700; margin:4px 0;"><?php echo $kpi['persen_hadir']; ?>%</div>
                    <div style="font-size:12px; opacity:0.9;">Dari <?php echo number_format($kpi['total_absensi'], 0, ',', '.'); ?> catatan presensi</div>
                  </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12" style="margin-bottom:15px;">
                  <div style="background:linear-gradient(135deg,#fb8c00,#ffa726); color:#fff; padding:16px; border-radius:6px; box-shadow:0 2px 6px rgba(251,140,0,0.25);">
                    <div style="font-size:12px; text-transform:uppercase; opacity:0.9;">Rata-rata Nilai Akademik</div>
                    <div style="font-size:26px; font-weight:700; margin:4px 0;"><?php echo $kpi['rata_nilai']; ?></div>
                    <div style="font-size:12px; opacity:0.9;">Dari <?php echo number_format($kpi['total_entri_nilai'], 0, ',', '.'); ?> entri nilai</div>
                  </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12" style="margin-bottom:15px;">
                  <div style="background:linear-gradient(135deg,#8e24aa,#ab47bc); color:#fff; padding:16px; border-radius:6px; box-shadow:0 2px 6px rgba(142,36,170,0.25);">
                    <div style="font-size:12px; text-transform:uppercase; opacity:0.9;">Total Pembayaran Masuk</div>
                    <div style="font-size:22px; font-weight:700; margin:6px 0;"><?php echo $rp_total; ?></div>
                    <div style="font-size:12px; opacity:0.9;">Akumulasi administrasi siswa</div>
                  </div>
                </div>
              </div>

              <!-- Baris Grafik 1: Siswa per Kelas & Siswa per Jurusan -->
              <div class="row">
                <div class="col-md-6 col-sm-12" style="margin-bottom:15px;">
                  <div class="panel panel-default" style="border:1px solid #e6e9ed;">
                    <div class="panel-heading bg-white" style="font-weight:600;">
                      <span class="fa fa-building-o text-primary"></span> Jumlah Siswa per Kelas
                    </div>
                    <div class="panel-body" style="height:280px; position:relative;">
                      <canvas id="chartSiswaKelas"></canvas>
                    </div>
                  </div>
                </div>
                <div class="col-md-6 col-sm-12" style="margin-bottom:15px;">
                  <div class="panel panel-default" style="border:1px solid #e6e9ed;">
                    <div class="panel-heading bg-white" style="font-weight:600;">
                      <span class="fa fa-pie-chart text-info"></span> Sebaran Siswa per Jurusan
                    </div>
                    <div class="panel-body" style="height:280px; position:relative;">
                      <canvas id="chartSiswaJurusan"></canvas>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Baris Grafik 2: Rekapitulasi Absensi & Distribusi Predikat Nilai -->
              <div class="row">
                <div class="col-md-6 col-sm-12" style="margin-bottom:15px;">
                  <div class="panel panel-default" style="border:1px solid #e6e9ed;">
                    <div class="panel-heading bg-white" style="font-weight:600;">
                      <span class="fa fa-check-square-o text-success"></span> Rekapitulasi Absensi Siswa
                    </div>
                    <div class="panel-body" style="height:280px; position:relative;">
                      <canvas id="chartAbsensi"></canvas>
                    </div>
                  </div>
                </div>
                <div class="col-md-6 col-sm-12" style="margin-bottom:15px;">
                  <div class="panel panel-default" style="border:1px solid #e6e9ed;">
                    <div class="panel-heading bg-white" style="font-weight:600;">
                      <span class="fa fa-graduation-cap text-warning"></span> Distribusi Predikat Nilai Akademik
                    </div>
                    <div class="panel-body" style="height:280px; position:relative;">
                      <canvas id="chartNilaiPredikat"></canvas>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Baris Grafik 3: Tren Pembayaran Bulanan & Komposisi Gender -->
              <div class="row">
                <div class="col-md-8 col-sm-12" style="margin-bottom:15px;">
                  <div class="panel panel-default" style="border:1px solid #e6e9ed;">
                    <div class="panel-heading bg-white" style="font-weight:600;">
                      <span class="fa fa-line-chart text-danger"></span> Tren Pembayaran Administrasi Bulanan (Rp)
                    </div>
                    <div class="panel-body" style="height:280px; position:relative;">
                      <canvas id="chartPembayaranBulanan"></canvas>
                    </div>
                  </div>
                </div>
                <div class="col-md-4 col-sm-12" style="margin-bottom:15px;">
                  <div class="panel panel-default" style="border:1px solid #e6e9ed;">
                    <div class="panel-heading bg-white" style="font-weight:600;">
                      <span class="fa fa-venus-mars text-primary"></span> Komposisi Gender Siswa
                    </div>
                    <div class="panel-body" style="height:280px; position:relative;">
                      <canvas id="chartGenderSiswa"></canvas>
                    </div>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>
        <?php
    }
}

if (!function_exists('render_dashboard_charts_js')) {
    /**
     * Memuat Chart.js v4 UMD lokal dan menginisialisasi seluruh 6 grafik dashboard.
     */
    function render_dashboard_charts_js($stats, $chart_js_path = '../asset/js/plugins/chart.umd.min.js') {
        $charts_json = json_encode($stats['charts'], JSON_UNESCAPED_UNICODE);
        ?>
        <script src="<?php echo htmlspecialchars($chart_js_path, ENT_QUOTES, 'UTF-8'); ?>"></script>
        <script type="text/javascript">
        (function() {
          if (typeof Chart === 'undefined') { return; }
          var data = <?php echo $charts_json; ?>;
          var palette = ['#2196F3', '#4CAF50', '#FF9800', '#9C27B0', '#00BCD4', '#F44336', '#3F51B5', '#009688', '#FFC107', '#795548'];

          function showEmpty(canvasId, msg) {
            var canvas = document.getElementById(canvasId);
            if (!canvas) return;
            var parent = canvas.parentElement;
            canvas.style.display = 'none';
            var p = document.createElement('div');
            p.style.cssText = 'display:flex;align-items:center;justify-content:center;height:100%;color:#999;font-size:13px;';
            p.innerHTML = '<span><i class="fa fa-info-circle"></i> ' + msg + '</span>';
            parent.appendChild(p);
          }

          function sumArr(arr) {
            return (arr || []).reduce(function(a, b) { return a + Number(b || 0); }, 0);
          }

          // 1. Siswa per Kelas (Bar)
          if (data.kelas.labels.length === 0) {
            showEmpty('chartSiswaKelas', 'Belum ada data siswa per kelas.');
          } else {
            new Chart(document.getElementById('chartSiswaKelas'), {
              type: 'bar',
              data: {
                labels: data.kelas.labels,
                datasets: [{
                  label: 'Jumlah Siswa',
                  data: data.kelas.data,
                  backgroundColor: 'rgba(33, 150, 243, 0.8)',
                  borderColor: '#1976D2',
                  borderWidth: 1,
                  borderRadius: 4
                }]
              },
              options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                  y: { beginAtZero: true, ticks: { precision: 0 } }
                }
              }
            });
          }

          // 2. Siswa per Jurusan (Doughnut)
          if (data.jurusan.labels.length === 0) {
            showEmpty('chartSiswaJurusan', 'Belum ada data siswa per jurusan.');
          } else {
            new Chart(document.getElementById('chartSiswaJurusan'), {
              type: 'doughnut',
              data: {
                labels: data.jurusan.labels,
                datasets: [{
                  data: data.jurusan.data,
                  backgroundColor: palette.slice(0, data.jurusan.labels.length),
                  borderWidth: 2,
                  borderColor: '#fff'
                }]
              },
              options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'right' } }
              }
            });
          }

          // 3. Rekapitulasi Absensi (Doughnut)
          if (sumArr(data.absensi.data) === 0) {
            showEmpty('chartAbsensi', 'Belum ada catatan absensi siswa.');
          } else {
            new Chart(document.getElementById('chartAbsensi'), {
              type: 'doughnut',
              data: {
                labels: data.absensi.labels,
                datasets: [{
                  data: data.absensi.data,
                  backgroundColor: ['#4CAF50', '#FFC107', '#2196F3', '#F44336'],
                  borderWidth: 2,
                  borderColor: '#fff'
                }]
              },
              options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'right' } }
              }
            });
          }

          // 4. Distribusi Predikat Nilai (Bar)
          if (data.nilai.labels.length === 0) {
            showEmpty('chartNilaiPredikat', 'Belum ada data predikat nilai.');
          } else {
            new Chart(document.getElementById('chartNilaiPredikat'), {
              type: 'bar',
              data: {
                labels: data.nilai.labels,
                datasets: [{
                  label: 'Jumlah Entri',
                  data: data.nilai.data,
                  backgroundColor: ['#4CAF50', '#2196F3', '#FF9800', '#F44336', '#9C27B0'],
                  borderRadius: 4
                }]
              },
              options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                  y: { beginAtZero: true, ticks: { precision: 0 } }
                }
              }
            });
          }

          // 5. Tren Pembayaran Bulanan (Line)
          if (data.pembayaran.labels.length === 0) {
            showEmpty('chartPembayaranBulanan', 'Belum ada riwayat pembayaran bertanggal.');
          } else {
            new Chart(document.getElementById('chartPembayaranBulanan'), {
              type: 'line',
              data: {
                labels: data.pembayaran.labels,
                datasets: [{
                  label: 'Total Pembayaran (Rp)',
                  data: data.pembayaran.data,
                  borderColor: '#8E24AA',
                  backgroundColor: 'rgba(142, 36, 170, 0.15)',
                  fill: true,
                  tension: 0.3,
                  pointRadius: 4,
                  pointBackgroundColor: '#8E24AA'
                }]
              },
              options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                  legend: { display: false },
                  tooltip: {
                    callbacks: {
                      label: function(ctx) {
                        return 'Rp ' + Number(ctx.parsed.y || 0).toLocaleString('id-ID');
                      }
                    }
                  }
                },
                scales: {
                  y: {
                    beginAtZero: true,
                    ticks: {
                      callback: function(val) {
                        return 'Rp ' + Number(val).toLocaleString('id-ID');
                      }
                    }
                  }
                }
              }
            });
          }

          // 6. Komposisi Gender Siswa (Pie)
          if (sumArr(data.gender.data) === 0) {
            showEmpty('chartGenderSiswa', 'Belum ada data gender siswa.');
          } else {
            new Chart(document.getElementById('chartGenderSiswa'), {
              type: 'pie',
              data: {
                labels: data.gender.labels,
                datasets: [{
                  data: data.gender.data,
                  backgroundColor: ['#1E88E5', '#EC407A', '#9E9E9E'],
                  borderWidth: 2,
                  borderColor: '#fff'
                }]
              },
              options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
              }
            });
          }
        })();
        </script>
        <?php
    }
}
