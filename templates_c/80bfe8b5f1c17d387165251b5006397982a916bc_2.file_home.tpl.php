<?php
/* Smarty version 5.8.0, created on 2026-07-28 09:45:56
  from 'file:./Templates/Admin/home.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a685e347b9e05_09443683',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '80bfe8b5f1c17d387165251b5006397982a916bc' => 
    array (
      0 => './Templates/Admin/home.tpl',
      1 => 1784127128,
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
function content_6a685e347b9e05_09443683 (\Smarty\Template $_smarty_tpl) {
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
                <h2><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('stats_usuarios')->total), ENT_QUOTES, 'UTF-8');?>
</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-3 border-warning">
                <h6 class="text-muted">Pendientes de validación</h6>
                <h2 class="text-warning"><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('stats_usuarios')->pendientes), ENT_QUOTES, 'UTF-8');?>
</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-3 border-success">
                <h6 class="text-muted">Usuarios validados</h6>
                <h2 class="text-success"><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('stats_usuarios')->validados), ENT_QUOTES, 'UTF-8');?>
</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-3">
                <h6 class="text-muted">Servicios activos</h6>
                <h2><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('stats_servicios')->activos), ENT_QUOTES, 'UTF-8');?>
</h2>
            </div>
        </div>
    </div>

    <!-- Tabla de pendientes -->
    <div class="card p-3">
        <h4 class="mb-3">Documentos pendientes de revisión
            <span class="badge bg-warning text-dark"><?php echo htmlspecialchars((string) ($_smarty_tpl->getSmarty()->getModifierCallback('count')($_smarty_tpl->getValue('pendientes'))), ENT_QUOTES, 'UTF-8');?>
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
                            <td><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->id), ENT_QUOTES, 'UTF-8');?>
</td>
                            <td><strong><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->nombre), ENT_QUOTES, 'UTF-8');?>
 <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->apellido), ENT_QUOTES, 'UTF-8');?>
</strong></td>
                            <td><code><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->dni), ENT_QUOTES, 'UTF-8');?>
</code></td>
                            <td><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->email), ENT_QUOTES, 'UTF-8');?>
</td>
                            <td><?php echo htmlspecialchars((string) ($_smarty_tpl->getSmarty()->getModifierCallback('date_format')($_smarty_tpl->getValue('u')->creado_en,'%d/%m/%Y')), ENT_QUOTES, 'UTF-8');?>
</td>
                            <td>
                                <?php if ($_smarty_tpl->getValue('u')->ruta_foto_dni_frente) {?>
                                    <a href="<?php echo htmlspecialchars((string) ((defined('BASE_URL') ? constant('BASE_URL') : null)), ENT_QUOTES, 'UTF-8');?>
Public/uploads/docs/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->ruta_foto_dni_frente), ENT_QUOTES, 'UTF-8');?>
" target="_blank"
                                       class="btn btn-sm btn-outline-secondary">Ver foto</a>
                                <?php } else { ?>
                                    <span class="text-muted">Sin archivo</span>
                                <?php }?>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="verValidacion/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->id), ENT_QUOTES, 'UTF-8');?>
"
                                       class="btn btn-sm btn-outline-info">
                                       🔍 Ver docs
                                    </a>
                                    <form action="validarDocumento/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->id), ENT_QUOTES, 'UTF-8');?>
" method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Validar el documento de <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->nombre), ENT_QUOTES, 'UTF-8');?>
?')">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) ($_SESSION['csrf_token']), ENT_QUOTES, 'UTF-8');?>
">
                                        <button type="submit" class="btn btn-sm btn-success">✓ Validar</button>
                                    </form>
                                    <form action="rechazarDocumento/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->id), ENT_QUOTES, 'UTF-8');?>
" method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Rechazar el documento de <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->nombre), ENT_QUOTES, 'UTF-8');?>
?')">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) ($_SESSION['csrf_token']), ENT_QUOTES, 'UTF-8');?>
">
                                        <input type="hidden" name="motivo" value="Rechazado por el administrador.">
                                        <button type="submit" class="btn btn-sm btn-danger">✕ Rechazar</button>
                                    </form>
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

</div>

<?php $_smarty_tpl->renderSubTemplate("file:Templates/Shared/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
