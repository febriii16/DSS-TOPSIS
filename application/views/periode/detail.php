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
                    <h1>
                        <i class="fas fa-calendar-alt text-primary mr-2"></i>
                        Detail Periode Penilaian
                    </h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="<?php echo site_url('periode'); ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <i class="icon fas fa-check"></i> <?php echo $this->session->flashdata('success'); ?>
            </div>
            <?php endif; ?>

            <!-- ============================== -->
            <!-- MASTER: Periode Info Card      -->
            <!-- ============================== -->
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info-circle mr-2"></i>Informasi Periode</h3>
                    <?php if ($role === 'admin'): ?>
                    <div class="card-tools">
                        <a href="<?php echo site_url('periode/edit/'.$periode->id_periode); ?>" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit mr-1"></i> Edit Periode
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <strong class="text-muted">Nama Periode</strong>
                            <p class="lead"><?php echo html_escape($periode->nama_periode); ?></p>
                        </div>
                        <div class="col-md-3">
                            <strong class="text-muted">Tanggal</strong>
                            <p>
                                <i class="fas fa-calendar mr-1 text-muted"></i>
                                <?php echo date('d M Y', strtotime($periode->tanggal_mulai)); ?>
                                <span class="text-muted mx-1">s/d</span>
                                <?php echo date('d M Y', strtotime($periode->tanggal_selesai)); ?>
                            </p>
                        </div>
                        <div class="col-md-2">
                            <strong class="text-muted">Status</strong>
                            <p>
                                <?php if ($periode->status === 'draft'): ?>
                                    <span class="badge badge-secondary badge-lg p-2"><i class="fas fa-edit mr-1"></i>Draft</span>
                                <?php elseif ($periode->status === 'proses'): ?>
                                    <span class="badge badge-success badge-lg p-2"><i class="fas fa-spinner fa-spin mr-1"></i>Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-primary badge-lg p-2"><i class="fas fa-check-circle mr-1"></i>Selesai</span>
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="col-md-3">
                            <strong class="text-muted">Total Unit AC</strong>
                            <p>
                                <span class="badge badge-info p-2" style="font-size:1.1em;">
                                    <i class="fas fa-wind mr-1"></i><?php echo count($unit); ?> Unit AC
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============================== -->
            <!-- DETAIL: Child Unit AC Table    -->
            <!-- ============================== -->
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-wind mr-2"></i>Data Unit AC dalam Periode Ini</h3>
                    <?php if ($role === 'admin'): ?>
                    <div class="card-tools">
                        <a href="<?php echo site_url('periode/add_unit/'.$periode->id_periode); ?>" class="btn btn-sm btn-success">
                            <i class="fas fa-plus mr-1"></i> Tambah Unit AC
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($unit)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada unit AC dalam periode ini.</p>
                            <?php if ($role === 'admin'): ?>
                                <a href="<?php echo site_url('periode/add_unit/'.$periode->id_periode); ?>" class="btn btn-success">
                                    <i class="fas fa-plus mr-1"></i> Tambah Unit AC Pertama
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <table id="unitTable" class="table table-bordered table-hover mb-0">
                            <thead class="thead-light">
                            <tr>
                                <th style="width:40px">#</th>
                                <th>Kode</th>
                                <th>Merk</th>
                                <th>Tipe</th>
                                <th>PK</th>
                                <th>Freon</th>
                                <th>Tahun</th>
                                <th class="text-right">Harga Penawaran</th>
                                <th>Penjual</th>
                                <th class="text-center">Status Penilaian</th>
                                <th style="width:180px">Aksi</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $no = 1; foreach ($unit as $row): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><code><?php echo html_escape($row->kode_unit); ?></code></td>
                                    <td><strong><?php echo html_escape($row->merk); ?></strong></td>
                                    <td><?php echo html_escape($row->tipe_ac); ?></td>
                                    <td><?php echo html_escape($row->pk); ?></td>
                                    <td><?php echo html_escape($row->freon); ?></td>
                                    <td><?php echo html_escape($row->tahun_produksi); ?></td>
                                    <td class="text-right">Rp <?php echo number_format($row->harga_penawaran, 0, ',', '.'); ?></td>
                                    <td><?php echo html_escape($row->nama_penjual); ?></td>
                                    <td class="text-center">
                                        <?php if ($row->is_assessed): ?>
                                            <span class="badge badge-success"><i class="fas fa-check mr-1"></i>Sudah Dinilai</span>
                                        <?php else: ?>
                                            <span class="badge badge-warning"><i class="fas fa-clock mr-1"></i>Belum Dinilai</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($role === 'admin' || $role === 'teknisi'): ?>
                                            <a href="<?php echo site_url('penilaian/input/'.$row->id_unit); ?>" class="btn btn-sm btn-primary" title="Input Penilaian">
                                                <i class="fas fa-clipboard-check"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($role === 'admin'): ?>
                                            <a href="<?php echo site_url('periode/edit_unit/'.$periode->id_periode.'/'.$row->id_unit); ?>" class="btn btn-sm btn-warning" title="Edit Unit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?php echo site_url('periode/delete_unit/'.$periode->id_periode.'/'.$row->id_unit); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus unit AC ini?');" title="Hapus Unit">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
                <?php if (!empty($unit)): ?>
                <div class="card-footer text-right">
                    <small class="text-muted">
                        Total <?php echo count($unit); ?> unit AC &bull;
                        <?php
                        $assessed = 0;
                        foreach ($unit as $u) { if ($u->is_assessed) $assessed++; }
                        echo $assessed;
                        ?> sudah dinilai,
                        <?php echo count($unit) - $assessed; ?> belum dinilai
                    </small>
                </div>
                <?php endif; ?>
            </div>

            <!-- Quick navigation -->
            <?php if (!empty($unit) && $role === 'admin'): ?>
            <div class="row">
                <div class="col-md-6">
                    <div class="info-box bg-info">
                        <span class="info-box-icon"><i class="fas fa-calculator"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Perhitungan TOPSIS</span>
                            <span class="info-box-number">Hitung ranking untuk periode ini</span>
                            <a href="<?php echo site_url('topsis?id_periode='.$periode->id_periode); ?>" class="text-white">
                                <small>Jalankan Perhitungan <i class="fas fa-arrow-right ml-1"></i></small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>
</div>
<script>
$(function(){
    $('#unitTable').DataTable({ responsive:true, autoWidth:false });
});
</script>
