<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><?php echo isset($unit) ? 'Edit Unit AC Bekas' : 'Tambah Unit AC Bekas'; ?></h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="<?php echo site_url('unit_ac'); ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <?php if (validation_errors()): ?>
                <div class="alert alert-danger">
                    <?php echo validation_errors(); ?>
                </div>
            <?php endif; ?>
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Form <?php echo isset($unit) ? 'Edit' : 'Tambah'; ?> Unit AC Bekas</h3>
                </div>
                <?php
                $action = isset($unit)
                    ? site_url('unit_ac/update/'.$unit->id_unit)
                    : site_url('unit_ac/store');
                ?>
                <form role="form" method="post" action="<?php echo $action; ?>">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="kode_unit">Kode Unit AC</label>
                                    <input type="text" class="form-control" id="kode_unit" name="kode_unit" placeholder="Contoh: AC-001" value="<?php echo set_value('kode_unit', isset($unit) ? $unit->kode_unit : ''); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="merk">Merk / Brand</label>
                                    <input type="text" class="form-control" id="merk" name="merk" placeholder="Contoh: Daikin, Sharp, Panasonic" value="<?php echo set_value('merk', isset($unit) ? $unit->merk : ''); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="pk">Ukuran PK</label>
                                    <select class="form-control" id="pk" name="pk" required>
                                        <option value="">-- Pilih PK --</option>
                                        <option value="0.5" <?php echo set_select('pk', '0.5', isset($unit) && $unit->pk == '0.5'); ?>>0.5 (1/2 PK)</option>
                                        <option value="0.75" <?php echo set_select('pk', '0.75', isset($unit) && $unit->pk == '0.75'); ?>>0.75 (3/4 PK)</option>
                                        <option value="1" <?php echo set_select('pk', '1', isset($unit) && $unit->pk == '1'); ?>>1 (1 PK)</option>
                                        <option value="1.5" <?php echo set_select('pk', '1.5', isset($unit) && $unit->pk == '1.5'); ?>>1.5 (1 1/2 PK)</option>
                                        <option value="2" <?php echo set_select('pk', '2', isset($unit) && $unit->pk == '2'); ?>>2 (2 PK)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="tipe_ac">Tipe AC</label>
                                    <input type="text" class="form-control" id="tipe_ac" name="tipe_ac" placeholder="Contoh: Standard, Inverter, Low Watt" value="<?php echo set_value('tipe_ac', isset($unit) ? $unit->tipe_ac : ''); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="freon">Jenis Freon</label>
                                    <input type="text" class="form-control" id="freon" name="freon" placeholder="Contoh: R32, R410a, R22" value="<?php echo set_value('freon', isset($unit) ? $unit->freon : ''); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="tahun_produksi">Tahun Produksi</label>
                                    <input type="number" min="1990" max="2100" class="form-control" id="tahun_produksi" name="tahun_produksi" placeholder="Contoh: 2020" value="<?php echo set_value('tahun_produksi', isset($unit) ? $unit->tahun_produksi : ''); ?>" required>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="harga_penawaran">Harga Penawaran (Rupiah)</label>
                                    <input type="number" class="form-control" id="harga_penawaran" name="harga_penawaran" placeholder="Contoh: 1200000" value="<?php echo set_value('harga_penawaran', isset($unit) ? $unit->harga_penawaran : ''); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="estimasi_service">Estimasi Biaya Service / Perbaikan (Rupiah)</label>
                                    <input type="number" class="form-control" id="estimasi_service" name="estimasi_service" placeholder="Contoh: 150000" value="<?php echo set_value('estimasi_service', isset($unit) ? $unit->estimasi_service : ''); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="estimasi_jual">Estimasi Harga Jual Kembali (Rupiah)</label>
                                    <input type="number" class="form-control" id="estimasi_jual" name="estimasi_jual" placeholder="Contoh: 1800000" value="<?php echo set_value('estimasi_jual', isset($unit) ? $unit->estimasi_jual : ''); ?>" required>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="id_penjual">Penjual / Supplier</label>
                                    <select class="form-control" id="id_penjual" name="id_penjual" required>
                                        <option value="">-- Pilih Penjual --</option>
                                        <?php foreach ($penjual as $pj): ?>
                                            <option value="<?php echo $pj->id_penjual; ?>" <?php echo set_select('id_penjual', $pj->id_penjual, isset($unit) && $unit->id_penjual == $pj->id_penjual); ?>>
                                                <?php echo html_escape($pj->nama_penjual . ' (' . $pj->no_hp . ')'); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="id_periode">Periode Penilaian</label>
                                    <select class="form-control" id="id_periode" name="id_periode" required>
                                        <option value="">-- Pilih Periode Penilaian --</option>
                                        <?php foreach ($periode as $pr): ?>
                                            <option value="<?php echo $pr->id_periode; ?>" <?php echo set_select('id_periode', $pr->id_periode, isset($unit) && $unit->id_periode == $pr->id_periode); ?>>
                                                <?php echo html_escape($pr->nama_periode); ?> [<?php echo strtoupper($pr->status); ?>]
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
                        <a href="<?php echo site_url('unit_ac'); ?>" class="btn btn-default">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
