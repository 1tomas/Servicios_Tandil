<?php
/* Smarty version 5.8.0, created on 2026-07-15 16:01:59
  from 'file:./Templates/Usuarios/home.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a5792d7b8b9d1_23771962',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '70c0a8cb0ae452fbdb458688bd07647f2fe8e925' => 
    array (
      0 => './Templates/Usuarios/home.tpl',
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
function content_6a5792d7b8b9d1_23771962 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Usuarios';
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/navbar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Usuarios</h3>
        <div class="btn-group">
            <a href="usuariosHome" class="btn btn-sm <?php if ($_smarty_tpl->getValue('filtro_rol') == '') {?>btn-secondary<?php } else { ?>btn-outline-secondary<?php }?>">Todos</a>
            <a href="usuariosHome?rol=cliente" class="btn btn-sm <?php if ($_smarty_tpl->getValue('filtro_rol') == 'cliente') {?>btn-secondary<?php } else { ?>btn-outline-secondary<?php }?>">Clientes</a>
            <a href="usuariosHome?rol=prestador" class="btn btn-sm <?php if ($_smarty_tpl->getValue('filtro_rol') == 'prestador') {?>btn-secondary<?php } else { ?>btn-outline-secondary<?php }?>">Prestadores</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>DNI</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Documento</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($_smarty_tpl->getValue('usuarios')) {?>
                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('usuarios'), 'u');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('u')->value) {
$foreach0DoElse = false;
?>
                    <tr class="<?php if (!$_smarty_tpl->getValue('u')->activo) {?>table-secondary<?php }?>">
                        <td><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->id), ENT_QUOTES, 'UTF-8');?>
</td>
                        <td>
                            <a href="getUsuario/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->id), ENT_QUOTES, 'UTF-8');?>
" class="text-decoration-none fw-bold">
                                <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->nombre), ENT_QUOTES, 'UTF-8');?>
 <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->apellido), ENT_QUOTES, 'UTF-8');?>

                            </a>
                            <br><small class="text-muted"><?php echo htmlspecialchars((string) ($_smarty_tpl->getSmarty()->getModifierCallback('date_format')($_smarty_tpl->getValue('u')->creado_en,'%d/%m/%Y')), ENT_QUOTES, 'UTF-8');?>
</small>
                        </td>
                        <td><code><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->dni), ENT_QUOTES, 'UTF-8');?>
</code></td>
                        <td><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->email), ENT_QUOTES, 'UTF-8');?>
</td>
                        <td>
                            <span class="badge <?php if ($_smarty_tpl->getValue('u')->rol == 'prestador') {?>bg-primary<?php } else { ?>bg-secondary<?php }?>">
                                <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->rol), ENT_QUOTES, 'UTF-8');?>

                            </span>
                        </td>
                        <td>
                            <span class="badge <?php if ($_smarty_tpl->getValue('u')->activo) {?>bg-success<?php } else { ?>bg-danger<?php }?>">
                                <?php if ($_smarty_tpl->getValue('u')->activo) {?>Activo<?php } else { ?>Inactivo<?php }?>
                            </span>
                        </td>
                        <td>
                            <span class="badge <?php if ($_smarty_tpl->getValue('u')->documento_validado) {?>bg-success<?php } else { ?>bg-warning text-dark<?php }?>">
                                <?php if ($_smarty_tpl->getValue('u')->documento_validado) {?>Validado<?php } else { ?>Pendiente<?php }?>
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="getUsuario/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->id), ENT_QUOTES, 'UTF-8');?>
" class="btn btn-sm btn-outline-info">Ver</a>
                                <?php if ((true && (true && null !== ($_SESSION['readyLogged'] ?? null)))) {?>
                                    <a href="editUsuario/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->id), ENT_QUOTES, 'UTF-8');?>
" class="btn btn-sm btn-warning">Editar</a>
                                    <form action="toggleUsuario/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->id), ENT_QUOTES, 'UTF-8');?>
" method="POST" class="d-inline"
                                          onsubmit="return confirm('<?php if ($_smarty_tpl->getValue('u')->activo) {?>¿Desactivar<?php } else { ?>¿Activar<?php }?> a <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->nombre), ENT_QUOTES, 'UTF-8');?>
?')">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) ($_SESSION['csrf_token']), ENT_QUOTES, 'UTF-8');?>
">
                                        <button type="submit" class="btn btn-sm <?php if ($_smarty_tpl->getValue('u')->activo) {?>btn-outline-secondary<?php } else { ?>btn-outline-success<?php }?>">
                                            <?php if ($_smarty_tpl->getValue('u')->activo) {?>Desactivar<?php } else { ?>Activar<?php }?>
                                        </button>
                                    </form>
                                    <form action="deleteUsuario/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->id), ENT_QUOTES, 'UTF-8');?>
" method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Eliminar permanentemente a <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->nombre), ENT_QUOTES, 'UTF-8');?>
 <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('u')->apellido), ENT_QUOTES, 'UTF-8');?>
?')">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) ($_SESSION['csrf_token']), ENT_QUOTES, 'UTF-8');?>
">
                                        <button type="submit" class="btn btn-sm btn-danger">Borrar</button>
                                    </form>
                                <?php }?>
                            </div>
                        </td>
                    </tr>
                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                <?php } else { ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No hay usuarios registrados.</td>
                    </tr>
                <?php }?>
            </tbody>
        </table>
    </div>
</div>

<?php $_smarty_tpl->renderSubTemplate("file:Templates/Shared/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
