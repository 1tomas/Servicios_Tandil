<?php
/* Smarty version 5.8.0, created on 2026-06-12 19:37:00
  from 'file:./Templates/Auth/login.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a2c43bcdef1b6_03042688',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '91803bb8a5a8cb424435a28ac085e9ec8582b57d' => 
    array (
      0 => './Templates/Auth/login.tpl',
      1 => 1781162676,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:Templates/header.tpl' => 1,
    'file:Templates/footer.tpl' => 1,
  ),
))) {
function content_6a2c43bcdef1b6_03042688 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Auth';
$_smarty_tpl->renderSubTemplate("file:Templates/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="container">
    <h1><?php echo $_smarty_tpl->getValue('titulo');?>
</h1>
    <form method="POST" action="loginVerify" class="login">
        <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <input type="email" class="form-control" id="email" name="email"
                   aria-describedby="emailHelp" placeholder="Ingresá tu e-mail" required>
            <div id="emailHelp" class="form-text">Tus datos están a salvo.</div>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" class="form-control" id="password" name="password"
                   placeholder="Ingresá tu contraseña" required>
        </div>
        <button type="submit" class="btn btn-primary">Iniciar sesión</button>

        <a href="register" class="d-block mt-3">¿No estás registrado?</a>
        <?php if ($_smarty_tpl->getValue('error') != '') {?>
            <h3 class="alert alert-danger mt-3"><?php echo $_smarty_tpl->getValue('error');?>
</h3>
        <?php }?>
    </form>
</div>

<?php $_smarty_tpl->renderSubTemplate("file:Templates/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
