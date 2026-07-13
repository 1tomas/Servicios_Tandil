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
                                    <a href="Public/uploads/docs/{$u->ruta_foto_dni_frente}" target="_blank"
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
                                    <a href="validarDocumento/{$u->id}"
                                       class="btn btn-sm btn-success"
                                       onclick="return confirm('¿Validar el documento de {$u->nombre}?')">
                                       ✓ Validar
                                    </a>
                                    <a href="rechazarDocumento/{$u->id}"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('¿Rechazar el documento de {$u->nombre}?')">
                                       ✕ Rechazar
                                    </a>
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

    <!-- Perfiles pendientes de re-moderación por cambio de rubro -->
    <div class="card p-3 mt-4">
        <h4 class="mb-3">Perfiles pendientes de re-moderación
            <span class="badge bg-warning text-dark">{$perfiles_pendientes|count}</span>
        </h4>
        <p class="text-muted small">
            Estos prestadores cambiaron su rubro y quedaron ocultos del catálogo hasta su revisión.
        </p>
        <div class="table-responsive">
            <table class="table table-hover" id="tablaPerfilesPendientes">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Rubro nuevo</th>
                        <th>Descripción</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    {if $perfiles_pendientes}
                        {foreach $perfiles_pendientes as $p}
                        <tr>
                            <td>{$p->id}</td>
                            <td><strong>{$p->nombre} {$p->apellido}</strong></td>
                            <td><span class="badge bg-secondary">{$p->rubro}</span></td>
                            <td><small class="text-muted">{$p->descripcion_servicio|truncate:60}</small></td>
                            <td class="text-center">
                                <a href="aprobarPerfil/{$p->id}"
                                   class="btn btn-sm btn-success"
                                   onclick="return confirm('¿Aprobar el nuevo rubro de {$p->nombre}? Volverá a ser visible en el catálogo.')">
                                   ✓ Aprobar
                                </a>
                            </td>
                        </tr>
                        {/foreach}
                    {else}
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                ✅ No hay perfiles pendientes de revisión.
                            </td>
                        </tr>
                    {/if}
                </tbody>
            </table>
        </div>
    </div>

</div>

{include file="Templates/Shared/footer.tpl"}
