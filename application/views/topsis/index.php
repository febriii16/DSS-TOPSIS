<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$role = $this->session->userdata('role');
?>
<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Perhitungan Metode TOPSIS</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <?php if ($selected_periode): ?>
                        <a href="<?php echo site_url('topsis/ranking?id_periode='.$selected_periode); ?>" class="btn btn-success">
                            <i class="fas fa-trophy mr-1"></i> Lihat Hasil Ranking & Rekomendasi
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
                    <form method="get" action="<?php echo site_url('topsis'); ?>" class="form-inline">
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

            <?php if (!$results): ?>
                <div class="alert alert-warning text-center">
                    <h5><i class="icon fas fa-exclamation-triangle"></i> Data Tidak Cukup!</h5>
                    Belum ada unit AC bekas yang dinilai secara lengkap pada periode ini. Silakan lakukan penilaian di menu Pengecekan AC terlebih dahulu.
                </div>
            <?php else: ?>
                <!-- Step 1: Decision Matrix X -->
                <div class="card card-outline card-primary">
                    <div class="card-header">
                        <h3 class="card-title"><strong>Langkah 1:</strong> Matriks Keputusan ($X$)</h3>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="thead-dark">
                            <tr>
                                <th>Alternatif / Unit AC</th>
                                <?php foreach ($results['criteria'] as $k): ?>
                                    <th class="text-center"><?php echo html_escape($k->kode_kriteria); ?> (<?php echo html_escape($k->tipe); ?>)</th>
                                <?php endforeach; ?>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($results['units'] as $u): ?>
                                <tr>
                                    <td><strong><?php echo html_escape($u->kode_unit); ?></strong> - <?php echo html_escape($u->merk); ?></td>
                                    <?php foreach ($results['criteria'] as $k): ?>
                                        <td class="text-center font-weight-bold"><?php echo html_escape($results['matrix_x'][$u->id_unit][$k->id_kriteria]); ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Step 2: Normalized Matrix R -->
                <div class="card card-outline card-secondary">
                    <div class="card-header">
                        <h3 class="card-title"><strong>Langkah 2:</strong> Matriks Ternormalisasi ($R$)</h3>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="thead-dark">
                            <tr>
                                <th>Alternatif / Unit AC</th>
                                <?php foreach ($results['criteria'] as $k): ?>
                                    <th class="text-center"><?php echo html_escape($k->kode_kriteria); ?></th>
                                <?php endforeach; ?>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($results['units'] as $u): ?>
                                <tr>
                                    <td><strong><?php echo html_escape($u->kode_unit); ?></strong></td>
                                    <?php foreach ($results['criteria'] as $k): ?>
                                        <td class="text-center"><?php echo html_escape(number_format($results['matrix_r'][$u->id_unit][$k->id_kriteria], 4)); ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Step 3: Weighted Normalized Matrix Y -->
                <div class="card card-outline card-success">
                    <div class="card-header">
                        <h3 class="card-title"><strong>Langkah 3:</strong> Matriks Ternormalisasi Terbobot ($Y$)</h3>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="thead-dark">
                            <tr>
                                <th>Alternatif / Unit AC</th>
                                <?php foreach ($results['criteria'] as $k): ?>
                                    <th class="text-center"><?php echo html_escape($k->kode_kriteria); ?> (w=<?php echo html_escape($k->bobot); ?>)</th>
                                <?php endforeach; ?>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($results['units'] as $u): ?>
                                <tr>
                                    <td><strong><?php echo html_escape($u->kode_unit); ?></strong></td>
                                    <?php foreach ($results['criteria'] as $k): ?>
                                        <td class="text-center font-weight-bold text-success"><?php echo html_escape(number_format($results['matrix_y'][$u->id_unit][$k->id_kriteria], 4)); ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Step 4: Ideal Solutions A+ and A- -->
                <div class="card card-outline card-warning">
                    <div class="card-header">
                        <h3 class="card-title"><strong>Langkah 4:</strong> Solusi Ideal Positif ($A^+$) dan Solusi Ideal Negatif ($A^-$)</h3>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-dark">
                            <tr>
                                <th>Solusi Ideal</th>
                                <?php foreach ($results['criteria'] as $k): ?>
                                    <th class="text-center"><?php echo html_escape($k->kode_kriteria); ?></th>
                                <?php endforeach; ?>
                            </tr>
                            </thead>
                            <tbody>
                            <tr class="bg-light">
                                <td><span class="badge badge-success">Positif ($A^+$)</span></td>
                                <?php foreach ($results['criteria'] as $k): ?>
                                    <td class="text-center font-weight-bold text-success"><?php echo html_escape(number_format($results['ideal_positive'][$k->id_kriteria], 4)); ?></td>
                                <?php endforeach; ?>
                            </tr>
                            <tr class="bg-light">
                                <td><span class="badge badge-danger">Negatif ($A^-$)</span></td>
                                <?php foreach ($results['criteria'] as $k): ?>
                                    <td class="text-center font-weight-bold text-danger"><?php echo html_escape(number_format($results['ideal_negative'][$k->id_kriteria], 4)); ?></td>
                                <?php endforeach; ?>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Step 5: Distances and Preference Scores -->
                <div class="card card-outline card-danger">
                    <div class="card-header">
                        <h3 class="card-title"><strong>Langkah 5 & 6:</strong> Jarak Solusi Ideal ($D_i^+$ / $D_i^-$) & Nilai Preferensi ($V_i$)</h3>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="thead-dark">
                            <tr>
                                <th>Alternatif / Unit AC</th>
                                <th class="text-center">Jarak Solusi Positif ($D_i^+$)</th>
                                <th class="text-center">Jarak Solusi Negatif ($D_i^-$)</th>
                                <th class="text-center">Nilai Preferensi ($V_i$)</th>
                                <th class="text-center">Peringkat (Ranking)</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $rank = 1; foreach ($results['sorted_units'] as $u): ?>
                                <tr>
                                    <td><strong><?php echo html_escape($u->kode_unit); ?></strong> - <?php echo html_escape($u->merk); ?></td>
                                    <td class="text-center"><?php echo html_escape(number_format($results['distance_positive'][$u->id_unit], 4)); ?></td>
                                    <td class="text-center"><?php echo html_escape(number_format($results['distance_negative'][$u->id_unit], 4)); ?></td>
                                    <td class="text-center font-weight-bold text-primary text-lg"><?php echo html_escape(number_format($results['preference'][$u->id_unit], 5)); ?></td>
                                    <td class="text-center">
                                        <?php if ($rank === 1): ?>
                                            <span class="badge badge-warning text-md"><i class="fas fa-crown mr-1"></i> 1</span>
                                        <?php else: ?>
                                            <span class="badge badge-dark text-md"><?php echo $rank; ?></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php $rank++; endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>
