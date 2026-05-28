<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="font-weight-bold" style="font-weight: 800; letter-spacing: -0.5px;">Data Penjual</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <button type="button" class="btn btn-primary" onclick="openAddPenjualModal()">
                        <i class="fas fa-plus"></i> Tambah Penjual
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
                    <table id="penjualTable" class="table table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Penjual</th>
                            <th>No. HP / WhatsApp</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $no = 1; foreach ($penjual as $row): ?>
                            <tr>
                                <td class="font-weight-bold"><?php echo $no++; ?></td>
                                <td class="font-weight-bold text-dark"><?php echo html_escape($row->nama_penjual); ?></td>
                                <td class="font-weight-medium text-dark">
                                    <i class="fab fa-whatsapp text-success mr-1 text-sm"></i>
                                    <?php echo html_escape($row->no_hp); ?>
                                </td>
                                <td class="text-muted"><?php echo html_escape($row->alamat); ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning btn-edit-penjual mr-1"
                                            data-id="<?php echo $row->id_penjual; ?>"
                                            data-nama="<?php echo html_escape($row->nama_penjual); ?>"
                                            data-hp="<?php echo html_escape($row->no_hp); ?>"
                                            data-alamat="<?php echo html_escape($row->alamat); ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="<?php echo site_url('penjual/delete/'.$row->id_penjual); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Anda yakin ingin menghapus penjual ini?');">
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

<!-- Bootstrap Modal for Add/Edit Penjual -->
<div class="modal fade" id="penjualModal" tabindex="-1" role="dialog" aria-labelledby="penjualModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: var(--shadow-lg);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-weight-bold" id="penjualModalTitle" style="font-weight: 800; font-size: 1.25rem;">Tambah Penjual</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="penjualForm" method="post" action="">
                <div class="modal-body pt-3">
                    <div class="form-group">
                        <label for="nama_penjual">Nama Penjual</label>
                        <input type="text" class="form-control" id="nama_penjual" name="nama_penjual" placeholder="Masukkan nama toko/penjual" required>
                    </div>
                    <div class="form-group">
                        <label for="no_hp">No. HP / WhatsApp</label>
                        <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="Contoh: 08123456789" required>
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat Lengkap</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap penjual" required></textarea>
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
        $('#penjualTable').DataTable({
            responsive: true,
            autoWidth: false
        });
    });

    function openAddPenjualModal() {
        $('#penjualModalTitle').text('Tambah Penjual');
        $('#penjualForm').attr('action', '<?php echo site_url("penjual/store"); ?>');
        $('#nama_penjual').val('');
        $('#no_hp').val('');
        $('#alamat').val('');
        $('#penjualModal').modal('show');
    }

    $(document).on('click', '.btn-edit-penjual', function() {
        var id = $(this).data('id');
        var nama = $(this).data('nama');
        var hp = $(this).data('hp');
        var alamat = $(this).data('alamat');
        
        $('#penjualModalTitle').text('Edit Penjual');
        $('#penjualForm').attr('action', '<?php echo site_url("penjual/update/"); ?>' + id);
        $('#nama_penjual').val(nama);
        $('#no_hp').val(hp);
        $('#alamat').val(alamat);
        $('#penjualModal').modal('show');
    });
</script>
