<div class="modal fade" id="cursoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formCurso">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTituloCurso">Nuevo Curso</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="cursoId">

                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombreCurso" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Código</label>
                        <input type="text" class="form-control" id="codigoCurso" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Créditos</label>
                        <input type="number" class="form-control" id="creditosCurso" min="1" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Horas</label>
                        <input type="number" class="form-control" id="horasCurso" min="1" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Docente</label>
                        <select class="form-select" id="docenteIdCurso" required>
                            <option value="">Selecciona un docente</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>