{include file="Templates/Shared/header.tpl"}
{include file="Templates/Shared/navbar.tpl"}

<div class="container">

    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center p-3">
                <h6 class="text-muted">Usuarios totales</h6>
                <h2>{$stats_usuarios->total}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-3 border-warning">
                <h6 class="text-muted">Pendientes de validación</h6>
                <h2 class="text-warning">{$stats_usuarios->pendientes}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-3 border-success">
                <h6 class="text-muted">Usuarios validados</h6>
                <h2 class="text-success">{$stats_usuarios->validados}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-3">
                <h6 class="text-muted">Servicios activos</h6>
                <h2>{$stats_servicios->activos}</h2>
            </div>
        </div>
    </div>

    <!-- Tabla de pendientes -->
    <div class="card p-3">
        <h4 class="mb-3">Documentos pendientes de revisión
            <span class="badge bg-warning text-dark">{$pendientes|count}</span>
        </h4>
        <div class="table-responsive">
            <table class="table table-hover" id="tablaPendientesDocs">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>DNI</th>
                        <th>Email</th>
                        <th>Registro</th>
                        <th>Documento</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    {if $pendientes}
                        {foreach $pendientes as $u}
                        <tr>
                            <td>{$u->id}</td>
                            <td><strong>{$u->nombre} {$u->apellido}</strong></td>
                            <td><code>{$u->dni}</code></td>
                            <td>{$u->email}</td>
                            <td>{$u->creado_en|date_format:'%d/%m/%Y'}</td>
                            <td>
                                {if $u->ruta_foto_dni_frente}
                                    <a href="{$smarty.const.BASE_URL}Public/uploads/docs/{$u->ruta_foto_dni_frente}" target="_blank"
                                       class="btn btn-sm btn-outline-secondary">Ver foto</a>
                                {else}
                                    <span class="text-muted">Sin archivo</span>
                                {/if}
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="verValidacion/{$u->id}"
                                       class="btn btn-sm btn-outline-info">
                                       🔍 Ver docs
                                    </a>
                                    <form action="validarDocumento/{$u->id}" method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Validar el documento de {$u->nombre}?')">
                                        <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">
                                        <button type="submit" class="btn btn-sm btn-success">✓ Validar</button>
                                    </form>
                                    <form action="rechazarDocumento/{$u->id}" method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Rechazar el documento de {$u->nombre}?')">
                                        <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">
                                        <input type="hidden" name="motivo" value="Rechazado por el administrador.">
                                        <button type="submit" class="btn btn-sm btn-danger">✕ Rechazar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        {/foreach}
                    {else}
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                ✅ No hay documentos pendientes.
                            </td>
                        </tr>
                    {/if}
                </tbody>
            </table>
        </div>
    </div>

</div>

{include file="Templates/Shared/footer.tpl"}
