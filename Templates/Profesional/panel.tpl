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

    {if $profesional->perfil_pendiente}
        <div class="alert alert-warning mb-4">
            ⏳ Cambiaste tu rubro. Tu perfil quedó oculto del catálogo hasta que un administrador lo revise nuevamente.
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
                <h5 class="mb-3">Mi perfil público</h5>
                <form action="profesional/guardarPerfil" method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label">Foto de perfil</label>
                        <input type="file" class="form-control" name="foto_perfil" accept="image/*">
                        {if $profesional->foto_perfil}
                            <img src="Public/uploads/docs/{$profesional->foto_perfil}"
                                 class="rounded-circle mt-2" style="width:80px; height:80px; object-fit:cover;">
                        {/if}
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Rubro</label>
                        <input type="text" class="form-control" name="rubro"
                               value="{$profesional->rubro}" placeholder="Ej: Plomería, Electricidad...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción de tu servicio</label>
                        <textarea class="form-control" name="descripcion" rows="4"
                                  placeholder="Contale a los clientes qué hacés...">{$profesional->descripcion_servicio}</textarea>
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

                    <button type="submit" class="btn btn-primary w-100">Guardar perfil</button>
                </form>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        
        <div class="col-md-4">
            <div class="card p-4 border-primary">
                <h5 class="mb-3 text-primary">Proponer Nuevo Servicio</h5>
                <p class="small text-muted">Completá los datos y envialos para que un administrador los apruebe y los publique en el catálogo.</p>
                <form action="proponer" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Título del Servicio</label>
                        <input type="text" class="form-control" name="titulo" required placeholder="Ej: Instalación de Aire Acondicionado">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Categoría (Rubro)</label>
                        <input type="text" class="form-control" name="categoria" required placeholder="Ej: Refrigeración">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Precio / Tarifa base</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control" name="precio" placeholder="0.00" step="0.01">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Descripción detallada</label>
                        <textarea class="form-control" name="descripcion" rows="3" placeholder="Detallá qué incluye y qué no incluye tu servicio..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Enviar a Revisión</button>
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