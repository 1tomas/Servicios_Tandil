{include file="Templates/Shared/header.tpl"}
{include file="Templates/Shared/navbar.tpl"}

<div class="container">
    <a href="serviciosHome" class="btn btn-outline-secondary btn-sm mb-3">← Volver a servicios</a>

    <div class="card p-4 mb-4">
        <h4>{$servicio->titulo}</h4>
        <hr>
        <p><strong>ID:</strong> {$servicio->id}</p>
        <p><strong>Prestador:</strong> {$servicio->prestador_nombre} {$servicio->prestador_apellido}</p>
        <p><strong>Categoría:</strong>
            {if $servicio->categoria}
                <span class="badge bg-secondary">{$servicio->categoria}</span>
            {else}
                <span class="text-muted">Sin categoría</span>
            {/if}
        </p>
        <p><strong>Descripción:</strong> {$servicio->descripcion}</p>
        <p><strong>Precio:</strong>
            {if $servicio->precio > 0}
                <span class="text-success fw-bold">${$servicio->precio}</span>
            {else}
                <span class="text-muted">A convenir</span>
            {/if}
        </p>
        <p><strong>Estado:</strong>
            <span class="badge {if $servicio->estado == 'aprobado'}bg-success{else}bg-warning text-dark{/if}">
                {$servicio->estado}
            </span>
        </p>
    </div>

    {if isset($smarty.session.readyLogged)}
        {include file="Templates/Servicios/edit.tpl"}
    {/if}
</div>

{include file="Templates/Shared/footer.tpl"}
