{include file="Templates/Shared/header.tpl"}
{include file="Templates/Shared/navbar.tpl"}

<div class="container">
    <a href="home" class="btn btn-outline-secondary btn-sm mb-3">← Volver al panel</a>

    <h3 class="mb-4">Servicios pendientes de aprobación
        <span class="badge bg-warning text-dark">{$pendientes|count}</span>
    </h3>

    {if $pendientes}
        {foreach $pendientes as $s}
        <div class="card p-3 mb-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h5 class="mb-1">{$s->titulo}</h5>
                    <p class="text-muted mb-1">
                        Propuesto por <strong>{$s->nombre} {$s->apellido}</strong> ({$s->email})
                    </p>
                    <span class="badge bg-secondary mb-2">{$s->categoria}</span>
                    <p class="mb-1">{$s->descripcion}</p>
                    <p class="mb-0">
                        <strong>Precio:</strong>
                        {if $s->precio > 0}${$s->precio}{else}<span class="text-muted">A convenir</span>{/if}
                    </p>
                    <small class="text-muted">Propuesto el {$s->creado_en|date_format:'%d/%m/%Y'}</small>
                </div>
                <div class="d-flex flex-column gap-2" style="min-width:160px;">
                    <form action="aprobarServicio/{$s->id}" method="POST"
                          onsubmit="return confirm('¿Aprobar el servicio «{$s->titulo}»? Se publicará en el catálogo.')">
                        <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">
                        <button type="submit" class="btn btn-success btn-sm w-100">✓ Aprobar</button>
                    </form>
                    <button type="button" class="btn btn-danger btn-sm"
                            data-bs-toggle="modal" data-bs-target="#modalRechazo{$s->id}">
                       ✕ Rechazar
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal de motivo de rechazo -->
        <div class="modal fade" id="modalRechazo{$s->id}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="rechazarServicio/{$s->id}" method="POST">
                        <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">
                        <div class="modal-header">
                            <h5 class="modal-title">Rechazar «{$s->titulo}»</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label">Motivo de rechazo</label>
                            <textarea class="form-control" name="motivo_rechazo" rows="3" required
                                      placeholder="Ej: Descripción demasiado corta, precio irreal..."></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-danger">Confirmar rechazo</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {/foreach}
    {else}
        <p class="text-center text-muted py-5">No hay servicios pendientes de revisión. ¡Todo al día!</p>
    {/if}
</div>

{include file="Templates/Shared/footer.tpl"}
