<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="font-weight-bold" style="font-weight: 800; letter-spacing: -0.5px;">Data Sub-Kriteria</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <button type="button" class="btn btn-primary" onclick="openAddSubModal()">
                        <i class="fas fa-plus"></i> Tambah Sub-Kriteria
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
                    <table id="subKriteriaTable" class="table table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Kriteria</th>
                            <th>Nama Sub-Kriteria</th>
                            <th>Nilai / Bobot Nilai</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $no = 1; foreach ($sub_kriteria as $row): ?>
                            <tr>
                                <td class="font-weight-bold"><?php echo $no++; ?></td>
                                <td class="font-weight-medium text-muted"><?php echo html_escape($row->kode_kriteria . ' - ' . $row->nama_kriteria); ?></td>
                                <td class="font-weight-bold text-dark"><?php echo html_escape($row->nama_sub); ?></td>
                                <td><span class="badge badge-primary font-weight-bold"><?php echo html_escape($row->nilai); ?></span></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning btn-edit-sub mr-1"
                                            data-id="<?php echo $row->id_sub; ?>"
                                            data-kriteria="<?php echo $row->id_kriteria; ?>"
                                            data-nama="<?php echo html_escape($row->nama_sub); ?>"
                                            data-nilai="<?php echo $row->nilai; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="<?php echo site_url('sub_kriteria/delete/'.$row->id_sub); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Anda yakin ingin menghapus sub-kriteria ini?');">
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

<!-- Bootstrap Modal for Add/Edit Sub-Kriteria -->
<div class="modal fade" id="subModal" tabindex="-1" role="dialog" aria-labelledby="subModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: var(--shadow-lg);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-weight-bold" id="subModalTitle" style="font-weight: 800; font-size: 1.25rem;">Tambah Sub-Kriteria</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="subForm" method="post" action="">
                <div class="modal-body pt-3">
                    <div class="form-group">
                        <label for="id_kriteria">Kriteria Utama</label>
                        <select class="form-control" id="id_kriteria" name="id_kriteria" required>
                            <option value="">-- Pilih Kriteria --</option>
                            <?php foreach ($kriteria as $k): ?>
                                <option value="<?php echo $k->id_kriteria; ?>">
                                    <?php echo html_escape($k->kode_kriteria . ' - ' . $k->nama_kriteria); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="nama_sub">Nama Sub-Kriteria (Keterangan / Kondisi)</label>
                        <input type="text" class="form-control" id="nama_sub" name="nama_sub" placeholder="Contoh: Sangat Baik, Baik, Kurang Baik" required>
                    </div>
                    <div class="form-group">
                        <label for="nilai">Nilai Konversi (1 - 5 atau Angka Bobot)</label>
                        <input type="number" min="1" max="100" class="form-control" id="nilai" name="nilai" placeholder="Contoh: 5" required>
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
        $('#subKriteriaTable').DataTable({
            responsive: true,
            autoWidth: false,
            order: [[1, 'asc'], [3, 'desc']] // Order by criteria then by score descending
        });
    });

    function openAddSubModal() {
        $('#subModalTitle').text('Tambah Sub-Kriteria');
        $('#subForm').attr('action', '<?php echo site_url("sub_kriteria/store"); ?>');
        $('#id_kriteria').val('');
        $('#nama_sub').val('');
        $('#nilai').val('');
        $('#subModal').modal('show');
    }

    $(document).on('click', '.btn-edit-sub', function() {
        var id = $(this).data('id');
        var kriteria = $(this).data('kriteria');
        var nama = $(this).data('nama');
        var nilai = $(this).data('nilai');
        
        $('#subModalTitle').text('Edit Sub-Kriteria');
        $('#subForm').attr('action', '<?php echo site_url("sub_kriteria/update/"); ?>' + id);
        $('#id_kriteria').val(kriteria);
        $('#nama_sub').val(nama);
        $('#nilai').val(nilai);
        $('#subModal').modal('show');
    });
</script>
