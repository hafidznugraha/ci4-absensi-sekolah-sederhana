<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Data Jadwal</title>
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
    </style>
</head>

<body>
    <?= view('partials/app_nav', ['role' => 'admin']) ?>

    <main class="container py-3 py-md-2">
        <div class="d-md-flex justify-content-between align-items-center mb-3">
            <h4 class="page-title mb-2 mb-md-0">Data Jadwal</h4>
            <div class="btn-group-mobile mt-2 mt-md-0">
                <a href="<?= base_url('admin/jadwal/rekap-pdf') ?>"
                    target="_blank"
                    class="btn btn-outline-danger">
                    <i class="bi bi-file-earmark-pdf"></i> Rekap PDF
                </a>

                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-lg"></i> Tambah Jadwal
                </button>
            </div>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger mb-3">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <!-- Desktop Table -->
        <div class="app-card d-none d-md-block">
            <div class="table-responsive" style="overflow: visible;">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Hari</th>
                            <th>Mapel</th>
                            <th>Jam Mulai</th>
                            <th>Jam Selesai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (! empty($jadwal)): ?>
                            <?php $no = 1;
                            foreach ($jadwal as $j): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($j['hari']) ?></td>
                                    <td><?= esc($j['mapel']) ?></td>
                                    <td><?= esc($j['jam_mulai']) ?></td>
                                    <td><?= esc($j['jam_selesai']) ?></td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-light btn-sm border"
                                                type="button"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false"
                                                aria-label="Aksi jadwal">
                                                <i class="bi bi-three-dots"></i>
                                            </button>

                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                                <li>
                                                    <button class="dropdown-item"
                                                        onclick="editJadwal(
                                                            '<?= $j['id'] ?>',
                                                            '<?= esc($j['hari'], 'attr') ?>',
                                                            '<?= esc($j['mapel'], 'attr') ?>',
                                                            '<?= esc($j['jam_mulai'], 'attr') ?>',
                                                            '<?= esc($j['jam_selesai'], 'attr') ?>'
                                                        )"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalEdit">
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
                                                        data-delete-url="<?= base_url('admin/jadwal/hapus/' . $j['id']) ?>"
                                                        data-delete-label="<?= esc('jadwal ' . $j['mapel'] . ' (' . $j['hari'] . ')', 'attr') ?>">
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
                                <td colspan="6" class="text-center text-muted py-4">Belum ada jadwal pelajaran.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Mobile Card List -->
        <div class="d-md-none d-flex flex-column gap-2">
            <?php if (! empty($jadwal)): ?>
                <?php foreach ($jadwal as $j): ?>
                    <div class="mobile-data-card">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <div class="fw-semibold" style="color: #1A3962;"><?= esc($j['mapel']) ?></div>
                                <small class="text-muted">
                                    <?= esc($j['hari']) ?> &bull; <?= esc(substr($j['jam_mulai'], 0, 5)) ?> - <?= esc(substr($j['jam_selesai'], 0, 5)) ?>
                                </small>
                            </div>
                        </div>
                        <div class="d-flex gap-2 pt-2 border-top">
                            <button type="button"
                                class="btn btn-sm btn-outline-secondary flex-fill"
                                style="min-height: 40px;"
                                onclick="editJadwal(
                                    '<?= $j['id'] ?>',
                                    '<?= esc($j['hari'], 'attr') ?>',
                                    '<?= esc($j['mapel'], 'attr') ?>',
                                    '<?= esc($j['jam_mulai'], 'attr') ?>',
                                    '<?= esc($j['jam_selesai'], 'attr') ?>'
                                )"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEdit">
                                <i class="bi bi-pencil-square me-1"></i> Edit
                            </button>
                            <button type="button"
                                class="btn btn-sm btn-outline-danger flex-fill d-inline-flex align-items-center justify-content-center"
                                style="min-height: 40px;"
                                data-bs-toggle="modal"
                                data-bs-target="#modalHapus"
                                data-delete-url="<?= base_url('admin/jadwal/hapus/' . $j['id']) ?>"
                                data-delete-label="<?= esc('jadwal ' . $j['mapel'] . ' (' . $j['hari'] . ')', 'attr') ?>">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="mobile-data-card text-center text-muted py-4">
                    Belum ada jadwal pelajaran. Tekan <strong>Tambah Jadwal</strong> untuk membuat jadwal baru.
                </div>
            <?php endif; ?>
        </div>
    </main>

    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahJadwalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-responsive">
            <form action="<?= base_url('admin/jadwal/tambah') ?>" method="post" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahJadwalLabel">Tambah Jadwal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tambah-hari" class="form-label">Hari</label>
                        <select name="hari" id="tambah-hari" class="form-select" required>
                            <option value="">Pilih Hari</option>
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tambah-mapel" class="form-label">Mata Pelajaran</label>
                        <input type="text" name="mapel" id="tambah-mapel" class="form-control" placeholder="Contoh: Bahasa Indonesia" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label for="tambah-jam-mulai" class="form-label">Jam Mulai</label>
                            <input type="time" name="jam_mulai" id="tambah-jam-mulai" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label for="tambah-jam-selesai" class="form-label">Jam Selesai</label>
                            <input type="time" name="jam_selesai" id="tambah-jam-selesai" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditJadwalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-responsive">
            <form action="<?= base_url('admin/jadwal/update') ?>" method="post" class="modal-content">
                <input type="hidden" name="id" id="edit-id">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditJadwalLabel">Edit Jadwal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit-hari" class="form-label">Hari</label>
                        <select name="hari" id="edit-hari" class="form-select" required>
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit-mapel" class="form-label">Mata Pelajaran</label>
                        <input type="text" name="mapel" id="edit-mapel" class="form-control" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label for="edit-jam_mulai" class="form-label">Jam Mulai</label>
                            <input type="time" name="jam_mulai" id="edit-jam_mulai" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label for="edit-jam_selesai" class="form-label">Jam Selesai</label>
                            <input type="time" name="jam_selesai" id="edit-jam_selesai" class="form-control" required>
                        </div>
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
        function editJadwal(id, hari, mapel, mulai, selesai) {
            document.getElementById('edit-id').value = id;
            document.getElementById('edit-hari').value = hari;
            document.getElementById('edit-mapel').value = mapel;
            document.getElementById('edit-jam_mulai').value = mulai;
            document.getElementById('edit-jam_selesai').value = selesai;
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>