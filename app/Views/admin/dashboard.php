<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="<?= base_url('assets/img/logo.png') ?>" type="image/x-icon">
    <?= view('partials/app_shell_styles') ?>
    <style>
        .stat-link {
            display: block;
            text-decoration: none;
            color: inherit;
            background: var(--app-surface);
            border: 1px solid var(--app-border);
            border-radius: 16px;
            padding: 1.25rem;
            height: 100%;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .stat-link:hover,
        .stat-link:focus-visible {
            border-color: var(--app-accent);
            background-color: #FAFBFD;
            outline: none;
        }

        .stat-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background-color: #EBF1FA;
            color: var(--app-brand);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .stat-value {
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--app-brand);
            line-height: 1.2;
        }

        .stat-label {
            color: var(--app-muted);
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        .stat-action {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--app-accent-hover);
        }

        .stat-summary {
            background-color: #F7F9FD;
            border: 1px solid var(--app-border);
            border-radius: 16px;
            padding: 1.25rem;
            height: 100%;
        }

        @media (max-width: 767px) {
            .stat-link,
            .stat-summary {
                padding: 1rem;
                border-radius: 14px;
            }

            .stat-value {
                font-size: 1.45rem;
            }
        }
    </style>
</head>

<body>
    <?= view('partials/app_nav', ['role' => 'admin']) ?>

    <main class="container py-3 py-md-2">
        <div class="mb-3 mb-md-4">
            <h4 class="page-title mb-1">Dashboard Admin</h4>
            <p class="page-subtitle mb-0">Ringkasan data akademik dan akses cepat pengelolaan</p>
        </div>

        <div class="row g-3">
            <div class="col-6 col-md-3">
                <a href="<?= base_url('admin/siswa') ?>" class="stat-link">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="stat-icon" aria-hidden="true"><i class="bi bi-people-fill"></i></span>
                        <span class="stat-action">Kelola</span>
                    </div>
                    <div class="stat-value mb-1"><?= esc($totalSiswa) ?></div>
                    <p class="stat-label">Total Siswa</p>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="<?= base_url('admin/guru') ?>" class="stat-link">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="stat-icon" aria-hidden="true"><i class="bi bi-person-badge-fill"></i></span>
                        <span class="stat-action">Kelola</span>
                    </div>
                    <div class="stat-value mb-1"><?= esc($totalGuru) ?></div>
                    <p class="stat-label">Total Guru</p>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="<?= base_url('admin/jadwal') ?>" class="stat-link">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="stat-icon" aria-hidden="true"><i class="bi bi-calendar-week"></i></span>
                        <span class="stat-action">Kelola</span>
                    </div>
                    <div class="stat-value mb-1"><?= esc($totalJadwal) ?></div>
                    <p class="stat-label">Total Jadwal</p>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-summary">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="stat-icon" aria-hidden="true"><i class="bi bi-shield-check"></i></span>
                    </div>
                    <div class="stat-value mb-1"><?= esc($totalAkun) ?></div>
                    <p class="stat-label">Total Akun</p>
                </div>
            </div>
        </div>
    </main>

    <?= view('partials/logout_modal') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
