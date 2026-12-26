<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Beranda Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="<?= base_url('assets/img/logo.png') ?>" type="image/x-icon">
    <?= view('partials/app_shell_styles') ?>
    <style>
        .main-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .table thead {
            background-color: #628ECB;
            color: #fff;
        }

        .table td {
            vertical-align: middle;
        }
    </style>
</head>

<body>
    <?= view('partials/app_nav', ['role' => 'guru']) ?>

    <main class="container main-container py-3 py-md-2">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
            <div>
                <h4 class="page-title mb-1">Selamat datang, <?= esc($nama) ?></h4>
                <p class="page-subtitle mb-0">Daftar Absensi Hari Ini (<?= esc($hari) ?>)</p>
            </div>
            <a href="<?= base_url('guru/rekap') ?>"
                class="btn btn-outline-primary d-inline-flex align-items-center justify-content-center gap-1"
                style="min-height: 44px; white-space: nowrap;">
                <i class="bi bi-file-earmark-pdf"></i> Rekap PDF
            </a>
        </div>

        <!-- Desktop Table -->
        <div class="app-card d-none d-md-block">
            <?php if (! empty($absensi)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Siswa</th>
                                <th>NIS</th>
                                <th>Waktu Absen</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <th>Bukti</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($absensi as $i => $row): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= esc($row['nama']) ?></td>
                                    <td><?= esc($row['nis']) ?></td>
                                    <td><?= esc($row['waktu']) ?></td>
                                    <td><?= esc(ucfirst($row['status'])) ?></td>
                                    <td><?= esc($row['keterangan'] ?? '-') ?></td>
                                    <td>
                                        <?php if (! empty($row['bukti'])): ?>
                                            <a href="<?= base_url($row['bukti']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                                                Lihat
                                            </a>
                                        <?php else: ?>
                                            -
                                        <?php endif ?>
                                    </td>
                                    <td>
                                        <?php if (strtolower($row['status']) === 'menunggu'): ?>
                                            <a href="<?= base_url('guru/konfirmasi/' . $row['id']) ?>" class="btn btn-success btn-sm">
                                                Konfirmasi
                                            </a>
                                        <?php else: ?>
                                            <span class="text-success fw-medium">Terkonfirmasi</span>
                                        <?php endif ?>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info mb-0">Belum ada data absensi hari ini.</div>
            <?php endif ?>
        </div>

        <!-- Mobile Card List -->
        <div class="d-md-none d-flex flex-column gap-2">
            <?php if (! empty($absensi)): ?>
                <?php foreach ($absensi as $row): ?>
                    <div class="mobile-data-card">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <div class="fw-semibold" style="color: #1A3962;"><?= esc($row['nama']) ?></div>
                                <small class="text-muted">NIS: <?= esc($row['nis']) ?> &bull; <?= esc($row['waktu']) ?></small>
                            </div>
                            <span class="badge text-bg-light border" style="color: #1A3962; border-color: #D5DEEF !important;">
                                <?= esc(ucfirst($row['status'])) ?>
                            </span>
                        </div>
                        <?php if (! empty($row['keterangan'])): ?>
                            <p class="text-muted small mb-2"><?= esc($row['keterangan']) ?></p>
                        <?php endif ?>
                        <div class="d-flex gap-2 pt-2 border-top align-items-center">
                            <?php if (! empty($row['bukti'])): ?>
                                <a href="<?= base_url($row['bukti']) ?>"
                                    target="_blank"
                                    class="btn btn-sm btn-outline-secondary flex-fill d-inline-flex align-items-center justify-content-center"
                                    style="min-height: 40px;">
                                    Lihat Bukti
                                </a>
                            <?php endif ?>
                            <?php if (strtolower($row['status']) === 'menunggu'): ?>
                                <a href="<?= base_url('guru/konfirmasi/' . $row['id']) ?>"
                                    class="btn btn-success btn-sm flex-fill d-inline-flex align-items-center justify-content-center"
                                    style="min-height: 40px;">
                                    Konfirmasi
                                </a>
                            <?php else: ?>
                                <span class="text-success small fw-semibold ms-auto">Terkonfirmasi</span>
                            <?php endif ?>
                        </div>
                    </div>
                <?php endforeach ?>
            <?php else: ?>
                <div class="mobile-data-card text-center text-muted py-4">
                    Belum ada data absensi hari ini.
                </div>
            <?php endif ?>
        </div>
    </main>

    <?= view('partials/logout_modal') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>