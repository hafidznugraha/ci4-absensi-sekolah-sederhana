<!-- app/Views/siswa/profil.php -->
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Profil Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="<?= base_url('assets/img/logo.png') ?>" type="image/x-icon">
    <?= view('partials/app_shell_styles') ?>
    <style>
        .profile-card {
            width: 100%;
            max-width: 420px;
            border: 1px solid #D5DEEF;
            border-radius: 16px;
            background: #FFFFFF;
            overflow: hidden;
        }

        .profile-header {
            background-color: #1A3962;
            padding: 1.75rem 1rem;
            color: #fff;
            text-align: center;
        }

        .profile-header .bi-person-circle {
            font-size: 3.5rem;
            opacity: .9;
        }

        .profile-header h4 {
            margin-top: .5rem;
            font-weight: 600;
            margin-bottom: 0;
        }

        .profile-body {
            padding: 1.5rem;
        }

        .profile-body p {
            margin-bottom: .75rem;
        }

        .profile-body p strong {
            width: 72px;
            display: inline-block;
            color: #1A3962;
        }

        .modal-content .form-control {
            box-shadow: none !important;
        }
    </style>
</head>

<body>
    <?= view('partials/app_nav', ['role' => 'siswa']) ?>

    <main class="container d-flex justify-content-center py-4 py-md-5">
        <div class="profile-card">
            <div class="profile-header">
                <i class="bi bi-person-circle" aria-hidden="true"></i>
                <h4>Profil Saya</h4>
            </div>
            <div class="profile-body">
                <p><strong>Nama:</strong> <?= esc($user['nama']) ?></p>
                <p><strong>NIS:</strong> <?= esc($user['nis']) ?></p>
                <p class="text-break"><strong>Email:</strong> <?= esc($user['email']) ?></p>
                <div class="text-center mt-3">
                    <button class="btn btn-primary w-100"
                        style="min-height: 44px;"
                        data-bs-toggle="modal"
                        data-bs-target="#modalEditPassword">
                        Ubah Password
                    </button>
                </div>
            </div>
        </div>
    </main>

    <?= view('partials/password_modal', ['action' => 'siswa/profil/update']) ?>
    <?= view('partials/logout_modal') ?>

    <div id="toastContainer" class="position-fixed top-0 end-0 p-3" style="z-index: 1055"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            <?php if (session()->getFlashdata('success')): ?>
                document.querySelectorAll('#toastContainer .toast').forEach(el => {
                    bootstrap.Toast.getOrCreateInstance(el).hide();
                });

                const html = `
            <div class="toast align-items-center text-bg-success border-0"
                role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="3000">
            <div class="d-flex">
                <div class="toast-body">
                <?= esc(session()->getFlashdata('success')) ?>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto"
                        data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            </div>`.trim();

                const wrapper = document.createElement('div');
                wrapper.innerHTML = html;
                const toastEl = wrapper.firstElementChild;

                toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
                document.getElementById('toastContainer').appendChild(toastEl);
                new bootstrap.Toast(toastEl).show();
            <?php endif ?>
        });
    </script>
</body>

</html>