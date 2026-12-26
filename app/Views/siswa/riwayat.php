<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Riwayat Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="<?= base_url('assets/img/logo.png') ?>" type="image/x-icon">
    <?= view('partials/app_shell_styles') ?>
    <style>
        .container-custom {
            max-width: 760px;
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
    <?= view('partials/app_nav', ['role' => 'siswa']) ?>

    <main class="container container-custom py-3 py-md-2">
        <h4 class="page-title mb-3">Riwayat Absensi</h4>

        <!-- Desktop Table -->
        <div class="app-card d-none d-md-block">
            <?php if (! empty($riwayat)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <th>Bukti</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($riwayat as $i => $row): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= esc($row['tanggal']) ?></td>
                                    <td><?= esc(ucfirst($row['status'])) ?></td>
                                    <td><?= esc($row['keterangan'] ?? '-') ?></td>
                                    <td>
                                        <?php if (! empty($row['bukti'])): ?>
                                            <a href="<?= base_url($row['bukti']) ?>"
                                                target="_blank" rel="noopener"
                                                class="btn btn-sm btn-outline-primary">
                                                Lihat
                                            </a>
                                        <?php else: ?>
                                            -
                                        <?php endif ?>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info mb-0">Belum ada riwayat absensi.</div>
            <?php endif ?>
        </div>

        <!-- Mobile Card List -->
        <div class="d-md-none d-flex flex-column gap-2">
            <?php if (! empty($riwayat)): ?>
                <?php foreach ($riwayat as $row): ?>
                    <div class="mobile-data-card">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                            <span class="fw-semibold" style="color: #1A3962;"><?= esc($row['tanggal']) ?></span>
                            <span class="badge text-bg-light border" style="color: #1A3962; border-color: #D5DEEF !important;">
                                <?= esc(ucfirst($row['status'])) ?>
                            </span>
                        </div>
                        <p class="text-muted small mb-<?= ! empty($row['bukti']) ? '2' : '0' ?>">
                            <?= esc($row['keterangan'] ?? 'Tanpa keterangan') ?>
                        </p>
                        <?php if (! empty($row['bukti'])): ?>
                            <div class="pt-2 border-top">
                                <a href="<?= base_url($row['bukti']) ?>"
                                    target="_blank" rel="noopener"
                                    class="btn btn-sm btn-outline-primary w-100 d-inline-flex align-items-center justify-content-center"
                                    style="min-height: 40px;">
                                    Lihat Bukti
                                </a>
                            </div>
                        <?php endif ?>
                    </div>
                <?php endforeach ?>
            <?php else: ?>
                <div class="mobile-data-card text-center text-muted py-4">
                    Belum ada riwayat absensi.
                </div>
            <?php endif ?>
        </div>
    </main>

    <?= view('partials/logout_modal') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>