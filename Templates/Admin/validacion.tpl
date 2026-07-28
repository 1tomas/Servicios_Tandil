{include file="Templates/Shared/header.tpl"}
{include file="Templates/Shared/navbar.tpl"}

<div class="container">
    <a href="home" class="btn btn-outline-secondary btn-sm mb-3">← Volver al panel</a>

    {if $profesional}
    <div class="card p-4 mb-4">
        <h4>{$profesional->nombre} {$profesional->apellido}</h4>
        <p class="text-muted mb-1">DNI: <code>{$profesional->dni}</code> &middot; Email: {$profesional->email}</p>
        <span class="badge {if $profesional->documento_validado}bg-success{else}bg-warning text-dark{/if}">
            {if $profesional->documento_validado}Validado{else}Pendiente{/if}
        </span>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card p-3 h-100">
                <h6>DNI — Frente</h6>
                {if $profesional->ruta_foto_dni_frente}
                    <img src="{$smarty.const.BASE_URL}Public/uploads/docs/{$profesional->ruta_foto_dni_frente}"
                         class="img-fluid rounded" alt="DNI frente">
                {else}
                    <p class="text-muted">No subido.</p>
                {/if}
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card p-3 h-100">
                <h6>DNI — Dorso</h6>
                {if $profesional->ruta_foto_dni_dorso}
                    <img src="{$smarty.const.BASE_URL}Public/uploads/docs/{$profesional->ruta_foto_dni_dorso}"
                         class="img-fluid rounded" alt="DNI dorso">
                {else}
                    <p class="text-muted">No subido.</p>
                {/if}
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card p-3 h-100">
                <h6>Selfie sosteniendo el DNI</h6>
                {if $profesional->ruta_foto_selfie}
                    <img src="{$smarty.const.BASE_URL}Public/uploads/docs/{$profesional->ruta_foto_selfie}"
                         class="img-fluid rounded" alt="Selfie con DNI">
                {else}
                    <p class="text-muted">No subido.</p>
                {/if}
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card p-3 h-100">
                <h6>Comprobante CUIT/CUIL o matrícula <small class="text-muted">(opcional)</small></h6>
                {if $profesional->ruta_comprobante}
                    <img src="{$smarty.const.BASE_URL}Public/uploads/docs/{$profesional->ruta_comprobante}"
                         class="img-fluid rounded" alt="Comprobante">
                {else}
                    <p class="text-muted">No subido.</p>
                {/if}
            </div>
        </div>
    </div>

    {if $profesional->motivo_rechazo}
    <div class="alert alert-danger">
        <strong>Rechazado anteriormente:</strong> {$profesional->motivo_rechazo}
    </div>
    {/if}

    <div class="card p-3">
        <div class="btn-group">
            <form action="validarDocumento/{$profesional->id}" method="POST" class="d-inline"
                  onsubmit="return confirm('¿Aprobar el documento de {$profesional->nombre}? Su perfil pasará a estar visible en el catálogo.')">
                <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">
                <button type="submit" class="btn btn-success">✓ Aprobar documento</button>
            </form>
            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalRechazo">
               ✕ Rechazar
            </button>
        </div>
    </div>

    <!-- Modal de motivo de rechazo -->
    <div class="modal fade" id="modalRechazo" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="rechazarDocumento/{$profesional->id}" method="POST">
                    <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">
                    <div class="modal-header">
                        <h5 class="modal-title">Rechazar documentación de {$profesional->nombre}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <label class="form-label">Motivo de rechazo</label>
                        <textarea class="form-control" name="motivo" rows="3" required
                                  placeholder="Ej: La foto del DNI está borrosa, no coincide con la selfie..."></textarea>
                        <div class="form-text">El prestador va a ver este mensaje y va a tener que volver a subir sus documentos.</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger">Confirmar rechazo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {else}
        <p class="text-center text-muted py-5">Profesional no encontrado.</p>
    {/if}
</div>

{include file="Templates/Shared/footer.tpl"}
