<?php
/* Smarty version 5.8.0, created on 2026-06-12 19:37:06
  from 'file:./Templates/Auth/register.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a2c43c239b835_64848344',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '937a8411b568d30f87566de3cd806ac9378020aa' => 
    array (
      0 => './Templates/Auth/register.tpl',
      1 => 1781162688,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:Templates/header.tpl' => 1,
    'file:Templates/footer.tpl' => 1,
  ),
))) {
function content_6a2c43c239b835_64848344 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Auth';
$_smarty_tpl->renderSubTemplate("file:Templates/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="container">
    <h1><?php echo $_smarty_tpl->getValue('titulo');?>
</h1>
    <form method="POST" action="registerVerify" class="register" enctype="multipart/form-data">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre"
                       placeholder="Ingresá tu nombre" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="apellido" class="form-label">Apellido</label>
                <input type="text" class="form-control" id="apellido" name="apellido"
                       placeholder="Ingresá tu apellido" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="dni" class="form-label">DNI</label>
                <input type="text" class="form-control" id="dni" name="dni"
                       placeholder="Sin puntos ni espacios" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="rol" class="form-label">Tipo de cuenta</label>
                <select class="form-select" id="rol" name="rol">
                    <option value="cliente">Cliente</option>
                    <option value="prestador">Prestador de servicios</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <input type="email" class="form-control" id="email" name="email"
                   aria-describedby="emailHelp" placeholder="Ingresá tu e-mail" required>
            <div id="emailHelp" class="form-text">Tus datos están a salvo.</div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" class="form-control" id="password" name="password"
                       placeholder="Mínimo 8 caracteres" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="password2" class="form-label">Confirmar contraseña</label>
                <input type="password" class="form-control" id="password2" name="password2"
                       placeholder="Repetí la contraseña" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="foto_dni" class="form-label">
                Foto del DNI <small class="text-muted">(JPG, PNG o WEBP — máx. 5 MB)</small>
            </label>
            <input type="file" class="form-control" id="foto_dni" name="foto_dni"
                   accept="image/jpeg,image/png,image/webp">
        </div>

        <button type="submit" class="btn btn-primary">Registrarse</button>
    </form>

    <a href="login" class="d-block mt-3">¿Ya estás registrado?</a>
    <?php if ($_smarty_tpl->getValue('error') != '') {?>
        <h3 class="alert alert-danger mt-3"><?php echo $_smarty_tpl->getValue('error');?>
</h3>
    <?php }?>
</div>

<?php $_smarty_tpl->renderSubTemplate("file:Templates/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
