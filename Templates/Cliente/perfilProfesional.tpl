{include file="Templates/Shared/header.tpl"}
{include file="Templates/Shared/navbar.tpl"}

<div class="container">
    <a href="catalogo" class="btn btn-outline-secondary btn-sm mb-3">← Volver al catálogo</a>

    {if $profesional}
    <div class="row">
        <div class="col-md-4">
            <div class="card p-3 text-center mb-4">
                {if $profesional->foto_perfil}
                    <img src="{$smarty.const.BASE_URL}Public/uploads/docs/{$profesional->foto_perfil}"
                         class="rounded-circle mb-3 mx-auto"
                         style="width:140px; height:140px; object-fit:cover;"
                         alt="{$profesional->nombre}">
                {else}
                    <div class="rounded-circle bg-secondary text-white mx-auto mb-3 d-flex align-items-center justify-content-center"
                         style="width:140px; height:140px; font-size:48px;">
                        {$profesional->nombre|substr:0:1|upper}
                    </div>
                {/if}
                <h4>{$profesional->nombre} {$profesional->apellido}</h4>
<div class="mb-3">
    {if $profesional->cantidad_resenas > 0}
        <span class="text-warning fs-5">★</span>
        <div class="text-muted small">{$profesional->promedio_puntuacion|string_format:"%.1f"} de 5 ({$profesional->cantidad_resenas} reseñas)</div>
    {else}
        <div class="text-muted small">Sin reseñas todavía</div>
    {/if}
</div>

                <!-- Contacto -->
                {if $profesional->whatsapp}
                    <a href="https://wa.me/{$profesional->whatsapp}" target="_blank"
                       class="btn btn-success w-100 mb-2">
                       💬 Contactar por WhatsApp
                    </a>
                {/if}
                {if $profesional->telefono}
                    <a href="tel:{$profesional->telefono}" class="btn btn-outline-secondary w-100">
                       📞 {$profesional->telefono}
                    </a>
                {/if}
                {if !$profesional->whatsapp && !$profesional->telefono}
                    <p class="text-muted small">Este profesional no publicó datos de contacto.</p>
                {/if}
            </div>
        </div>

        <div class="col-md-8">
            <div class="card p-4 mb-4">
                <h5 class="mb-3">Servicios que ofrece</h5>
                {if $servicios}
                    {foreach $servicios as $s}
                    <div class="border-bottom pb-3 mb-3">
                        <span class="badge bg-secondary mb-1">{$s->categoria}</span>
                        <h6 class="mb-1">{$s->titulo}</h6>
                        <p class="text-muted mb-1">{$s->descripcion|default:'Sin descripción.'}</p>
                        {if $s->precio}
                            <strong>${$s->precio}</strong>
                        {/if}
                    </div>
                    {/foreach}
                {else}
                    <p class="text-muted mb-0">Este profesional todavía no tiene servicios publicados.</p>
                {/if}
            </div>

                            {if isset($smarty.get.exito)}
                    <div class="alert alert-success">✓ {$smarty.get.exito}</div>
                {/if}
                {if isset($smarty.get.error)}
                    <div class="alert alert-danger">✕ {$smarty.get.error}</div>
                {/if}
            <!-- Reseñas -->
            <div class="card p-4">
                <h5 class="mb-3">Reseñas ({$resenas|count})</h5>
                {if $resenas}
                    {foreach $resenas as $r}
                    <div class="border-bottom pb-2 mb-2">
                        <strong>{$r->cliente_nombre} {$r->cliente_apellido}</strong>
                        
                        <span class="text-warning ms-2">{$r->puntuacion} ★</span>
                        
                        <p class="mb-1">{$r->comentario}</p>
                        <small class="text-muted">{$r->creado_en|date_format:'%d/%m/%Y'}</small>
                    </div>
                    {/foreach}
                {else}
                    <p class="text-muted">Todavía no hay reseñas para este profesional.</p>
                {/if}

                <!-- Formulario de reseña: solo clientes logueados que no hayan reseñado -->
                {if isset($smarty.session.readyLogged) && $smarty.session.rol == 'cliente'}
                    {if !$ya_reseno}
                        {if $profesional->acepta_resenas}
                        <hr>
                        <h6>Dejá tu reseña</h6>
                        <form action="dejarResena/{$profesional->id}" method="POST">
                        <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">
                            <div class="mb-3">
                                <label class="form-label">Puntuación</label>
                                <select class="form-select" name="puntuacion" required>
                                    <option value="">Elegí una puntuación</option>
                                    <option value="5">★★★★★ Excelente</option>
                                    <option value="4">★★★★ Muy bueno</option>
                                    <option value="3">★★★ Bueno</option>
                                    <option value="2">★★ Regular</option>
                                    <option value="1">★ Malo</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Comentario</label>
                                <textarea class="form-control" name="comentario" rows="3"
                                          placeholder="Contanos tu experiencia..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Enviar reseña</button>
                        </form>
                        {else}
                        <hr>
                        <p class="text-muted">Este profesional no está aceptando nuevas reseñas por el momento.</p>
                        {/if}
                    {else}
                        <hr>
                        <p class="text-muted">Ya dejaste tu reseña para este profesional. ¡Gracias!</p>
                    {/if}
                {elseif !isset($smarty.session.readyLogged)}
                    <hr>
                    <p class="text-muted">
                        <a href="login">Iniciá sesión</a> como cliente para dejar tu reseña.
                    </p>
                {/if}
            </div>
        </div>
    </div>
    {else}
        <p class="text-center text-muted py-5">Profesional no encontrado.</p>
    {/if}
</div>

{include file="Templates/Shared/footer.tpl"}
