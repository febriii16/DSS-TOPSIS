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
                    <h1>Data Unit AC Bekas</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <?php if ($role === 'admin'): ?>
                        <a href="<?php echo site_url('unit_ac/create'); ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Unit AC
                        </a>
                    <?php endif; ?>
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
            <div class="card">
                <div class="card-body">
                    <table id="unitTable" class="table table-bordered table-striped table-hover">
                        <thead class="thead-dark">
                        <tr>
                            <th>#</th>
                            <th>Kode Unit</th>
                            <th>Merk & Spesifikasi</th>
                            <th>Penjual</th>
                            <th>Harga Penawaran</th>
                            <th>Est. Service</th>
                            <th>Est. Jual Kembali</th>
                            <th>Periode</th>
                            <?php if ($role === 'admin'): ?>
                                <th>Aksi</th>
                            <?php endif; ?>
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
                                <td>Rp <?php echo number_format($row->estimasi_service, 0, ',', '.'); ?></td>
                                <td>Rp <?php echo number_format($row->estimasi_jual, 0, ',', '.'); ?></td>
                                <td><span class="badge badge-info"><?php echo html_escape($row->nama_periode); ?></span></td>
                                <?php if ($role === 'admin'): ?>
                                    <td>
                                        <a href="<?php echo site_url('unit_ac/edit/'.$row->id_unit); ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                        <a href="<?php echo site_url('unit_ac/delete/'.$row->id_unit); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Anda yakin ingin menghapus?');"><i class="fas fa-trash"></i></a>
                                    </td>
                                <?php endif; ?>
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
    $(function () {
        $('#unitTable').DataTable({
            responsive: true,
            autoWidth: false
        });
    });
</script>
