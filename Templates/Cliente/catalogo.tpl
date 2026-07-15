{include file="Templates/Shared/header.tpl"}
{include file="Templates/Shared/navbar.tpl"}

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Profesionales disponibles</h3>
        <form method="GET" action="catalogo" class="d-flex">
            <select class="form-select" name="rubro" onchange="this.form.submit()">
                <option value="">Todos los rubros</option>
                {foreach $rubros as $r}
                    <option value="{$r->categoria}" {if $rubro_activo == $r->categoria}selected{/if}>
                        {$r->categoria}
                    </option>
                {/foreach}
            </select>
            <input type="hidden" name="action" value="catalogo">
        </form>
    </div>

    <div class="row" id="catalogoGrid">
        {if $profesionales}
            {foreach $profesionales as $p}
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    {if $p->foto_perfil}
                        <img src="{$smarty.const.BASE_URL}Public/uploads/docs/{$p->foto_perfil}"
                             class="card-img-top" style="height:200px; object-fit:cover;"
                             alt="{$p->nombre}">
                    {else}
                        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center text-white"
                             style="height:200px; font-size:42px;">
                            {$p->nombre|substr:0:1|upper}
                        </div>
                    {/if}
                    <div class="card-body">
                        <h5 class="card-title">{$p->nombre} {$p->apellido}</h5>

                        {if $p->categoria}
                            <span class="badge bg-secondary mb-2">{$p->categoria}</span>
                        {/if}

                        <p class="mb-1"><strong>{$p->titulo}</strong></p>
                        <p class="card-text text-muted">
                            {$p->descripcion|default:'Sin descripción.'|truncate:90}
                        </p>

                        <div class="mb-2">
                            {if $p->cantidad_resenas > 0}
                                <span class="text-warning">★</span>
                                <small class="text-muted">{$p->promedio_puntuacion|string_format:"%.1f"} ({$p->cantidad_resenas} reseñas)</small>
                            {else}
                                <small class="text-muted">Sin reseñas todavía</small>
                            {/if}
                        </div>

                        <a href="verProfesional/{$p->profesional_id}" class="btn btn-primary w-100">Ver perfil</a>
                    </div>
                </div>
            </div>
            {/foreach}
        {else}
            <div class="col-12">
                <p class="text-center text-muted py-5">No hay profesionales disponibles en este rubro todavía.</p>
            </div>
        {/if}
    </div>
</div>

{include file="Templates/Shared/footer.tpl"}
