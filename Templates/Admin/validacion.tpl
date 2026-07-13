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
                    <img src="Public/uploads/docs/{$profesional->ruta_foto_dni_frente}"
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
                    <img src="Public/uploads/docs/{$profesional->ruta_foto_dni_dorso}"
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
                    <img src="Public/uploads/docs/{$profesional->ruta_foto_selfie}"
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
                    <img src="Public/uploads/docs/{$profesional->ruta_comprobante}"
                         class="img-fluid rounded" alt="Comprobante">
                {else}
                    <p class="text-muted">No subido.</p>
                {/if}
            </div>
        </div>
    </div>

    <div class="card p-3">
        <div class="btn-group">
            <a href="validarDocumento/{$profesional->id}"
               class="btn btn-success"
               onclick="return confirm('¿Aprobar el documento de {$profesional->nombre}? Su perfil pasará a estar visible en el catálogo.')">
               ✓ Aprobar documento
            </a>
            <a href="rechazarDocumento/{$profesional->id}"
               class="btn btn-danger"
               onclick="return confirm('¿Rechazar el documento de {$profesional->nombre}? Deberá volver a subir sus archivos.')">
               ✕ Rechazar
            </a>
        </div>
    </div>
    {else}
        <p class="text-center text-muted py-5">Profesional no encontrado.</p>
    {/if}
</div>

{include file="Templates/Shared/footer.tpl"}
