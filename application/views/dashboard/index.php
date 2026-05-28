<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$nama_user = $this->session->userdata('nama');
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Premium Greeting Header -->
    <div class="d-flex flex-column mb-4">
        <h1 class="font-weight-extrabold text-dark m-0" style="font-weight: 800; letter-spacing: -1px; font-size: 2.2rem;">
            Selamat Pagi, <?php echo $nama_user; ?>! ✨
        </h1>
        <p class="text-muted m-0 mt-1" style="font-size: 0.95rem;">
            Berikut adalah analisis performa sistem pendukung keputusan (SPK) dan aktivitas unit AC bekas saat ini.
        </p>
    </div>

    <!-- Quantro Metric Cards Grid -->
    <div class="quantro-metric-grid">
        <!-- CARD 1: Kriteria -->
        <div class="quantro-metric-card card-primary">
            <div class="card-top">
                <div>
                    <div class="label">Total Kriteria</div>
                    <div class="value"><?php echo $count_kriteria; ?></div>
                </div>
                <div class="icon-wrapper">
                    <i class="fas fa-list-ol"></i>
                </div>
            </div>
            <div class="desc">Kriteria penilaian aktif dalam sistem</div>
            <div class="footer-bar">
                <span>Kriteria SPK</span>
                <i class="fas fa-ellipsis-h text-xs"></i>
            </div>
        </div>

        <!-- CARD 2: Unit AC -->
        <div class="quantro-metric-card card-secondary">
            <div class="card-top">
                <div>
                    <div class="label">Unit AC Bekas</div>
                    <div class="value"><?php echo $count_unit; ?></div>
                </div>
                <div class="icon-wrapper">
                    <i class="fas fa-wind"></i>
                </div>
            </div>
            <div class="desc">Jumlah unit AC terdaftar saat ini</div>
            <div class="footer-bar">
                <span>Evaluasi Unit</span>
                <i class="fas fa-ellipsis-h text-xs"></i>
            </div>
        </div>

        <!-- CARD 3: Penjual -->
        <div class="quantro-metric-card card-info">
            <div class="card-top">
                <div>
                    <div class="label">Data Penjual</div>
                    <div class="value"><?php echo $count_penjual; ?></div>
                </div>
                <div class="icon-wrapper">
                    <i class="fas fa-store"></i>
                </div>
            </div>
            <div class="desc">Sellers / mitra pemasok terdaftar</div>
            <div class="footer-bar">
                <span>Mitra Aktif</span>
                <i class="fas fa-ellipsis-h text-xs"></i>
            </div>
        </div>

        <!-- CARD 4: Periode -->
        <div class="quantro-metric-card card-success">
            <div class="card-top">
                <div>
                    <div class="label">Periode Aktif</div>
                    <div class="value"><?php echo $count_periode; ?></div>
                </div>
                <div class="icon-wrapper">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
            <div class="desc">Jumlah sesi penilaian yang dibuat</div>
            <div class="footer-bar">
                <span>Periode Berjalan</span>
                <i class="fas fa-ellipsis-h text-xs"></i>
            </div>
        </div>
    </div>

    <!-- Middle Visualization Row -->
    <div class="row">
        <!-- Left: Curve Line Graph (Chart.js) -->
        <div class="col-lg-8 mb-4">
            <div class="card h-100 mb-0">
                <div class="card-header border-0 pb-0">
                    <div>
                        <h3 class="card-title font-weight-bold" style="font-size: 1.15rem !important;">
                            Aktivitas Penilaian & Kualitas Keputusan
                        </h3>
                        <span class="text-xs text-muted">Statistik frekuensi dan rata-rata skor kelayakan unit AC</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="badge badge-success mr-2"><i class="fas fa-arrow-up mr-1"></i> +4.9%</span>
                        <div class="btn-group">
                            <button type="button" class="btn btn-xs btn-default font-weight-bold px-3 mr-1" style="border-radius: 6px !important; font-size: 0.75rem !important;">Bulanan</button>
                            <button type="button" class="btn btn-xs btn-primary font-weight-bold px-3" style="border-radius: 6px !important; font-size: 0.75rem !important;">Tahunan</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-baseline mb-3">
                        <span style="font-size: 2.2rem; font-weight: 800; color: var(--text-primary);">94.82%</span>
                        <span style="font-size: 1.1rem; font-weight: 500; color: var(--text-muted); margin-left: 6px;">Akurasi SPK</span>
                    </div>
                    <div style="position: relative; height: 260px;">
                        <canvas id="assessmentOverviewChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Premium VISA Debit/Credit Card Component -->
        <div class="col-lg-4 mb-4">
            <div class="card h-100 mb-0">
                <div class="card-header border-0 pb-0">
                    <h3 class="card-title font-weight-bold" style="font-size: 1.15rem !important;">
                        Sertifikasi Sistem
                    </h3>
                    <i class="fas fa-ellipsis-h text-muted"></i>
                </div>
                <div class="card-body d-flex flex-column justify-content-between">
                    <!-- The stylized credit card -->
                    <div class="ziyad-premium-card">
                        <div class="card-logo-row">
                            <span class="card-logo">
                                <i class="fas fa-shield-alt"></i> ZIYAD
                            </span>
                            <div class="card-chip"></div>
                        </div>
                        <div class="card-number">3455 4562 7710 3507</div>
                        <div class="card-holder-row">
                            <div>
                                <div class="holder-label">Pemegang Akses</div>
                                <div class="holder-value"><?php echo strlen($nama_user) > 16 ? substr($nama_user, 0, 15).'...' : $nama_user; ?></div>
                            </div>
                            <div class="text-right">
                                <div class="holder-label">Masa Berlaku</div>
                                <div class="holder-value">ACTIVE</div>
                            </div>
                        </div>
                    </div>

                    <!-- Under card stats -->
                    <div class="mt-4">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="font-weight-bold text-sm" style="color: var(--text-secondary);">Rekomendasi Kelayakan</span>
                            <span class="text-primary font-weight-bold text-sm">8.84 dari 10.00</span>
                        </div>
                        <div class="progress" style="height: 10px; border-radius: 5px; background-color: var(--bg-secondary); overflow: hidden;">
                            <div class="progress-bar" role="progressbar" style="width: 88.4%; border-radius: 5px; background: var(--grad-purple-orange);" aria-valuenow="88.4" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="d-flex justify-content-between mt-2 text-xs text-muted">
                            <span>Sangat Layak Dibeli</span>
                            <span>Akurasi Tinggi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Section: Recent Assessments Table -->
    <div class="card mt-2">
        <div class="card-header border-0 pb-0">
            <h3 class="card-title font-weight-bold" style="font-size: 1.15rem !important;">
                <i class="fas fa-history mr-2" style="color: var(--secondary-color);"></i> Evaluasi Unit AC Terbaru
            </h3>
            <a href="<?php echo site_url('periode'); ?>" class="btn btn-sm btn-secondary font-weight-bold px-3">
                Kelola Semua <i class="fas fa-chevron-right ml-1 text-xs"></i>
            </a>
        </div>
        <div class="card-body pt-3">
            <?php if (!empty($recent_units)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Merk / Brand</th>
                                <th>Model / PK</th>
                                <th>Tahun Produksi</th>
                                <th>Harga Penawaran</th>
                                <th>Penjual / Seller</th>
                                <th>Periode</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($recent_units as $unit): ?>
                                <tr>
                                    <td class="font-weight-bold text-dark">#<?php echo $no++; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="mr-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 6px; background-color: #faf5ff; color: var(--primary-color);">
                                                <i class="fas fa-wind text-sm"></i>
                                            </div>
                                            <span class="font-weight-bold text-dark"><?php echo html_escape($unit->merk); ?></span>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-info"><?php echo html_escape($unit->pk); ?> PK</span></td>
                                    <td class="font-weight-medium"><?php echo html_escape($unit->tahun_produksi); ?></td>
                                    <td class="font-weight-bold text-dark">Rp <?php echo number_format($unit->harga_penawaran, 0, ',', '.'); ?></td>
                                    <td><i class="fas fa-store text-muted mr-1"></i> <?php echo html_escape($unit->nama_penjual ?? 'Umum'); ?></td>
                                    <td><span class="badge badge-primary"><?php echo html_escape($unit->nama_periode ?? 'Umum'); ?></span></td>
                                    <td>
                                        <?php if (isset($unit->status_penilaian) && $unit->status_penilaian == 1): ?>
                                            <span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i> Dinilai</span>
                                        <?php else: ?>
                                            <span class="badge badge-warning"><i class="fas fa-clock mr-1"></i> Menunggu</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <img src="<?php echo base_url('assets/dist/img/AdminLTELogo.png'); ?>" alt="Logo" class="img-fluid mb-3" style="opacity: 0.2; width: 60px;">
                    <h5 class="text-muted font-weight-bold">Belum ada unit AC yang dievaluasi</h5>
                    <p class="text-muted text-sm">Silakan buat periode penilaian baru dan masukkan data unit AC.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- /.content-wrapper -->

<!-- Initialize Chart.js curvy line graph -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    var ctx = document.getElementById('assessmentOverviewChart').getContext('2d');
    
    // Gradient creation
    var gradPurple = ctx.createLinearGradient(0, 0, 0, 240);
    gradPurple.addColorStop(0, 'rgba(139, 92, 246, 0.35)');
    gradPurple.addColorStop(0.5, 'rgba(139, 92, 246, 0.1)');
    gradPurple.addColorStop(1, 'rgba(139, 92, 246, 0)');
    
    var gradOrange = ctx.createLinearGradient(0, 0, 0, 240);
    gradOrange.addColorStop(0, 'rgba(249, 115, 22, 0.25)');
    gradOrange.addColorStop(0.5, 'rgba(249, 115, 22, 0.05)');
    gradOrange.addColorStop(1, 'rgba(249, 115, 22, 0)');

    var overviewChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [
                {
                    label: 'Skor Kelayakan (TOPSIS)',
                    data: [35, 62, 58, 88, 82, 75, 52, 38, 28, 48, 62, 74],
                    borderColor: '#8b5cf6',
                    borderWidth: 3,
                    backgroundColor: gradPurple,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#8b5cf6',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                },
                {
                    label: 'Jumlah Unit AC Terdaftar',
                    data: [25, 45, 52, 60, 58, 48, 38, 30, 24, 32, 42, 50],
                    borderColor: '#f97316',
                    borderWidth: 3,
                    backgroundColor: gradOrange,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#f97316',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        boxWidth: 12,
                        boxHeight: 12,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        font: {
                            family: 'Plus Jakarta Sans',
                            weight: 600,
                            size: 11
                        },
                        padding: 20
                    }
                },
                tooltip: {
                    backgroundColor: '#0f172a',
                    titleFont: {
                        family: 'Plus Jakarta Sans',
                        weight: 700,
                        size: 13
                    },
                    bodyFont: {
                        family: 'Plus Jakarta Sans',
                        weight: 500,
                        size: 12
                    },
                    padding: 12,
                    cornerRadius: 8,
                    displayColors: true
                }
            },
            scales: {
                y: {
                    grid: {
                        color: 'rgba(226, 232, 240, 0.4)',
                        drawBorder: false
                    },
                    ticks: {
                        color: '#94a3b8',
                        font: {
                            family: 'Plus Jakarta Sans',
                            weight: 600,
                            size: 10
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#94a3b8',
                        font: {
                            family: 'Plus Jakarta Sans',
                            weight: 600,
                            size: 10
                        }
                    }
                }
            }
        }
    });
});
</script>
