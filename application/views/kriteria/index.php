<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="font-weight-bold" style="font-weight: 800; letter-spacing: -0.5px;">Data Kriteria</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <button type="button" class="btn btn-primary" onclick="openAddKriteriaModal()">
                        <i class="fas fa-plus"></i> Tambah Kriteria
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible" style="border-radius: 10px; border: none; font-weight: 600;">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <i class="fas fa-check-circle mr-1"></i> <?php echo $this->session->flashdata('success'); ?>
            </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <table id="kriteriaTable" class="table table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Kode</th>
                            <th>Nama Kriteria</th>
                            <th>Jenis</th>
                            <th>Bobot</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $no = 1; foreach ($kriteria as $row): ?>
                            <tr>
                                <td class="font-weight-bold"><?php echo $no++; ?></td>
                                <td><span class="badge badge-secondary"><?php echo html_escape($row->kode_kriteria); ?></span></td>
                                <td class="font-weight-bold text-dark"><?php echo html_escape($row->nama_kriteria); ?></td>
                                <td>
                                    <?php if ($row->tipe === 'benefit'): ?>
                                        <span class="badge badge-success">Benefit</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Cost</span>
                                    <?php endif; ?>
                                </td>
                                <td class="font-weight-bold text-dark"><?php echo html_escape($row->bobot); ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning btn-edit-kriteria mr-1"
                                            data-id="<?php echo $row->id_kriteria; ?>"
                                            data-kode="<?php echo html_escape($row->kode_kriteria); ?>"
                                            data-nama="<?php echo html_escape($row->nama_kriteria); ?>"
                                            data-tipe="<?php echo $row->tipe; ?>"
                                            data-bobot="<?php echo $row->bobot; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="<?php echo site_url('kriteria/delete/'.$row->id_kriteria); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Anda yakin ingin menghapus kriteria ini?');">
                                        <i class="fas fa-trash"></i>
                                    </a>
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

<!-- Bootstrap Modal for Add/Edit Kriteria -->
<div class="modal fade" id="kriteriaModal" tabindex="-1" role="dialog" aria-labelledby="kriteriaModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: var(--shadow-lg);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-weight-bold" id="kriteriaModalTitle" style="font-weight: 800; font-size: 1.25rem;">Tambah Kriteria</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="kriteriaForm" method="post" action="">
                <div class="modal-body pt-3">
                    <div class="form-group">
                        <label for="kode_kriteria">Kode Kriteria</label>
                        <input type="text" class="form-control" id="kode_kriteria" name="kode_kriteria" placeholder="Contoh: C1" required>
                    </div>
                    <div class="form-group">
                        <label for="nama_kriteria">Nama Kriteria</label>
                        <input type="text" class="form-control" id="nama_kriteria" name="nama_kriteria" placeholder="Masukkan nama kriteria" required>
                    </div>
                    <div class="form-group">
                        <label for="tipe">Jenis</label>
                        <select class="form-control" id="tipe" name="tipe" required>
                            <option value="benefit">Benefit</option>
                            <option value="cost">Cost</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="bobot">Bobot</label>
                        <input type="number" step="0.01" min="0" max="100" class="form-control" id="bobot" name="bobot" placeholder="Contoh: 0.25 atau 25" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 pb-4">
                    <button type="button" class="btn btn-secondary px-4" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success px-4"><i class="fas fa-save mr-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(function () {
        $('#kriteriaTable').DataTable({
            responsive: true,
            autoWidth: false
        });
    });

    function openAddKriteriaModal() {
        $('#kriteriaModalTitle').text('Tambah Kriteria');
        $('#kriteriaForm').attr('action', '<?php echo site_url("kriteria/store"); ?>');
        $('#kode_kriteria').val('');
        $('#nama_kriteria').val('');
        $('#tipe').val('benefit');
        $('#bobot').val('');
        $('#kriteriaModal').modal('show');
    }

    $(document).on('click', '.btn-edit-kriteria', function() {
        var id = $(this).data('id');
        var kode = $(this).data('kode');
        var nama = $(this).data('nama');
        var tipe = $(this).data('tipe');
        var bobot = $(this).data('bobot');
        
        $('#kriteriaModalTitle').text('Edit Kriteria');
        $('#kriteriaForm').attr('action', '<?php echo site_url("kriteria/update/"); ?>' + id);
        $('#kode_kriteria').val(kode);
        $('#nama_kriteria').val(nama);
        $('#tipe').val(tipe);
        $('#bobot').val(bobot);
        $('#kriteriaModal').modal('show');
    });
</script>
