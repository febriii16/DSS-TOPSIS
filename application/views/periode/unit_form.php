<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$is_edit = isset($unit);
$title = $is_edit ? 'Edit Unit AC' : 'Tambah Unit AC';
?>
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        <i class="fas fa-wind text-info mr-2"></i>
                        <?php echo $title; ?>
                    </h1>
                    <small class="text-muted">
                        Periode: <strong><?php echo html_escape($periode->nama_periode); ?></strong>
                    </small>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="<?php echo site_url('periode/detail/'.$periode->id_periode); ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali ke Detail Periode
                    </a>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <?php if (validation_errors()): ?>
                <div class="alert alert-danger">
                    <?php echo validation_errors(); ?>
                </div>
            <?php endif; ?>

            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">Form <?php echo $title; ?></h3>
                </div>
                <?php
                $action = $is_edit
                    ? site_url('periode/update_unit/'.$periode->id_periode.'/'.$unit->id_unit)
                    : site_url('periode/store_unit/'.$periode->id_periode);
                ?>
                <form role="form" method="post" action="<?php echo $action; ?>">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="kode_unit">Kode Unit <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="kode_unit" name="kode_unit"
                                           placeholder="Contoh: AC-001"
                                           value="<?php echo set_value('kode_unit', $is_edit ? $unit->kode_unit : ''); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="merk">Merk AC <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="merk" name="merk"
                                           placeholder="Contoh: Daikin, Panasonic"
                                           value="<?php echo set_value('merk', $is_edit ? $unit->merk : ''); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="tipe_ac">Tipe AC</label>
                                    <select class="form-control" id="tipe_ac" name="tipe_ac">
                                        <option value="Split" <?php echo set_select('tipe_ac', 'Split', $is_edit && $unit->tipe_ac == 'Split'); ?>>Split</option>
                                        <option value="Cassette" <?php echo set_select('tipe_ac', 'Cassette', $is_edit && $unit->tipe_ac == 'Cassette'); ?>>Cassette</option>
                                        <option value="Standing" <?php echo set_select('tipe_ac', 'Standing', $is_edit && $unit->tipe_ac == 'Standing'); ?>>Standing Floor</option>
                                        <option value="Window" <?php echo set_select('tipe_ac', 'Window', $is_edit && $unit->tipe_ac == 'Window'); ?>>Window</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="pk">PK (Daya) <span class="text-danger">*</span></label>
                                    <select class="form-control" id="pk" name="pk" required>
                                        <option value="">-- Pilih PK --</option>
                                        <?php
                                        $pk_options = ['0.5','0.75','1','1.5','2','2.5','3','5'];
                                        foreach ($pk_options as $pk_val):
                                        ?>
                                            <option value="<?php echo $pk_val; ?>" <?php echo set_select('pk', $pk_val, $is_edit && $unit->pk == $pk_val); ?>><?php echo $pk_val; ?> PK</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="freon">Jenis Freon</label>
                                    <select class="form-control" id="freon" name="freon">
                                        <option value="R22" <?php echo set_select('freon', 'R22', $is_edit && $unit->freon == 'R22'); ?>>R22</option>
                                        <option value="R32" <?php echo set_select('freon', 'R32', $is_edit && $unit->freon == 'R32'); ?>>R32</option>
                                        <option value="R410A" <?php echo set_select('freon', 'R410A', $is_edit && $unit->freon == 'R410A'); ?>>R410A</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="tahun_produksi">Tahun Produksi</label>
                                    <input type="number" class="form-control" id="tahun_produksi" name="tahun_produksi"
                                           placeholder="2020" min="2000" max="<?php echo date('Y'); ?>"
                                           value="<?php echo set_value('tahun_produksi', $is_edit ? $unit->tahun_produksi : ''); ?>">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="id_penjual">Penjual <span class="text-danger">*</span></label>
                                    <select class="form-control" id="id_penjual" name="id_penjual" required>
                                        <option value="">-- Pilih Penjual --</option>
                                        <?php foreach ($penjual as $p): ?>
                                            <option value="<?php echo $p->id_penjual; ?>"
                                                <?php echo set_select('id_penjual', $p->id_penjual, $is_edit && $unit->id_penjual == $p->id_penjual); ?>>
                                                <?php echo html_escape($p->nama_penjual); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <hr>
                        <h5 class="text-muted"><i class="fas fa-money-bill-wave mr-2"></i>Informasi Harga</h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="harga_penawaran">Harga Penawaran (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="harga_penawaran" name="harga_penawaran"
                                           placeholder="0" min="0"
                                           value="<?php echo set_value('harga_penawaran', $is_edit ? $unit->harga_penawaran : ''); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="estimasi_service">Estimasi Biaya Service (Rp)</label>
                                    <input type="number" class="form-control" id="estimasi_service" name="estimasi_service"
                                           placeholder="0" min="0"
                                           value="<?php echo set_value('estimasi_service', $is_edit ? $unit->estimasi_service : ''); ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="estimasi_jual">Estimasi Harga Jual Kembali (Rp)</label>
                                    <input type="number" class="form-control" id="estimasi_jual" name="estimasi_jual"
                                           placeholder="0" min="0"
                                           value="<?php echo set_value('estimasi_jual', $is_edit ? $unit->estimasi_jual : ''); ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-success"><i class="fas fa-save mr-1"></i> Simpan</button>
                        <a href="<?php echo site_url('periode/detail/'.$periode->id_periode); ?>" class="btn btn-default">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
