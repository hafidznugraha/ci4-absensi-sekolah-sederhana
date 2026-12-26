<?php // File: app/Views/admin/guru.php 
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Guru</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="<?= base_url('assets/img/logo.png') ?>" type="image/x-icon">
    <?= view('partials/app_shell_styles') ?>
    <style>
        .table thead {
            background-color: #628ECB;
            color: white;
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

        .table-wrapper {
            overflow: visible;
        }

        .dropdown-menu {
            min-width: 140px;
            z-index: 9999;
        }
    </style>
</head>

<body>
    <?= view('partials/app_nav', ['role' => 'admin']) ?>

    <main class="container py-3 py-md-2">
        <div class="d-md-flex justify-content-between align-items-center mb-3">
            <h4 class="page-title mb-2 mb-md-0">Data Guru</h4>
            <div class="btn-group-mobile mt-2 mt-md-0">
                <a href="<?= base_url('admin/guru/rekap-pdf') ?>" target="_blank" class="btn btn-outline-danger">
                    <i class="bi bi-file-earmark-pdf"></i> Rekap PDF
                </a>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-lg"></i> Tambah Guru
                </button>
            </div>
        </div>

        <!-- Desktop Table -->
        <div class="app-card d-none d-md-block">
            <div class="table-wrapper">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th class="text-center" style="width:90px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (! empty($guru)): ?>
                            <?php $no = 1;
                            foreach ($guru as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($row['nama']) ?></td>
                                    <td><?= esc($row['email']) ?></td>
                                    <td class="text-center position-relative">
                                        <div class="dropdown">
                                            <button class="btn btn-light btn-sm border px-2 py-1"
                                                type="button"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false"
                                                aria-label="Aksi guru">
                                                <i class="bi bi-three-dots"></i>
                                            </button>

                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm mt-1">
                                                <li>
                                                    <button class="dropdown-item"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalEdit"
                                                        onclick="editGuru(
                                                            '<?= $row['id'] ?>',
                                                            '<?= esc($row['nama'], 'attr') ?>',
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
                                                    <a href="<?= base_url('admin/guru/hapus/' . $row['id']) ?>"
                                                        class="dropdown-item text-danger"
                                                        onclick="return confirm('Hapus guru ini?')">
                                                        <i class="bi bi-trash me-2"></i>
                                                        Hapus
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada data guru.</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Mobile Card List -->
        <div class="d-md-none d-flex flex-column gap-2">
            <?php if (! empty($guru)): ?>
                <?php foreach ($guru as $row): ?>
                    <div class="mobile-data-card">
                        <div class="mb-2">
                            <div class="fw-semibold" style="color: #1A3962;"><?= esc($row['nama']) ?></div>
                            <small class="text-muted text-break"><?= esc($row['email']) ?></small>
                        </div>
                        <div class="d-flex gap-2 pt-2 border-top">
                            <button type="button"
                                class="btn btn-sm btn-outline-secondary flex-fill"
                                style="min-height: 40px;"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEdit"
                                onclick="editGuru(
                                    '<?= $row['id'] ?>',
                                    '<?= esc($row['nama'], 'attr') ?>',
                                    '<?= esc(explode('@', $row['email'])[0], 'attr') ?>'
                                )">
                                <i class="bi bi-pencil-square me-1"></i> Edit
                            </button>
                            <a href="<?= base_url('admin/guru/hapus/' . $row['id']) ?>"
                                class="btn btn-sm btn-outline-danger flex-fill d-inline-flex align-items-center justify-content-center"
                                style="min-height: 40px;"
                                onclick="return confirm('Hapus guru ini?')">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </a>
                        </div>
                    </div>
                <?php endforeach ?>
            <?php else: ?>
                <div class="mobile-data-card text-center text-muted py-4">
                    Belum ada data guru. Tekan <strong>Tambah Guru</strong> untuk menambahkan akun guru.
                </div>
            <?php endif ?>
        </div>
    </main>

    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="<?= base_url('admin/guru/tambah') ?>" method="post" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Guru</h5>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="email_prefix" required placeholder="username">
                            <span class="input-group-text">@guru.com</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="<?= base_url('admin/guru/update') ?>" method="post" class="modal-content">
                <input type="hidden" name="id" id="edit-id">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Guru</h5>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control" name="nama" id="edit-nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="email_prefix" id="edit-email" required placeholder="username">
                            <span class="input-group-text">@guru.com</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password <small class="text-muted">(kosongkan jika tidak ganti)</label>
                        <input type="password" class="form-control" name="password">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>

    <?= view('partials/logout_modal') ?>

    <script>
        function editGuru(id, nama, emailPrefix) {
            document.getElementById('edit-id').value = id;
            document.getElementById('edit-nama').value = nama;
            document.getElementById('edit-email').value = emailPrefix;
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>