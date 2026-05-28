<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="font-weight-bold" style="font-weight: 800; letter-spacing: -0.5px;">Kelola User / Pengguna</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <button type="button" class="btn btn-primary" onclick="openAddUserModal()">
                        <i class="fas fa-plus"></i> Tambah User Baru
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
            <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible" style="border-radius: 10px; border: none; font-weight: 600;">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <i class="fas fa-exclamation-circle mr-1"></i> <?php echo $this->session->flashdata('error'); ?>
            </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <table id="userTable" class="table table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>Role / Hak Akses</th>
                            <th>Tanggal Terdaftar</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $no = 1; foreach ($users as $row): ?>
                            <tr>
                                <td class="font-weight-bold"><?php echo $no++; ?></td>
                                <td class="font-weight-bold text-dark"><?php echo html_escape($row->nama); ?></td>
                                <td><code><?php echo html_escape($row->username); ?></code></td>
                                <td>
                                    <?php if ($row->role === 'admin'): ?>
                                        <span class="badge badge-success">Admin</span>
                                    <?php elseif ($row->role === 'teknisi'): ?>
                                        <span class="badge badge-primary">Teknisi</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">Owner</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted"><?php echo html_escape(date('d-m-Y H:i', strtotime($row->created_at))); ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning btn-edit-user mr-1"
                                            data-id="<?php echo $row->id_user; ?>"
                                            data-nama="<?php echo html_escape($row->nama); ?>"
                                            data-username="<?php echo html_escape($row->username); ?>"
                                            data-role="<?php echo $row->role; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="<?php echo site_url('user/delete/'.$row->id_user); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Anda yakin ingin menghapus user ini?');">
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

<!-- Bootstrap Modal for Add/Edit User -->
<div class="modal fade" id="userModal" tabindex="-1" role="dialog" aria-labelledby="userModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: var(--shadow-lg);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-weight-bold" id="userModalTitle" style="font-weight: 800; font-size: 1.25rem;">Tambah User Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="userForm" method="post" action="">
                <div class="modal-body pt-3">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap user" required>
                    </div>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password baru">
                        <small id="passwordHelp" class="form-text text-muted"></small>
                    </div>
                    <div class="form-group">
                        <label for="role">Hak Akses / Role</label>
                        <select class="form-control" id="role" name="role" required>
                            <option value="admin">Admin (Pengelola Sistem)</option>
                            <option value="teknisi">Teknisi (Penilai Kondisi AC)</option>
                            <option value="owner">Owner (Pengambil Keputusan)</option>
                        </select>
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
        $('#userTable').DataTable({
            responsive: true,
            autoWidth: false
        });
    });

    function openAddUserModal() {
        $('#userModalTitle').text('Tambah User Baru');
        $('#userForm').attr('action', '<?php echo site_url("user/store"); ?>');
        $('#nama').val('');
        $('#username').val('');
        $('#password').val('');
        $('#password').attr('required', true);
        $('#passwordHelp').text('Password wajib diisi untuk pengguna baru.');
        $('#role').val('admin');
        $('#userModal').modal('show');
    }

    $(document).on('click', '.btn-edit-user', function() {
        var id = $(this).data('id');
        var nama = $(this).data('nama');
        var username = $(this).data('username');
        var role = $(this).data('role');
        
        $('#userModalTitle').text('Edit Pengguna');
        $('#userForm').attr('action', '<?php echo site_url("user/update/"); ?>' + id);
        $('#nama').val(nama);
        $('#username').val(username);
        $('#password').val('');
        $('#password').removeAttr('required');
        $('#passwordHelp').text('Biarkan kosong jika tidak ingin mengganti password lama.');
        $('#role').val(role);
        $('#userModal').modal('show');
    });
</script>
