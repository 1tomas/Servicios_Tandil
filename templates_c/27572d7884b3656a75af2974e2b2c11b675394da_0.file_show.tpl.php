<?php
/* Smarty version 5.8.0, created on 2026-07-11 18:00:40
  from 'file:./Templates/Usuarios/show.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a5268a8187146_24630908',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '27572d7884b3656a75af2974e2b2c11b675394da' => 
    array (
      0 => './Templates/Usuarios/show.tpl',
      1 => 1783725320,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:Templates/Shared/header.tpl' => 1,
    'file:Templates/Shared/navbar.tpl' => 1,
    'file:Templates/Usuarios/edit.tpl' => 1,
    'file:Templates/Shared/footer.tpl' => 1,
  ),
))) {
function content_6a5268a8187146_24630908 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Usuarios';
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/navbar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="container">
    <a href="usuariosHome" class="btn btn-outline-secondary btn-sm mb-3">← Volver a usuarios</a>

    <div class="row">
        <div class="col-md-6">
            <div class="card p-4 mb-4">
                <h4><?php echo $_smarty_tpl->getValue('usuario')->nombre;?>
 <?php echo $_smarty_tpl->getValue('usuario')->apellido;?>
</h4>
                <hr>
                <p><strong>ID:</strong> <?php echo $_smarty_tpl->getValue('usuario')->id;?>
</p>
                <p><strong>DNI:</strong> <code><?php echo $_smarty_tpl->getValue('usuario')->dni;?>
</code></p>
                <p><strong>Email:</strong> <?php echo $_smarty_tpl->getValue('usuario')->email;?>
</p>
                <p><strong>Rol:</strong>
                    <span class="badge <?php if ($_smarty_tpl->getValue('usuario')->rol == 'prestador') {?>bg-primary<?php } else { ?>bg-secondary<?php }?>">
                        <?php echo $_smarty_tpl->getValue('usuario')->rol;?>

                    </span>
                </p>
                <p><strong>Estado:</strong>
                    <span class="badge <?php if ($_smarty_tpl->getValue('usuario')->activo) {?>bg-success<?php } else { ?>bg-danger<?php }?>">
                        <?php if ($_smarty_tpl->getValue('usuario')->activo) {?>Activo<?php } else { ?>Inactivo<?php }?>
                    </span>
                </p>
                <p><strong>Documento:</strong>
                    <span class="badge <?php if ($_smarty_tpl->getValue('usuario')->documento_validado) {?>bg-success<?php } else { ?>bg-warning text-dark<?php }?>">
                        <?php if ($_smarty_tpl->getValue('usuario')->documento_validado) {?>Validado<?php } else { ?>Pendiente<?php }?>
                    </span>
                </p>
                <p><strong>Registrado:</strong> <?php echo $_smarty_tpl->getSmarty()->getModifierCallback('date_format')($_smarty_tpl->getValue('usuario')->creado_en,'%d/%m/%Y');?>
</p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-4 mb-4">
                <h5>Foto del DNI (frente)</h5>
                <?php if ($_smarty_tpl->getValue('usuario')->ruta_foto_dni_frente) {?>
                    <img src="Public/uploads/docs/<?php echo $_smarty_tpl->getValue('usuario')->ruta_foto_dni_frente;?>
"
                         alt="Foto del DNI" class="img-fluid rounded mb-3">
                    <?php if ((true && (true && null !== ($_SESSION['readyLogged'] ?? null))) && !$_smarty_tpl->getValue('usuario')->documento_validado) {?>
                        <div class="btn-group w-100">
                            <a href="validarDocumento/<?php echo $_smarty_tpl->getValue('usuario')->id;?>
"
                               class="btn btn-success"
                               onclick="return confirm('¿Validar el documento?')">✓ Validar</a>
                            <a href="rechazarDocumento/<?php echo $_smarty_tpl->getValue('usuario')->id;?>
"
                               class="btn btn-danger"
                               onclick="return confirm('¿Rechazar el documento?')">✕ Rechazar</a>
                        </div>
                    <?php }?>
                <?php } else { ?>
                    <p class="text-muted">Este usuario no subió ningún documento.</p>
                <?php }?>
            </div>
        </div>
    </div>

    <?php if ((true && (true && null !== ($_SESSION['readyLogged'] ?? null)))) {?>
        <?php $_smarty_tpl->renderSubTemplate("file:Templates/Usuarios/edit.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>
    <?php }?>
</div>

<?php $_smarty_tpl->renderSubTemplate("file:Templates/Shared/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
