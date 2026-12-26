<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Beranda Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="<?= base_url('assets/img/logo.png') ?>" type="image/x-icon">
    <?= view('partials/app_shell_styles') ?>
    <style>
        .container-custom {
            max-width: 700px;
            margin: 0 auto;
        }

        .app-card {
            margin-bottom: 16px;
        }

        h5,
        h6 {
            font-weight: 600;
            color: #1A3962;
        }
    </style>
</head>

<body>
    <?= view('partials/app_nav', ['role' => 'siswa']) ?>

    <main class="container container-custom py-3 py-md-2">
        <div class="app-card text-center">
            <h5 class="mb-1">Hi, <?= esc($nama) ?>!</h5>
            <p class="mb-0 text-muted"><small>NIS: <?= esc($nis) ?></small></p>
        </div>

        <div class="app-card">
            <h6 class="mb-3">Jadwal Hari Ini</h6>
            <?php if (!empty($jadwal)): ?>
                <ul class="list-group">
                    <?php foreach ($jadwal as $item): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center gap-2">
                            <span><?= esc($item['mapel']) ?></span>
                            <span class="text-muted text-nowrap small"><?= date('H:i', strtotime($item['jam_mulai'])) ?> - <?= date('H:i', strtotime($item['jam_selesai'])) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-muted mb-0">Hari ini libur.</p>
            <?php endif; ?>
        </div>

        <div class="app-card text-center mb-0">
            <p class="mb-3">Sudah siap untuk mengisi absensi hari ini?</p>

            <?php
            $hariIni = date('l');
            $isWeekend = ($hariIni == 'Saturday' || $hariIni == 'Sunday');
            $adaJadwal = !empty($jadwal);
            ?>

            <?php if ($alreadyAbsen): ?>
                <button class="btn btn-secondary w-100" style="min-height: 44px;" disabled>
                    Sudah melakukan absensi
                </button>
            <?php elseif ($isWeekend || !$adaJadwal): ?>
                <button class="btn btn-secondary w-100" style="min-height: 44px;" disabled>
                    Tidak dapat absensi untuk hari ini
                </button>
            <?php else: ?>
                <?php
                $jamSekarang = date('H:i');
                $buka  = '07:00';
                $tutup = '12:00';
                $bisaAbsen = ($jamSekarang >= $buka && $jamSekarang <= $tutup);
                ?>
                <?php if ($bisaAbsen): ?>
                    <a href="<?= base_url('siswa/absen') ?>"
                        class="btn btn-primary w-100 d-inline-flex align-items-center justify-content-center"
                        style="min-height: 44px;">
                        Isi Absensi
                    </a>
                <?php else: ?>
                    <button class="btn btn-primary w-100"
                        style="min-height: 44px;"
                        data-bs-toggle="modal"
                        data-bs-target="#modalPeringatan">
                        Isi Absensi
                    </button>
                <?php endif ?>
            <?php endif ?>
        </div>
    </main>

    <div class="modal fade" id="modalPeringatan" tabindex="-1" aria-labelledby="modalPeringatanLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-confirm-mobile">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0 pt-3 align-items-start">
                    <div class="d-flex align-items-center gap-3">
                        <span class="modal-icon-badge is-warning" aria-hidden="true">
                            <i class="bi bi-clock-history fs-5"></i>
                        </span>
                        <h5 class="modal-title mb-0" id="modalPeringatanLabel">Waktu Absensi Belum Dibuka</h5>
                    </div>
                    <button type="button" class="btn-close mt-1" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body pt-3 pb-2" style="color: #4A5568; font-size: 0.95rem;">
                    Pengisian absensi hanya tersedia pada pukul <strong>07.00 sampai 12.00</strong> di hari sekolah.
                </div>
                <div class="modal-footer border-0 bg-transparent pt-2 pb-3 single-action">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Mengerti</button>
                </div>
            </div>
        </div>
    </div>

    <?= view('partials/logout_modal') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>