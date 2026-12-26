<div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-confirm-mobile">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0 pt-3 align-items-start">
                <div class="d-flex align-items-center gap-3">
                    <span class="modal-icon-badge is-danger" aria-hidden="true">
                        <i class="bi bi-trash fs-5"></i>
                    </span>
                    <h5 class="modal-title mb-0" id="modalHapusLabel">Konfirmasi Hapus</h5>
                </div>
                <button type="button" class="btn-close mt-1" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body pt-3 pb-2" style="color: #4A5568; font-size: 0.95rem;">
                Anda akan menghapus <strong id="deleteTargetLabel" style="color: #1A3962;">data ini</strong>. Data yang dihapus tidak dapat dikembalikan.
            </div>
            <div class="modal-footer border-0 bg-transparent pt-2 pb-3">
                <button type="button" class="btn btn-modal-cancel" data-bs-dismiss="modal">
                    Batal
                </button>
                <a href="#" id="confirmDeleteBtn" class="btn btn-danger">
                    Ya, Hapus
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modalHapus = document.getElementById('modalHapus');
        if (!modalHapus) return;

        modalHapus.addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            const deleteUrl = trigger.getAttribute('data-delete-url') || '#';
            const deleteLabel = trigger.getAttribute('data-delete-label') || 'data ini';

            document.getElementById('confirmDeleteBtn').setAttribute('href', deleteUrl);
            document.getElementById('deleteTargetLabel').textContent = deleteLabel;
        });
    });
</script>
