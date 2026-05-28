<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-clipboard-check text-primary mr-2"></i>Input Penilaian Kondisi AC</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="<?php echo site_url('penilaian?id_periode='.$unit->id_periode); ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <i class="icon fas fa-exclamation-triangle"></i>
                    <?php echo $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>
            <div class="row">
                <!-- Unit AC Information Card -->
                <div class="col-md-4">
                    <div class="card card-outline card-info">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> Spesifikasi Unit AC</h3>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped mb-0">
                                <tr>
                                    <th>Kode Unit</th>
                                    <td><span class="badge badge-secondary"><?php echo html_escape($unit->kode_unit); ?></span></td>
                                </tr>
                                <tr>
                                    <th>Merk</th>
                                    <td><strong><?php echo html_escape($unit->merk); ?></strong></td>
                                </tr>
                                <tr>
                                    <th>Ukuran PK</th>
                                    <td><?php echo html_escape($unit->pk); ?> PK</td>
                                </tr>
                                <tr>
                                    <th>Tipe AC</th>
                                    <td><?php echo html_escape($unit->tipe_ac); ?></td>
                                </tr>
                                <tr>
                                    <th>Jenis Freon</th>
                                    <td><?php echo html_escape($unit->freon); ?></td>
                                </tr>
                                <tr>
                                    <th>Tahun Produksi</th>
                                    <td><?php echo html_escape($unit->tahun_produksi); ?></td>
                                </tr>
                                <tr>
                                    <th>Usia Unit</th>
                                    <td>
                                        <span class="badge badge-warning">
                                            <?php echo date('Y') - intval($unit->tahun_produksi); ?> Tahun
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Harga Penawaran</th>
                                    <td><span class="text-success font-weight-bold">Rp <?php echo number_format($unit->harga_penawaran, 0, ',', '.'); ?></span></td>
                                </tr>
                                <tr>
                                    <th>Estimasi Service</th>
                                    <td>Rp <?php echo number_format($unit->estimasi_service, 0, ',', '.'); ?></td>
                                </tr>
                                <tr>
                                    <th>Estimasi Jual</th>
                                    <td>Rp <?php echo number_format($unit->estimasi_jual, 0, ',', '.'); ?></td>
                                </tr>
                                <tr>
                                    <th>Penjual / Supplier</th>
                                    <td><?php echo html_escape($unit->nama_penjual); ?></td>
                                </tr>
                                <tr>
                                    <th>Periode</th>
                                    <td><?php echo html_escape($unit->nama_periode); ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Auto-calculated values summary -->
                    <div class="card card-outline card-success">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-robot mr-1"></i> Nilai Otomatis dari Data Unit</h3>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-sm mb-0">
                                <?php if (isset($auto_values['C5'])): ?>
                                <tr>
                                    <th class="text-nowrap">C5 - Brand</th>
                                    <td>
                                        <span class="badge badge-info"><?php echo html_escape($auto_values['C5']['nama']); ?></span>
                                        <span class="badge badge-success ml-1">Nilai: <?php echo $auto_values['C5']['nilai']; ?></span>
                                        <br><small class="text-muted"><?php echo $auto_values['C5']['label']; ?></small>
                                    </td>
                                </tr>
                                <?php endif; ?>
                                <?php if (isset($auto_values['C4'])): ?>
                                <tr>
                                    <th class="text-nowrap">C4 - Usia</th>
                                    <td>
                                        <span class="badge badge-info"><?php echo html_escape($auto_values['C4']['nama']); ?></span>
                                        <span class="badge badge-success ml-1">Nilai: <?php echo $auto_values['C4']['nilai']; ?></span>
                                        <br><small class="text-muted"><?php echo $auto_values['C4']['label']; ?></small>
                                    </td>
                                </tr>
                                <?php endif; ?>
                                <?php if (isset($auto_values['C6'])): ?>
                                <tr>
                                    <th class="text-nowrap">C6 - Harga</th>
                                    <td>
                                        <span class="badge badge-success">Nilai: <?php echo $auto_values['C6']['nilai']; ?></span>
                                        <br><small class="text-muted"><?php echo $auto_values['C6']['label']; ?></small>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Assessment Form Card -->
                <div class="col-md-8">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-check-double mr-1"></i> Form Checklist Kondisi</h3>
                        </div>
                        <form role="form" method="post" action="<?php echo site_url('penilaian/save/'.$unit->id_unit); ?>">
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    <strong>Petunjuk:</strong> Isi hanya kriteria pengecekan teknis (C1-C3). Kriteria <strong>C4 (Usia)</strong>, <strong>C5 (Brand)</strong>, dan <strong>C6 (Harga)</strong> telah diisi otomatis dari data unit AC.
                                </div>

                                <?php foreach ($kriteria as $k): ?>
                                    <?php if ($k->kode_kriteria === 'C6'): ?>
                                        <!-- C6 (Harga) — Fully Automatic -->
                                        <div class="form-group border p-3 rounded bg-light">
                                            <label>
                                                <i class="fas fa-lock text-success mr-1"></i>
                                                <?php echo html_escape($k->kode_kriteria . ' - ' . $k->nama_kriteria); ?>
                                                <span class="badge badge-success ml-1">OTOMATIS</span>
                                            </label>
                                            <p class="mb-1 text-muted">
                                                <?php echo $auto_values['C6']['label']; ?>
                                            </p>
                                            <div>
                                                <span class="badge badge-success p-2" style="font-size:1em;">
                                                    <i class="fas fa-check-circle mr-1"></i> Nilai Konversi: <?php echo $auto_values['C6']['nilai']; ?>
                                                </span>
                                            </div>
                                        </div>

                                    <?php elseif ($k->kode_kriteria === 'C5'): ?>
                                        <!-- C5 (Brand) — Auto from unit_ac.merk -->
                                        <div class="form-group border p-3 rounded bg-light">
                                            <label>
                                                <i class="fas fa-lock text-success mr-1"></i>
                                                <?php echo html_escape($k->kode_kriteria . ' - ' . $k->nama_kriteria); ?>
                                                <span class="badge badge-success ml-1">OTOMATIS</span>
                                            </label>
                                            <p class="mb-1 text-muted">
                                                Merk unit: <strong><?php echo html_escape($unit->merk); ?></strong>
                                                → Dikonversi ke: <strong><?php echo html_escape($auto_values['C5']['nama']); ?></strong>
                                            </p>
                                            <div>
                                                <span class="badge badge-success p-2" style="font-size:1em;">
                                                    <i class="fas fa-check-circle mr-1"></i> Nilai: <?php echo $auto_values['C5']['nilai']; ?>
                                                </span>
                                            </div>
                                        </div>

                                    <?php elseif ($k->kode_kriteria === 'C4'): ?>
                                        <!-- C4 (Usia Unit) — Auto from unit_ac.tahun_produksi -->
                                        <div class="form-group border p-3 rounded bg-light">
                                            <label>
                                                <i class="fas fa-lock text-success mr-1"></i>
                                                <?php echo html_escape($k->kode_kriteria . ' - ' . $k->nama_kriteria); ?>
                                                <span class="badge badge-success ml-1">OTOMATIS</span>
                                            </label>
                                            <p class="mb-1 text-muted">
                                                Tahun produksi: <strong><?php echo html_escape($unit->tahun_produksi); ?></strong>
                                                → Usia: <strong><?php echo $auto_values['C4']['usia']; ?> tahun</strong>
                                                → Dikonversi ke: <strong><?php echo html_escape($auto_values['C4']['nama']); ?></strong>
                                            </p>
                                            <div>
                                                <span class="badge badge-success p-2" style="font-size:1em;">
                                                    <i class="fas fa-check-circle mr-1"></i> Nilai: <?php echo $auto_values['C4']['nilai']; ?>
                                                </span>
                                            </div>
                                        </div>

                                    <?php else: ?>
                                        <!-- C1, C2, C3 — Manual input by technician -->
                                        <div class="form-group">
                                            <label for="kriteria_<?php echo $k->id_kriteria; ?>">
                                                <i class="fas fa-wrench text-primary mr-1"></i>
                                                <?php echo html_escape($k->kode_kriteria . ' - ' . $k->nama_kriteria); ?>
                                                <span class="badge badge-primary ml-1">INPUT TEKNISI</span>
                                            </label>
                                            <select class="form-control" id="kriteria_<?php echo $k->id_kriteria; ?>" name="kriteria_<?php echo $k->id_kriteria; ?>" required>
                                                <option value="">-- Pilih Kondisi --</option>
                                                <?php foreach ($k->sub as $s): ?>
                                                    <?php 
                                                    $selected = '';
                                                    if (isset($existing[$k->id_kriteria]) && $existing[$k->id_kriteria]->id_sub == $s->id_sub) {
                                                        $selected = 'selected';
                                                    }
                                                    ?>
                                                    <option value="<?php echo $s->id_sub; ?>" <?php echo $selected; ?>>
                                                        <?php echo html_escape($s->nama_sub . ' (Nilai: ' . $s->nilai . ')'); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                            <div class="card-footer text-right">
                                <button type="submit" class="btn btn-success btn-lg"><i class="fas fa-save mr-1"></i> Simpan Penilaian</button>
                                <a href="<?php echo site_url('penilaian?id_periode='.$unit->id_periode); ?>" class="btn btn-default btn-lg">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
