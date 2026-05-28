<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><?php echo isset($periode) ? 'Edit Periode' : 'Tambah Periode Baru'; ?></h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="<?php echo site_url('periode'); ?>" class="btn btn-secondary">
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
                    <h3 class="card-title">Form <?php echo isset($periode) ? 'Edit' : 'Tambah'; ?> Periode Penilaian</h3>
                </div>
                <?php
                $action = isset($periode)
                    ? site_url('periode/update/'.$periode->id_periode)
                    : site_url('periode/store');
                ?>
                <form role="form" method="post" action="<?php echo $action; ?>">
                    <div class="card-body">
                        <div class="form-group">
                            <label for="nama_periode">Nama Periode Penilaian</label>
                            <input type="text" class="form-control" id="nama_periode" name="nama_periode" placeholder="Contoh: Penilaian AC Bekas Triwulan I - 2026" value="<?php echo set_value('nama_periode', isset($periode) ? $periode->nama_periode : ''); ?>" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_mulai">Tanggal Mulai</label>
                                    <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" value="<?php echo set_value('tanggal_mulai', isset($periode) ? $periode->tanggal_mulai : ''); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_selesai">Tanggal Selesai</label>
                                    <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" value="<?php echo set_value('tanggal_selesai', isset($periode) ? $periode->tanggal_selesai : ''); ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="status">Status Periode</label>
                            <select class="form-control" id="status" name="status" required>
                                <option value="draft" <?php echo set_select('status', 'draft', isset($periode) && $periode->status == 'draft'); ?>>Draft</option>
                                <option value="proses" <?php echo set_select('status', 'proses', isset($periode) && $periode->status == 'proses'); ?>>Sedang Berjalan (Aktif)</option>
                                <option value="selesai" <?php echo set_select('status', 'selesai', isset($periode) && $periode->status == 'selesai'); ?>>Selesai</option>
                            </select>
                            <small class="form-text text-muted">Perhatian: Hanya diperbolehkan ada satu periode berstatus <strong>Sedang Berjalan (Aktif)</strong> di dalam sistem. Jika mengaktifkan periode ini, periode aktif lainnya akan otomatis diubah statusnya menjadi Selesai.</small>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
                        <a href="<?php echo site_url('periode'); ?>" class="btn btn-default">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
