<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Pengecekan & Penilaian Unit AC</h1>
                </div>
            </div>
        </div>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <?php echo $this->session->flashdata('success'); ?>
            </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <?php echo $this->session->flashdata('error'); ?>
            </div>
            <?php endif; ?>
            
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-filter mr-1"></i> Filter Periode</h3>
                </div>
                <div class="card-body">
                    <form method="get" action="<?php echo site_url('penilaian'); ?>" class="form-inline">
                        <label class="mr-2" for="id_periode">Pilih Periode:</label>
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

            <div class="card">
                <div class="card-body">
                    <?php if (empty($unit)): ?>
                        <div class="alert alert-warning text-center">
                            Tidak ada unit AC bekas di bawah periode penilaian yang dipilih.
                        </div>
                    <?php else: ?>
                        <table id="penilaianTable" class="table table-bordered table-striped table-hover">
                            <thead class="thead-dark">
                            <tr>
                                <th>#</th>
                                <th>Kode Unit</th>
                                <th>Merk & Spesifikasi</th>
                                <th>Penjual</th>
                                <th>Harga Penawaran</th>
                                <th>Status Pengecekan</th>
                                <th>Aksi</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $no = 1; foreach ($unit as $row): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><span class="badge badge-secondary"><?php echo html_escape($row->kode_unit); ?></span></td>
                                    <td>
                                        <strong><?php echo html_escape($row->merk); ?></strong><br>
                                        <small class="text-muted">
                                            PK: <?php echo html_escape($row->pk); ?> | Tipe: <?php echo html_escape($row->tipe_ac); ?> | Freon: <?php echo html_escape($row->freon); ?> | Tahun: <?php echo html_escape($row->tahun_produksi); ?>
                                        </small>
                                    </td>
                                    <td><?php echo html_escape($row->nama_penjual); ?></td>
                                    <td>Rp <?php echo number_format($row->harga_penawaran, 0, ',', '.'); ?></td>
                                    <td>
                                        <?php if ($row->is_assessed): ?>
                                            <span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i> Sudah Dinilai</span>
                                        <?php else: ?>
                                            <span class="badge badge-warning"><i class="fas fa-exclamation-triangle mr-1"></i> Belum Dinilai</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($row->is_assessed): ?>
                                            <a href="<?php echo site_url('penilaian/input/'.$row->id_unit); ?>" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit mr-1"></i> Edit Penilaian
                                            </a>
                                        <?php else: ?>
                                            <a href="<?php echo site_url('penilaian/input/'.$row->id_unit); ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-tools mr-1"></i> Input Penilaian
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>
<script>
    $(function () {
        $('#penilaianTable').DataTable({
            responsive: true,
            autoWidth: false
        });
    });
</script>
