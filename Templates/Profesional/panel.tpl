{include file="Templates/Shared/header.tpl"}
{include file="Templates/Shared/navbar.tpl"}

<div class="container">
    <h3 class="mb-4">Mi panel de profesional</h3>

    <div class="alert {if $profesional->documento_validado}alert-success{else}alert-warning{/if} mb-4">
        {if $profesional->documento_validado}
            ✓ Tu identidad fue validada. Tu perfil ya es visible en el catálogo.
        {else}
            ⏳ Tu identidad todavía no fue validada por un administrador.
            Subí tus documentos para poder publicar tu perfil.
        {/if}
    </div>

    {if $profesional->motivo_rechazo}
        <div class="alert alert-danger mb-4">
            <strong>Tu documentación fue rechazada:</strong> {$profesional->motivo_rechazo}
            <br><small>Volvé a subir los documentos corregidos más abajo.</small>
        </div>
    {/if}

    {if $exito}
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {$exito}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    {/if}
    {if $error}
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {$error}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    {/if}

    <div class="row">
        <div class="col-md-6">
            <div class="card p-4 mb-4">
                <h5 class="mb-3">Documentos de identidad</h5>

                {if $profesional->documento_validado}
                    <div class="text-center py-4">
                        <div class="display-6 text-success mb-2">✓</div>
                        <h5 class="text-success">Identidad Validada</h5>
                        <p class="text-muted small mb-0">
                            Tus documentos ya fueron revisados y aprobados por un administrador.
                            No es necesario volver a subirlos.
                        </p>
                    </div>
                {else}
                <form action="profesional/subirDocumentos" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">

                    <div class="mb-3">
                        <label class="form-label">Foto del DNI (frente)</label>
                        <input type="file" class="form-control" name="dni_frente" accept="image/*">
                        {if $profesional->ruta_foto_dni_frente}
                            <div class="form-text text-success">✓ Ya subiste este archivo.</div>
                        {/if}
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto del DNI (dorso)</label>
                        <input type="file" class="form-control" name="dni_dorso" accept="image/*">
                        {if $profesional->ruta_foto_dni_dorso}
                            <div class="form-text text-success">✓ Ya subiste este archivo.</div>
                        {/if}
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Selfie sosteniendo el DNI</label>
                        <input type="file" class="form-control" name="selfie" accept="image/*">
                        {if $profesional->ruta_foto_selfie}
                            <div class="form-text text-success">✓ Ya subiste este archivo.</div>
                        {/if}
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Comprobante de CUIT/CUIL o matrícula
                            <small class="text-muted">(opcional)</small>
                        </label>
                        <input type="file" class="form-control" name="comprobante" accept="image/*,.pdf">
                        {if $profesional->ruta_comprobante}
                            <div class="form-text text-success">✓ Ya subiste este archivo.</div>
                        {/if}
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Subir documentos</button>
                </form>
                {/if}
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-4 mb-4">
                <h5 class="mb-3">Foto y contacto</h5>
                <form action="profesional/guardarPerfil" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">

                    <div class="mb-3">
                        <label class="form-label">Foto de perfil</label>
                        <input type="file" class="form-control" name="foto_perfil" accept="image/*">
                        {if $profesional->foto_perfil}
                            <img src="{$smarty.const.BASE_URL}Public/uploads/docs/{$profesional->foto_perfil}"
                                 class="rounded-circle mt-2" style="width:80px; height:80px; object-fit:cover;">
                        {/if}
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">WhatsApp</label>
                            <input type="text" class="form-control" name="whatsapp"
                                   value="{$profesional->whatsapp}" placeholder="549XXXXXXXXXX">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" class="form-control" name="telefono"
                                   value="{$profesional->telefono}" placeholder="Opcional">
                        </div>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="acepta_resenas"
                               id="acepta_resenas" {if $profesional->acepta_resenas}checked{/if}>
                        <label class="form-check-label" for="acepta_resenas">
                            Aceptar nuevas reseñas de clientes
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Guardar</button>
                </form>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        
        <div class="col-md-4">
            <div class="card p-4 border-primary">
                <h5 class="mb-3 text-primary">Mi servicio</h5>
                <p class="small text-muted">Elegí tu rubro y contale a los clientes qué servicio ofrecés dentro de ese rubro. Un administrador lo revisa antes de publicarlo.</p>
                <form action="proponer" method="POST">
                    <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Rubro</label>
                        <select class="form-select" name="categoria" required>
                            <option value="">Elegí tu rubro...</option>
                            {foreach $categorias as $c}
                                <option value="{$c}">{$c}</option>
                            {/foreach}
                        </select>
                        <div class="form-text">Si no encontrás tu rubro, pedile a un administrador que lo agregue.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre de tu servicio</label>
                        <input type="text" class="form-control" name="titulo" required placeholder="Ej: Colocador de muebles">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Descripción</label>
                        <textarea class="form-control" name="descripcion" rows="3" placeholder="Contale a los clientes en qué consiste tu servicio..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Precio</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control" name="precio" placeholder="0.00" step="0.01">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Enviar a revisión</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card p-4">
                <h5 class="mb-3">Mis Servicios Publicados / En Revisión</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Servicio / Categoría</th>
                                <th>Precio base</th>
                                <th>Estado</th>
                                <th>Feedback del Admin</th>
                            </tr>
                        </thead>
                        <tbody>
                            {if $servicios}
                                {foreach $servicios as $s}
                                <tr>
                                    <td>
                                        <strong>{$s->titulo}</strong><br>
                                        <span class="badge bg-secondary">{$s->categoria}</span>
                                    </td>
                                    <td>${$s->precio}</td>
                                    <td>
                                        {if $s->estado == 'aprobado'}
                                            <span class="badge bg-success">✓ Aprobado</span>
                                        {elseif $s->estado == 'pendiente'}
                                            <span class="badge bg-warning text-dark">⏳ En Revisión</span>
                                        {elseif $s->estado == 'rechazado'}
                                            <span class="badge bg-danger">✕ Rechazado</span>
                                        {else}
                                            <span class="badge bg-secondary">{$s->estado|capitalize}</span>
                                        {/if}
                                    </td>
                                    <td>
                                        {if $s->estado == 'rechazado' && $s->motivo_rechazo}
                                            <small class="text-danger">{$s->motivo_rechazo}</small>
                                        {elseif $s->estado == 'aprobado'}
                                            <small class="text-success">Visible en el catálogo</small>
                                        {else}
                                            <span class="text-muted">-</span>
                                        {/if}
                                    </td>
                                </tr>
                                {/foreach}
                            {else}
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        Todavía no propusiste ningún servicio. Usá el formulario para empezar.
                                    </td>
                                </tr>
                            {/if}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>

{include file="Templates/Shared/footer.tpl"}