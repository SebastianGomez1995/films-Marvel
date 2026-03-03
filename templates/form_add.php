<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
            <form id="formPelicula">
                <div class="mb-3">
                    <input type="hidden" placeholder="Automático" name="id" id="id" class="form-control" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Título *</label>
                    <input type="text" id="title" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Duración</label>
                    <input type="number" id='duration' name="duration" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Resumen</label>
                    <textarea name="summary" id="summary" class="form-control"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">URL Imagen</label>
                    <input type="text" name="image_url" id="image_url" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Fecha</label>
                    <input type="date" name="date_" id="date_" class="form-control">
                </div>

                <button type="button" class="btn btn-primary" id="btnGuardar">
                    Guardar
                </button>
                
            </form>
            <p class="form-label">casillas marcadas con * son obligatorias</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        </div>
    </div>
</div>