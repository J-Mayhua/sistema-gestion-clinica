<?php require_once __DIR__ . '/icons.php'; ?>
<dialog class="modal" id="confirm-dialog" aria-labelledby="confirm-title">
    <div class="modal-card">
        <span class="modal-icon"><?= hd_icon('alert-triangle') ?></span>
        <h2 id="confirm-title">Confirmar acción</h2>
        <p data-confirm-message>¿Confirmas esta acción?</p>
        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-modal-cancel>Volver</button>
            <button type="button" class="btn btn-danger" data-modal-confirm>Confirmar</button>
        </div>
    </div>
</dialog>
