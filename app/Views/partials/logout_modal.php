<style>
    .logout-trigger:focus-visible,
    #modalLogout .btn:focus-visible,
    #modalLogout .btn-close:focus-visible {
        outline: 2px solid #628ECB;
        outline-offset: 2px;
        box-shadow: none;
    }

    #modalLogout .modal-content {
        border: 1px solid #D5DEEF;
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(26, 57, 98, 0.12);
    }

    #modalLogout .logout-icon-badge {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background-color: #FDF2F2;
        border: 1px solid #F5C2C7;
        color: #DC3545;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
</style>

<div class="modal fade" id="modalLogout" tabindex="-1" aria-labelledby="modalLogoutLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0 pt-3 px-4 align-items-start">
                <div class="d-flex align-items-center gap-3">
                    <span class="logout-icon-badge" aria-hidden="true">
                        <i class="bi bi-box-arrow-right fs-5"></i>
                    </span>
                    <div>
                        <h5 class="modal-title fw-semibold mb-0" id="modalLogoutLabel" style="color: #1A3962;">
                            Konfirmasi Keluar
                        </h5>
                    </div>
                </div>
                <button type="button" class="btn-close mt-1" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body px-4 pt-3 pb-2" style="color: #4A5568; font-size: 0.95rem;">
                Apakah Anda yakin ingin keluar dari akun ini? Anda perlu masuk kembali untuk mengakses halaman.
            </div>
            <div class="modal-footer border-0 px-4 pt-2 pb-3 gap-2">
                <button type="button"
                    class="btn btn-light border px-3"
                    style="border-color: #D5DEEF; color: #1A3962; min-height: 44px;"
                    data-bs-dismiss="modal">
                    Batal
                </button>
                <a href="<?= base_url('logout') ?>"
                    class="btn btn-danger px-3 d-inline-flex align-items-center justify-content-center"
                    style="min-height: 44px;">
                    Ya, Keluar
                </a>
            </div>
        </div>
    </div>
</div>
