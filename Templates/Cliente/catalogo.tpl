{include file="Templates/Shared/header.tpl"}
{include file="Templates/Shared/navbar.tpl"}

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h3 class="mb-0">Profesionales disponibles</h3>
        <form method="GET" action="catalogo" class="d-flex gap-2 flex-wrap">
            <input type="hidden" name="action" value="catalogo">
            <input type="search" class="form-control" name="q" value="{$busqueda}"
                   placeholder="Buscar por servicio o nombre..." style="min-width:220px;">
            <select class="form-select" name="rubro" onchange="this.form.submit()">
                <option value="">Todos los rubros</option>
                {foreach $rubros as $r}
                    <option value="{$r->categoria}" {if $rubro_activo == $r->categoria}selected{/if}>
                        {$r->categoria}
                    </option>
                {/foreach}
            </select>
            <button type="submit" class="btn btn-primary">Buscar</button>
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
                <p class="text-center text-muted py-5">
                    {if $busqueda}
                        No encontramos resultados para "{$busqueda}".
                    {else}
                        No hay profesionales disponibles en este rubro todavía.
                    {/if}
                </p>
            </div>
        {/if}
    </div>

    {if $total_paginas > 1}
    <nav class="d-flex justify-content-center mt-3 mb-5">
        <ul class="pagination">
            {for $p=1 to $total_paginas}
                <li class="page-item {if $p == $pagina}active{/if}">
                    <a class="page-link"
                       href="catalogo?pagina={$p}{if $rubro_activo}&rubro={$rubro_activo|escape:'url'}{/if}{if $busqueda}&q={$busqueda|escape:'url'}{/if}">
                        {$p}
                    </a>
                </li>
            {/for}
        </ul>
    </nav>
    {/if}
</div>

{include file="Templates/Shared/footer.tpl"}
