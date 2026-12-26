<style>
    .logout-trigger:focus-visible {
        outline: 2px solid #628ECB;
        outline-offset: 2px;
        box-shadow: none;
    }
</style>

<div class="modal fade" id="modalLogout" tabindex="-1" aria-labelledby="modalLogoutLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-confirm-mobile">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0 pt-3 align-items-start">
                <div class="d-flex align-items-center gap-3">
                    <span class="modal-icon-badge is-danger" aria-hidden="true">
                        <i class="bi bi-box-arrow-right fs-5"></i>
                    </span>
                    <h5 class="modal-title mb-0" id="modalLogoutLabel">Konfirmasi Keluar</h5>
                </div>
                <button type="button" class="btn-close mt-1" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body pt-3 pb-2" style="color: #4A5568; font-size: 0.95rem;">
                Apakah Anda yakin ingin keluar dari akun ini? Anda perlu masuk kembali untuk mengakses halaman.
            </div>
            <div class="modal-footer border-0 bg-transparent pt-2 pb-3">
                <button type="button" class="btn btn-modal-cancel" data-bs-dismiss="modal">
                    Batal
                </button>
                <a href="<?= base_url('logout') ?>" class="btn btn-danger">
                    Ya, Keluar
                </a>
            </div>
        </div>
    </div>
</div>
