<?php
/* Smarty version 5.8.0, created on 2026-07-13 18:15:56
  from 'file:./Templates/Admin/home.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a550f3c38a7d1_70662156',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '80bfe8b5f1c17d387165251b5006397982a916bc' => 
    array (
      0 => './Templates/Admin/home.tpl',
      1 => 1783796290,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:Templates/Shared/header.tpl' => 1,
    'file:Templates/Shared/navbar.tpl' => 1,
    'file:Templates/Shared/footer.tpl' => 1,
  ),
))) {
function content_6a550f3c38a7d1_70662156 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Admin';
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/navbar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="container">

    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center p-3">
                <h6 class="text-muted">Usuarios totales</h6>
                <h2><?php echo $_smarty_tpl->getValue('stats_usuarios')->total;?>
</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-3 border-warning">
                <h6 class="text-muted">Pendientes de validación</h6>
                <h2 class="text-warning"><?php echo $_smarty_tpl->getValue('stats_usuarios')->pendientes;?>
</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-3 border-success">
                <h6 class="text-muted">Usuarios validados</h6>
                <h2 class="text-success"><?php echo $_smarty_tpl->getValue('stats_usuarios')->validados;?>
</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-3">
                <h6 class="text-muted">Servicios activos</h6>
                <h2><?php echo $_smarty_tpl->getValue('stats_servicios')->activos;?>
</h2>
            </div>
        </div>
    </div>

    <!-- Tabla de pendientes -->
    <div class="card p-3">
        <h4 class="mb-3">Documentos pendientes de revisión
            <span class="badge bg-warning text-dark"><?php echo $_smarty_tpl->getSmarty()->getModifierCallback('count')($_smarty_tpl->getValue('pendientes'));?>
</span>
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
                    <?php if ($_smarty_tpl->getValue('pendientes')) {?>
                        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('pendientes'), 'u');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('u')->value) {
$foreach0DoElse = false;
?>
                        <tr>
                            <td><?php echo $_smarty_tpl->getValue('u')->id;?>
</td>
                            <td><strong><?php echo $_smarty_tpl->getValue('u')->nombre;?>
 <?php echo $_smarty_tpl->getValue('u')->apellido;?>
</strong></td>
                            <td><code><?php echo $_smarty_tpl->getValue('u')->dni;?>
</code></td>
                            <td><?php echo $_smarty_tpl->getValue('u')->email;?>
</td>
                            <td><?php echo $_smarty_tpl->getSmarty()->getModifierCallback('date_format')($_smarty_tpl->getValue('u')->creado_en,'%d/%m/%Y');?>
</td>
                            <td>
                                <?php if ($_smarty_tpl->getValue('u')->ruta_foto_dni_frente) {?>
                                    <a href="Public/uploads/docs/<?php echo $_smarty_tpl->getValue('u')->ruta_foto_dni_frente;?>
" target="_blank"
                                       class="btn btn-sm btn-outline-secondary">Ver foto</a>
                                <?php } else { ?>
                                    <span class="text-muted">Sin archivo</span>
                                <?php }?>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="verValidacion/<?php echo $_smarty_tpl->getValue('u')->id;?>
"
                                       class="btn btn-sm btn-outline-info">
                                       🔍 Ver docs
                                    </a>
                                    <a href="validarDocumento/<?php echo $_smarty_tpl->getValue('u')->id;?>
"
                                       class="btn btn-sm btn-success"
                                       onclick="return confirm('¿Validar el documento de <?php echo $_smarty_tpl->getValue('u')->nombre;?>
?')">
                                       ✓ Validar
                                    </a>
                                    <a href="rechazarDocumento/<?php echo $_smarty_tpl->getValue('u')->id;?>
"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('¿Rechazar el documento de <?php echo $_smarty_tpl->getValue('u')->nombre;?>
?')">
                                       ✕ Rechazar
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                ✅ No hay documentos pendientes.
                            </td>
                        </tr>
                    <?php }?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Perfiles pendientes de re-moderación por cambio de rubro -->
    <div class="card p-3 mt-4">
        <h4 class="mb-3">Perfiles pendientes de re-moderación
            <span class="badge bg-warning text-dark"><?php echo $_smarty_tpl->getSmarty()->getModifierCallback('count')($_smarty_tpl->getValue('perfiles_pendientes'));?>
</span>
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
                    <?php if ($_smarty_tpl->getValue('perfiles_pendientes')) {?>
                        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('perfiles_pendientes'), 'p');
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('p')->value) {
$foreach1DoElse = false;
?>
                        <tr>
                            <td><?php echo $_smarty_tpl->getValue('p')->id;?>
</td>
                            <td><strong><?php echo $_smarty_tpl->getValue('p')->nombre;?>
 <?php echo $_smarty_tpl->getValue('p')->apellido;?>
</strong></td>
                            <td><span class="badge bg-secondary"><?php echo $_smarty_tpl->getValue('p')->rubro;?>
</span></td>
                            <td><small class="text-muted"><?php echo $_smarty_tpl->getSmarty()->getModifierCallback('truncate')($_smarty_tpl->getValue('p')->descripcion_servicio,60);?>
</small></td>
                            <td class="text-center">
                                <a href="aprobarPerfil/<?php echo $_smarty_tpl->getValue('p')->id;?>
"
                                   class="btn btn-sm btn-success"
                                   onclick="return confirm('¿Aprobar el nuevo rubro de <?php echo $_smarty_tpl->getValue('p')->nombre;?>
? Volverá a ser visible en el catálogo.')">
                                   ✓ Aprobar
                                </a>
                            </td>
                        </tr>
                        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                ✅ No hay perfiles pendientes de revisión.
                            </td>
                        </tr>
                    <?php }?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php $_smarty_tpl->renderSubTemplate("file:Templates/Shared/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
