<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="<?= base_url('assets/img/logo.png') ?>" type="image/x-icon">
    <?= view('partials/app_shell_styles') ?>
    <style>
        .table thead {
            background-color: #628ECB;
            color: #fff;
        }

        input.form-control,
        select.form-select {
            box-shadow: none !important;
        }

        .btn-group-mobile {
            display: flex;
            flex-direction: row;
            gap: 8px;
        }

        @media (max-width: 576px) {
            .btn-group-mobile {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 8px;
                width: 100%;
            }

            .btn-group-mobile .btn {
                min-height: 44px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
            }
        }

        .dropdown-toggle::after {
            display: none;
        }

        .table td {
            vertical-align: middle;
        }

        .dropdown-menu {
            min-width: 140px;
        }
    </style>
</head>

<body>
    <?php $siswa = $siswa ?? []; ?>
    <?= view('partials/app_nav', ['role' => 'admin']) ?>

    <main class="container py-3 py-md-2">
        <div class="d-md-flex justify-content-between align-items-center mb-3">
            <h4 class="page-title mb-2 mb-md-0">Data Siswa</h4>
            <div class="btn-group-mobile mt-2 mt-md-0">
                <a href="<?= base_url('admin/siswa/rekap-pdf') ?>" target="_blank" class="btn btn-outline-danger">
                    <i class="bi bi-file-earmark-pdf"></i> Rekap PDF
                </a>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-lg"></i> Tambah Siswa
                </button>
            </div>
        </div>

        <!-- Desktop Table -->
        <div class="app-card d-none d-md-block">
            <div class="table-responsive" style="overflow: visible;">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>NIS</th>
                            <th>Email</th>
                            <th class="text-center" style="width:90px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (! empty($siswa)): ?>
                            <?php $no = 1;
                            foreach ($siswa as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($row['nama']) ?></td>
                                    <td><?= esc($row['nis']) ?></td>
                                    <td><?= esc($row['email']) ?></td>
                                    <td class="text-center position-relative">
                                        <div class="dropdown">
                                            <button class="btn btn-light btn-sm border px-2"
                                                type="button"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false"
                                                aria-label="Aksi siswa">
                                                <i class="bi bi-three-dots"></i>
                                            </button>

                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                                <li>
                                                    <button class="dropdown-item"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalEdit"
                                                        onclick="editSiswa(
                                                            '<?= $row['id'] ?>',
                                                            '<?= esc($row['nama'], 'attr') ?>',
                                                            '<?= esc($row['nis'], 'attr') ?>',
                                                            '<?= esc(explode('@', $row['email'])[0], 'attr') ?>'
                                                        )">
                                                        <i class="bi bi-pencil-square me-2 text-warning"></i>
                                                        Edit
                                                    </button>
                                                </li>
                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>
                                                <li>
                                                    <button type="button"
                                                        class="dropdown-item text-danger"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalHapus"
                                                        data-delete-url="<?= base_url('admin/siswa/hapus/' . $row['id']) ?>"
                                                        data-delete-label="<?= esc('akun siswa ' . $row['nama'], 'attr') ?>">
                                                        <i class="bi bi-trash me-2"></i>
                                                        Hapus
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada data siswa.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Mobile Card List -->
        <div class="d-md-none d-flex flex-column gap-2">
            <?php if (! empty($siswa)): ?>
                <?php foreach ($siswa as $row): ?>
                    <div class="mobile-data-card">
                        <div class="mb-2">
                            <div class="fw-semibold" style="color: #1A3962;"><?= esc($row['nama']) ?></div>
                            <small class="text-muted d-block">NIS: <?= esc($row['nis']) ?></small>
                            <small class="text-muted text-break"><?= esc($row['email']) ?></small>
                        </div>
                        <div class="d-flex gap-2 pt-2 border-top">
                            <button type="button"
                                class="btn btn-sm btn-outline-secondary flex-fill"
                                style="min-height: 40px;"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEdit"
                                onclick="editSiswa(
                                    '<?= $row['id'] ?>',
                                    '<?= esc($row['nama'], 'attr') ?>',
                                    '<?= esc($row['nis'], 'attr') ?>',
                                    '<?= esc(explode('@', $row['email'])[0], 'attr') ?>'
                                )">
                                <i class="bi bi-pencil-square me-1"></i> Edit
                            </button>
                            <button type="button"
                                class="btn btn-sm btn-outline-danger flex-fill d-inline-flex align-items-center justify-content-center"
                                style="min-height: 40px;"
                                data-bs-toggle="modal"
                                data-bs-target="#modalHapus"
                                data-delete-url="<?= base_url('admin/siswa/hapus/' . $row['id']) ?>"
                                data-delete-label="<?= esc('akun siswa ' . $row['nama'], 'attr') ?>">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="mobile-data-card text-center text-muted py-4">
                    Belum ada data siswa. Tekan <strong>Tambah Siswa</strong> untuk menambahkan akun siswa.
                </div>
            <?php endif; ?>
        </div>
    </main>

    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahSiswaLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-responsive">
            <form action="<?= base_url('admin/siswa/tambah') ?>" method="post" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahSiswaLabel">Tambah Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tambah-siswa-nama" class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" id="tambah-siswa-nama" class="form-control" placeholder="Nama lengkap siswa" required>
                    </div>
                    <div class="mb-3">
                        <label for="tambah-siswa-nis" class="form-label">NIS</label>
                        <input type="text" name="nis" id="tambah-siswa-nis" class="form-control" placeholder="Nomor induk siswa" required>
                    </div>
                    <div class="mb-3">
                        <label for="tambah-siswa-email" class="form-label">Email</label>
                        <div class="input-group">
                            <input type="text" name="email" id="tambah-siswa-email" class="form-control" placeholder="username" required>
                            <span class="input-group-text">@sekolah.com</span>
                        </div>
                    </div>
                    <div class="mb-1">
                        <label for="tambah-siswa-password" class="form-label">Password</label>
                        <input type="password" name="password" id="tambah-siswa-password" class="form-control" placeholder="Masukkan password awal" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Siswa</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditSiswaLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-responsive">
            <form action="<?= base_url('admin/siswa/update') ?>" method="post" class="modal-content">
                <input type="hidden" name="id" id="edit-id">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditSiswaLabel">Edit Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit-nama" class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" id="edit-nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-nis" class="form-label">NIS</label>
                        <input type="text" name="nis" id="edit-nis" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-email" class="form-label">Email</label>
                        <div class="input-group">
                            <input type="text" name="email_prefix" id="edit-email" class="form-control" placeholder="username" required>
                            <span class="input-group-text">@sekolah.com</span>
                        </div>
                    </div>
                    <div class="mb-1">
                        <label for="edit-password" class="form-label">Password <small class="text-muted fw-normal">(kosongkan jika tidak diganti)</small></label>
                        <input type="password" name="password" id="edit-password" class="form-control" placeholder="Password baru">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <?= view('partials/delete_modal') ?>
    <?= view('partials/logout_modal') ?>

    <script>
        function editSiswa(id, nama, nis, emailPrefix) {
            document.getElementById('edit-id').value = id;
            document.getElementById('edit-nama').value = nama;
            document.getElementById('edit-nis').value = nis;
            document.getElementById('edit-email').value = emailPrefix;
            document.getElementById('edit-password').value = '';
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>