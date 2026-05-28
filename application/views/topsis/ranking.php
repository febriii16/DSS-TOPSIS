<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Hasil Ranking Kelayakan AC Bekas</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <?php if ($selected_periode && !empty($ranking)): ?>
                        <a href="<?php echo site_url('topsis/print_report/'.$selected_periode); ?>" target="_blank" class="btn btn-primary">
                            <i class="fas fa-print mr-1"></i> Cetak Laporan SPK
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Filter Period Card -->
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-filter mr-1"></i> Pilih Periode Penilaian</h3>
                </div>
                <div class="card-body">
                    <form method="get" action="<?php echo site_url('topsis/ranking'); ?>" class="form-inline">
                        <label class="mr-2" for="id_periode">Periode:</label>
                        <select class="form-control mr-3" name="id_periode" id="id_periode" onchange="this.form.submit()">
                            <option value="">-- Pilih Periode --</option>
                            <?php foreach ($periode as $pr): ?>
                                <option value="<?php echo $pr->id_periode; ?>" <?php echo $selected_periode == $pr->id_periode ? 'selected' : ''; ?>>
                                    <?php echo html_escape($pr->nama_periode); ?> [<?php echo strtoupper($pr->status); ?>]
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </div>
            </div>

            <?php if (empty($ranking)): ?>
                <div class="alert alert-warning text-center">
                    <h5><i class="icon fas fa-exclamation-triangle"></i> Belum Ada Ranking Terkalkulasi!</h5>
                    Silakan lakukan proses perhitungan TOPSIS terlebih dahulu di menu <strong>Perhitungan TOPSIS</strong> (Akses Admin/Owner) untuk memfinalisasi hasil ranking periode ini.
                </div>
            <?php else: ?>
                <!-- Recommendation Box (Top 1 Alternative) -->
                <?php 
                $top_unit = $ranking[0];
                $total_biaya = $top_unit->harga_penawaran + $top_unit->estimasi_service;
                ?>
                <div class="callout callout-success bg-gradient-success border-0 text-white shadow">
                    <h5><i class="fas fa-lightbulb mr-2"></i> Rekomendasi Keputusan Pembelian:</h5>
                    <p class="lead">
                        Berdasarkan hasil perhitungan metode TOPSIS, unit AC bekas terbaik yang direkomendasikan untuk dibeli adalah **<?php echo html_escape($top_unit->merk); ?>** dengan kode unit **<?php echo html_escape($top_unit->kode_unit); ?>** (Milik Penjual: **<?php echo html_escape($top_unit->nama_penjual); ?>**).
                        Unit ini memiliki nilai preferensi tertinggi sebesar **<?php echo number_format($top_unit->nilai_preferensi, 5); ?>** dengan harga penawaran Rp **<?php echo number_format($top_unit->harga_penawaran, 0, ',', '.'); ?>** dan estimasi perbaikan sebesar Rp **<?php echo number_format($top_unit->estimasi_service, 0, ',', '.'); ?>** (Total Biaya Pengadaan: Rp **<?php echo number_format($total_biaya, 0, ',', '.'); ?>**).
                    </p>
                </div>

                <div class="card card-outline card-success shadow-sm">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-trophy mr-1 text-warning"></i> Daftar Urutan Kelayakan Unit AC</h3>
                    </div>
                    <div class="card-body">
                        <table id="rankingTable" class="table table-bordered table-striped table-hover">
                            <thead class="thead-dark">
                            <tr>
                                <th class="text-center" style="width: 80px;">Peringkat</th>
                                <th>Kode Unit</th>
                                <th>Merk & Spesifikasi AC</th>
                                <th>Penjual / Supplier</th>
                                <th>Harga Penawaran</th>
                                <th>Est. Biaya Service</th>
                                <th class="text-center">Nilai Preferensi ($V$)</th>
                                <th>Rekomendasi Tindakan</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($ranking as $row): ?>
                                <tr class="<?php echo $row->ranking == 1 ? 'table-success font-weight-bold' : ''; ?>">
                                    <td class="text-center">
                                        <?php if ($row->ranking == 1): ?>
                                            <span class="badge badge-warning text-md"><i class="fas fa-medal mr-1"></i> 1 (Utama)</span>
                                        <?php elseif ($row->ranking == 2): ?>
                                            <span class="badge badge-secondary text-md">2</span>
                                        <?php elseif ($row->ranking == 3): ?>
                                            <span class="badge badge-bronze text-md text-dark" style="background-color: #cd7f32; color: white !important;">3</span>
                                        <?php else: ?>
                                            <span class="badge badge-light text-md border"><?php echo $row->ranking; ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="badge badge-secondary"><?php echo html_escape($row->kode_unit); ?></span></td>
                                    <td>
                                        <strong><?php echo html_escape($row->merk); ?></strong><br>
                                        <small class="text-muted">
                                            PK: <?php echo html_escape($row->pk); ?> | Tipe: <?php echo html_escape($row->tipe_ac); ?>
                                        </small>
                                    </td>
                                    <td><?php echo html_escape($row->nama_penjual); ?></td>
                                    <td>Rp <?php echo number_format($row->harga_penawaran, 0, ',', '.'); ?></td>
                                    <td>Rp <?php echo number_format($row->estimasi_service, 0, ',', '.'); ?></td>
                                    <td class="text-center font-weight-bold text-lg text-primary"><?php echo html_escape(number_format($row->nilai_preferensi, 5)); ?></td>
                                    <td>
                                        <?php if ($row->ranking <= 2): ?>
                                            <span class="badge badge-success text-md"><i class="fas fa-check-circle mr-1"></i> Sangat Direkomendasikan</span>
                                        <?php elseif ($row->ranking <= 4): ?>
                                            <span class="badge badge-info text-md"><i class="fas fa-thumbs-up mr-1"></i> Layak Dibeli</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger text-md"><i class="fas fa-times-circle mr-1"></i> Kurang Direkomendasikan</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>
<script>
    $(function () {
        $('#rankingTable').DataTable({
            responsive: true,
            autoWidth: false,
            paging: false,
            searching: false,
            info: false
        });
    });
</script>
