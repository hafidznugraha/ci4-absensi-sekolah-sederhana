<?php
$role    = $role ?? 'siswa';
$segment = service('uri')->getSegment(2);

$navMenus = [
    'admin' => [
        ['segment' => 'dashboard', 'url' => 'admin/dashboard', 'icon' => 'bi-speedometer2', 'label' => 'Dashboard'],
        ['segment' => 'jadwal',    'url' => 'admin/jadwal',    'icon' => 'bi-calendar-week', 'label' => 'Jadwal'],
        ['segment' => 'siswa',     'url' => 'admin/siswa',     'icon' => 'bi-people-fill', 'label' => 'Siswa'],
        ['segment' => 'guru',      'url' => 'admin/guru',      'icon' => 'bi-person-badge-fill', 'label' => 'Guru'],
    ],
    'guru' => [
        ['segment' => 'beranda', 'url' => 'guru/beranda', 'icon' => 'bi-house-fill', 'label' => 'Beranda'],
        ['segment' => 'profil',  'url' => 'guru/profil',  'icon' => 'bi-person-circle', 'label' => 'Profil'],
    ],
    'siswa' => [
        ['segment' => 'beranda', 'url' => 'siswa/beranda', 'icon' => 'bi-house-fill', 'label' => 'Beranda'],
        ['segment' => 'riwayat', 'url' => 'siswa/riwayat', 'icon' => 'bi-clock-history', 'label' => 'Riwayat'],
        ['segment' => 'profil',  'url' => 'siswa/profil',  'icon' => 'bi-person-fill', 'label' => 'Profil'],
    ],
];

$items = $navMenus[$role] ?? [];
?>

<!-- Desktop Navbar -->
<nav class="navbar navbar-expand desktop-navbar d-none d-md-flex position-fixed top-0 start-0 end-0 px-4 py-2" aria-label="Navigasi utama">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo Sekolah" style="height: 36px; width: 36px; object-fit: contain;">
            <span class="brand-title">SMP SHANTI SATYA SUNDARA</span>
        </div>
        <div class="d-flex align-items-center gap-2 text-center">
            <?php foreach ($items as $item): ?>
                <?php $isActive = ($segment === $item['segment']); ?>
                <a href="<?= base_url($item['url']) ?>"
                    class="nav-link <?= $isActive ? 'active' : '' ?>"
                    <?= $isActive ? 'aria-current="page"' : '' ?>>
                    <div><i class="bi <?= $item['icon'] ?>" aria-hidden="true"></i><br><small><?= esc($item['label']) ?></small></div>
                </a>
            <?php endforeach; ?>
            <button type="button"
                class="nav-link text-danger border-0 bg-transparent logout-trigger"
                data-bs-toggle="modal"
                data-bs-target="#modalLogout">
                <div><i class="bi bi-box-arrow-right" aria-hidden="true"></i><br><small>Logout</small></div>
            </button>
        </div>
    </div>
</nav>

<!-- Mobile Top App Bar -->
<header class="mobile-topbar d-flex d-md-none align-items-center">
    <div class="d-flex align-items-center gap-2 w-100 overflow-hidden">
        <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo Sekolah" style="height: 28px; width: 28px; object-fit: contain; flex-shrink: 0;">
        <span class="brand-text">SMP SHANTI SATYA SUNDARA</span>
    </div>
</header>

<!-- Mobile Bottom Navigation -->
<nav class="mobile-bottom-nav d-flex d-md-none" aria-label="Navigasi mobile">
    <div class="container-fluid d-flex justify-content-around align-items-center px-0">
        <?php foreach ($items as $item): ?>
            <?php $isActive = ($segment === $item['segment']); ?>
            <a href="<?= base_url($item['url']) ?>"
                class="mobile-nav-item <?= $isActive ? 'active' : '' ?>"
                <?= $isActive ? 'aria-current="page"' : '' ?>>
                <i class="bi <?= $item['icon'] ?>" aria-hidden="true"></i>
                <span><?= esc($item['label']) ?></span>
            </a>
        <?php endforeach; ?>
        <button type="button"
            class="mobile-nav-item text-danger logout-trigger"
            data-bs-toggle="modal"
            data-bs-target="#modalLogout">
            <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
            <span>Logout</span>
        </button>
    </div>
</nav>
