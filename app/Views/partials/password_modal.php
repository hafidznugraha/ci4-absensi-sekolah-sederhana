<div class="modal fade" id="modalEditPassword" tabindex="-1" aria-labelledby="modalEditPasswordLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-responsive">
        <form action="<?= base_url($action ?? '') ?>" method="post" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditPasswordLabel">Ubah Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger mb-3">
                        <?= esc(session()->getFlashdata('error')) ?>
                    </div>
                <?php endif ?>
                <div class="mb-1 text-start">
                    <label for="password" class="form-label">Password Baru</label>
                    <input type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan password baru"
                        required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Password</button>
            </div>
        </form>
    </div>
</div>
