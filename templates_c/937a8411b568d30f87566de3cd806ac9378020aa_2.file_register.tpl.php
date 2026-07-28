<?php
/* Smarty version 5.8.0, created on 2026-07-28 09:43:39
  from 'file:./Templates/Auth/register.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a685dab3960a0_63535568',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '937a8411b568d30f87566de3cd806ac9378020aa' => 
    array (
      0 => './Templates/Auth/register.tpl',
      1 => 1785224611,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:Templates/Shared/header.tpl' => 1,
    'file:Templates/Shared/footer.tpl' => 1,
  ),
))) {
function content_6a685dab3960a0_63535568 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Auth';
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="container">
    <h1><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('titulo')), ENT_QUOTES, 'UTF-8');?>
</h1>

    <?php if ($_smarty_tpl->getValue('error')) {?>
        <div class="alert alert-danger mt-3"><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('error')), ENT_QUOTES, 'UTF-8');?>
</div>
    <?php }?>

    <form method="POST" action="registerVerify" class="register" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) ($_SESSION['csrf_token']), ENT_QUOTES, 'UTF-8');?>
">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre"
                       value="<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('datos')['nombre']), ENT_QUOTES, 'UTF-8');?>
" placeholder="Ingresá tu nombre" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="apellido" class="form-label">Apellido</label>
                <input type="text" class="form-control" id="apellido" name="apellido"
                       value="<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('datos')['apellido']), ENT_QUOTES, 'UTF-8');?>
" placeholder="Ingresá tu apellido" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="dni" class="form-label">DNI</label>
                <input type="text" class="form-control" id="dni" name="dni"
                       value="<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('datos')['dni']), ENT_QUOTES, 'UTF-8');?>
" placeholder="Sin puntos ni espacios" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="telefono" class="form-label">Teléfono celular</label>
                <input type="tel" class="form-control" id="telefono" name="telefono"
                       value="<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('datos')['telefono']), ENT_QUOTES, 'UTF-8');?>
" placeholder="Ej: 2494123456" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Correo electrónico</label>
                <input type="email" class="form-control" id="email" name="email"
                       value="<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('datos')['email']), ENT_QUOTES, 'UTF-8');?>
" aria-describedby="emailHelp" placeholder="Ingresá tu e-mail" required>
                <div id="emailHelp" class="form-text">Tus datos están a salvo.</div>
            </div>
            <div class="col-md-6 mb-3">
                <label for="rol" class="form-label">Tipo de cuenta</label>
                <select class="form-select" id="rol" name="rol">
                    <option value="cliente" <?php if ($_smarty_tpl->getValue('datos')['rol'] == "cliente") {?>selected<?php }?>>Cliente</option>
                    <option value="prestador" <?php if ($_smarty_tpl->getValue('datos')['rol'] == "prestador") {?>selected<?php }?>>Prestador de servicios</option>
                </select>
            </div>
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



        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="acepta_terminos" required>
            <label class="form-check-label small" for="acepta_terminos">
                Acepto los <a href="terminos" target="_blank">Términos y Condiciones</a>
                y la <a href="privacidad" target="_blank">Política de Privacidad</a>
            </label>
        </div>

        <button type="submit" class="btn btn-primary">Registrarse</button>
    </form>

    <a href="login" class="d-block mt-3">¿Ya estás registrado?</a>
</div>

<?php $_smarty_tpl->renderSubTemplate("file:Templates/Shared/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
