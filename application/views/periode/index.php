<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$role = $this->session->userdata('role');
?>
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Periode Penilaian</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <?php if ($role === 'admin'): ?>
                        <a href="<?php echo site_url('periode/create'); ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Buat Periode Baru
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <?php echo $this->session->flashdata('success'); ?>
            </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body p-0">
                    <table id="periodeTable" class="table table-bordered table-hover mb-0">
                        <thead class="thead-dark">
                        <tr>
                            <th style="width:50px">#</th>
                            <th>Nama Periode</th>
                            <th>Tanggal</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Jumlah Unit AC</th>
                            <th style="width:220px">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $no = 1; foreach ($periode as $row): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><strong><?php echo html_escape($row->nama_periode); ?></strong></td>
                                <td>
                                    <small>
                                        <i class="fas fa-calendar-alt text-muted mr-1"></i>
                                        <?php echo date('d/m/Y', strtotime($row->tanggal_mulai)); ?>
                                        &mdash;
                                        <?php echo date('d/m/Y', strtotime($row->tanggal_selesai)); ?>
                                    </small>
                                </td>
                                <td class="text-center">
                                    <?php if ($row->status === 'draft'): ?>
                                        <span class="badge badge-secondary"><i class="fas fa-edit mr-1"></i>Draft</span>
                                    <?php elseif ($row->status === 'proses'): ?>
                                        <span class="badge badge-success"><i class="fas fa-spinner fa-spin mr-1"></i>Aktif</span>
                                    <?php else: ?>
                                        <span class="badge badge-primary"><i class="fas fa-check-circle mr-1"></i>Selesai</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-info badge-pill" style="font-size:1em;">
                                        <?php echo $row->jumlah_unit; ?> unit
                                    </span>
                                </td>
                                <td>
                                    <a href="<?php echo site_url('periode/detail/'.$row->id_periode); ?>" class="btn btn-sm btn-info" title="Lihat Detail & Unit AC">
                                        <i class="fas fa-eye mr-1"></i> Detail
                                    </a>
                                    <?php if ($role === 'admin'): ?>
                                        <a href="<?php echo site_url('periode/edit/'.$row->id_periode); ?>" class="btn btn-sm btn-warning" title="Edit Periode">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?php echo site_url('periode/delete/'.$row->id_periode); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus periode ini beserta semua unit AC-nya?');" title="Hapus Periode">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
<script>
$(function(){
    $('#periodeTable').DataTable({ responsive:true, autoWidth:false });
});
</script>
