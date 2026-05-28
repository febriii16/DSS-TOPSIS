<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="font-weight-bold" style="font-weight: 800; letter-spacing: -0.5px;">Harga Referensi</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <button type="button" class="btn btn-primary" onclick="openAddHargaModal()">
                        <i class="fas fa-plus"></i> Tambah Referensi Harga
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
                    <table id="hargaRefTable" class="table table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Ukuran PK</th>
                            <th>Harga Minimum</th>
                            <th>Harga Maksimum</th>
                            <th>Nilai Konversi (Score)</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $no = 1; foreach ($harga_referensi as $row): ?>
                            <tr>
                                <td class="font-weight-bold"><?php echo $no++; ?></td>
                                <td><span class="badge badge-info font-weight-bold"><?php echo html_escape($row->pk); ?> PK</span></td>
                                <td class="font-weight-bold text-dark">Rp <?php echo number_format($row->harga_min, 0, ',', '.'); ?></td>
                                <td class="font-weight-bold text-dark">Rp <?php echo number_format($row->harga_max, 0, ',', '.'); ?></td>
                                <td><span class="badge badge-success font-weight-bold"><?php echo html_escape($row->nilai); ?></span></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning btn-edit-harga mr-1"
                                            data-id="<?php echo $row->id_harga; ?>"
                                            data-pk="<?php echo html_escape($row->pk); ?>"
                                            data-min="<?php echo $row->harga_min; ?>"
                                            data-max="<?php echo $row->harga_max; ?>"
                                            data-nilai="<?php echo $row->nilai; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="<?php echo site_url('harga_referensi/delete/'.$row->id_harga); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Anda yakin ingin menghapus referensi harga ini?');">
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

<!-- Bootstrap Modal for Add/Edit Harga Referensi -->
<div class="modal fade" id="hargaModal" tabindex="-1" role="dialog" aria-labelledby="hargaModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: var(--shadow-lg);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-weight-bold" id="hargaModalTitle" style="font-weight: 800; font-size: 1.25rem;">Tambah Referensi Harga</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="hargaForm" method="post" action="">
                <div class="modal-body pt-3">
                    <div class="form-group">
                        <label for="pk">Ukuran PK AC</label>
                        <select class="form-control" id="pk" name="pk" required>
                            <option value="0.5">0.5 PK</option>
                            <option value="0.75">0.75 PK</option>
                            <option value="1">1 PK</option>
                            <option value="1.5">1.5 PK</option>
                            <option value="2">2 PK</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="harga_min">Harga Minimum (Rp)</label>
                        <input type="number" min="0" class="form-control" id="harga_min" name="harga_min" placeholder="Contoh: 1500000" required>
                    </div>
                    <div class="form-group">
                        <label for="harga_max">Harga Maksimum (Rp)</label>
                        <input type="number" min="0" class="form-control" id="harga_max" name="harga_max" placeholder="Contoh: 2500000" required>
                    </div>
                    <div class="form-group">
                        <label for="nilai">Nilai Konversi (1 - 5)</label>
                        <input type="number" min="1" max="5" class="form-control" id="nilai" name="nilai" placeholder="Contoh: 4" required>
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
        $('#hargaRefTable').DataTable({
            responsive: true,
            autoWidth: false,
            order: [[1, 'asc'], [4, 'desc']]
        });
    });

    function openAddHargaModal() {
        $('#hargaModalTitle').text('Tambah Referensi Harga');
        $('#hargaForm').attr('action', '<?php echo site_url("harga_referensi/store"); ?>');
        $('#pk').val('0.5');
        $('#harga_min').val('');
        $('#harga_max').val('');
        $('#nilai').val('');
        $('#hargaModal').modal('show');
    }

    $(document).on('click', '.btn-edit-harga', function() {
        var id = $(this).data('id');
        var pk = $(this).data('pk');
        var min = $(this).data('min');
        var max = $(this).data('max');
        var nilai = $(this).data('nilai');
        
        $('#hargaModalTitle').text('Edit Referensi Harga');
        $('#hargaForm').attr('action', '<?php echo site_url("harga_referensi/update/"); ?>' + id);
        $('#pk').val(pk);
        $('#harga_min').val(min);
        $('#harga_max').val(max);
        $('#nilai').val(nilai);
        $('#hargaModal').modal('show');
    });
</script>
