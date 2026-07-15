<?php
/* Smarty version 5.8.0, created on 2026-07-15 13:42:59
  from 'file:./Templates/Cliente/miPerfil.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a577243c5a681_70363214',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '133133a646a64704c164b19b9990641d4acc519e' => 
    array (
      0 => './Templates/Cliente/miPerfil.tpl',
      1 => 1784126304,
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
function content_6a577243c5a681_70363214 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Cliente';
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/navbar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h3 class="mb-4">Mi perfil</h3>

            <?php if ($_smarty_tpl->getValue('exito')) {?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('exito')), ENT_QUOTES, 'UTF-8');?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php }?>
            <?php if ($_smarty_tpl->getValue('error')) {?>
                <div class="alert alert-danger"><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('error')), ENT_QUOTES, 'UTF-8');?>
</div>
            <?php }?>

            <div class="card p-4">
                <form action="guardarMiPerfil" method="POST">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) ($_SESSION['csrf_token']), ENT_QUOTES, 'UTF-8');?>
">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre"
                                   value="<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('usuario')->nombre), ENT_QUOTES, 'UTF-8');?>
" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Apellido</label>
                            <input type="text" class="form-control" name="apellido"
                                   value="<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('usuario')->apellido), ENT_QUOTES, 'UTF-8');?>
" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="text" class="form-control" name="telefono"
                               value="<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('usuario')->telefono), ENT_QUOTES, 'UTF-8');?>
" placeholder="Opcional">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('usuario')->email), ENT_QUOTES, 'UTF-8');?>
" disabled>
                        <div class="form-text">El email no se puede modificar desde aquí.</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">DNI</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('usuario')->dni), ENT_QUOTES, 'UTF-8');?>
" disabled>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Guardar cambios</button>
                </form>
            </div>

            <?php if ($_smarty_tpl->getValue('usuario')->rol == 'prestador') {?>
                <div class="text-center mt-3">
                    <a href="profesional/panel" class="btn btn-link">Ir a mi panel profesional →</a>
                </div>
            <?php }?>
        </div>
    </div>
</div>

<?php $_smarty_tpl->renderSubTemplate("file:Templates/Shared/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
