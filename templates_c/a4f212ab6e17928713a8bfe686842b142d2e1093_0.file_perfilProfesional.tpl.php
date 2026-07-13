<?php
/* Smarty version 5.8.0, created on 2026-07-11 17:41:16
  from 'file:./Templates/Cliente/perfilProfesional.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a52641c1c4984_95683286',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a4f212ab6e17928713a8bfe686842b142d2e1093' => 
    array (
      0 => './Templates/Cliente/perfilProfesional.tpl',
      1 => 1783725320,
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
function content_6a52641c1c4984_95683286 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Cliente';
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/navbar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="container">
    <a href="catalogo" class="btn btn-outline-secondary btn-sm mb-3">← Volver al catálogo</a>

    <?php if ($_smarty_tpl->getValue('profesional')) {?>
    <div class="row">
        <div class="col-md-4">
            <div class="card p-3 text-center mb-4">
                <?php if ($_smarty_tpl->getValue('profesional')->foto_perfil) {?>
                    <img src="Public/uploads/docs/<?php echo $_smarty_tpl->getValue('profesional')->foto_perfil;?>
"
                         class="rounded-circle mb-3 mx-auto"
                         style="width:140px; height:140px; object-fit:cover;"
                         alt="<?php echo $_smarty_tpl->getValue('profesional')->nombre;?>
">
                <?php } else { ?>
                    <div class="rounded-circle bg-secondary text-white mx-auto mb-3 d-flex align-items-center justify-content-center"
                         style="width:140px; height:140px; font-size:48px;">
                        <?php echo mb_strtoupper((string) substr((string) $_smarty_tpl->getValue('profesional')->nombre, (int) 0, (int) 1) ?? '', 'UTF-8');?>

                    </div>
                <?php }?>
                <h4><?php echo $_smarty_tpl->getValue('profesional')->nombre;?>
 <?php echo $_smarty_tpl->getValue('profesional')->apellido;?>
</h4>
                <?php if ($_smarty_tpl->getValue('profesional')->rubro) {?>
                    <span class="badge bg-secondary mb-2"><?php echo $_smarty_tpl->getValue('profesional')->rubro;?>
</span>
                <?php }?>
<div class="mb-3">
    <?php if ($_smarty_tpl->getValue('profesional')->cantidad_resenas > 0) {?>
        <span class="text-warning fs-5">★</span>
        <div class="text-muted small"><?php echo sprintf("%.1f",$_smarty_tpl->getValue('profesional')->promedio_puntuacion);?>
 de 5 (<?php echo $_smarty_tpl->getValue('profesional')->cantidad_resenas;?>
 reseñas)</div>
    <?php } else { ?>
        <div class="text-muted small">Sin reseñas todavía</div>
    <?php }?>
</div>

                <!-- Contacto -->
                <?php if ($_smarty_tpl->getValue('profesional')->whatsapp) {?>
                    <a href="https://wa.me/<?php echo $_smarty_tpl->getValue('profesional')->whatsapp;?>
" target="_blank"
                       class="btn btn-success w-100 mb-2">
                       💬 Contactar por WhatsApp
                    </a>
                <?php }?>
                <?php if ($_smarty_tpl->getValue('profesional')->telefono) {?>
                    <a href="tel:<?php echo $_smarty_tpl->getValue('profesional')->telefono;?>
" class="btn btn-outline-secondary w-100">
                       📞 <?php echo $_smarty_tpl->getValue('profesional')->telefono;?>

                    </a>
                <?php }?>
                <?php if (!$_smarty_tpl->getValue('profesional')->whatsapp && !$_smarty_tpl->getValue('profesional')->telefono) {?>
                    <p class="text-muted small">Este profesional no publicó datos de contacto.</p>
                <?php }?>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card p-4 mb-4">
                <h5>Sobre el servicio</h5>
                <p><?php echo (($tmp = $_smarty_tpl->getValue('profesional')->descripcion_servicio ?? null)===null||$tmp==='' ? 'Sin descripción.' ?? null : $tmp);?>
</p>
            </div>

                            <?php if ((true && (true && null !== ($_GET['exito'] ?? null)))) {?>
                    <div class="alert alert-success">✓ <?php echo $_GET['exito'];?>
</div>
                <?php }?>
                <?php if ((true && (true && null !== ($_GET['error'] ?? null)))) {?>
                    <div class="alert alert-danger">✕ <?php echo $_GET['error'];?>
</div>
                <?php }?>
            <!-- Reseñas -->
            <div class="card p-4">
                <h5 class="mb-3">Reseñas (<?php echo $_smarty_tpl->getSmarty()->getModifierCallback('count')($_smarty_tpl->getValue('resenas'));?>
)</h5>
                <?php if ($_smarty_tpl->getValue('resenas')) {?>
                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('resenas'), 'r');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('r')->value) {
$foreach0DoElse = false;
?>
                    <div class="border-bottom pb-2 mb-2">
                        <strong><?php echo $_smarty_tpl->getValue('r')->cliente_nombre;?>
 <?php echo $_smarty_tpl->getValue('r')->cliente_apellido;?>
</strong>
                        
                        <span class="text-warning ms-2"><?php echo $_smarty_tpl->getValue('r')->puntuacion;?>
 ★</span>
                        
                        <p class="mb-1"><?php echo $_smarty_tpl->getValue('r')->comentario;?>
</p>
                        <small class="text-muted"><?php echo $_smarty_tpl->getSmarty()->getModifierCallback('date_format')($_smarty_tpl->getValue('r')->creado_en,'%d/%m/%Y');?>
</small>
                    </div>
                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                <?php } else { ?>
                    <p class="text-muted">Todavía no hay reseñas para este profesional.</p>
                <?php }?>

                <!-- Formulario de reseña: solo clientes logueados que no hayan reseñado -->
                <?php if ((true && (true && null !== ($_SESSION['readyLogged'] ?? null))) && $_SESSION['rol'] == 'cliente') {?>
                    <?php if (!$_smarty_tpl->getValue('ya_reseno')) {?>
                        <?php if ($_smarty_tpl->getValue('profesional')->acepta_resenas) {?>
                        <hr>
                        <h6>Dejá tu reseña</h6>
                        <form action="dejarResena/<?php echo $_smarty_tpl->getValue('profesional')->id;?>
" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Puntuación</label>
                                <select class="form-select" name="puntuacion" required>
                                    <option value="">Elegí una puntuación</option>
                                    <option value="5">★★★★★ Excelente</option>
                                    <option value="4">★★★★ Muy bueno</option>
                                    <option value="3">★★★ Bueno</option>
                                    <option value="2">★★ Regular</option>
                                    <option value="1">★ Malo</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Comentario</label>
                                <textarea class="form-control" name="comentario" rows="3"
                                          placeholder="Contanos tu experiencia..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Enviar reseña</button>
                        </form>
                        <?php } else { ?>
                        <hr>
                        <p class="text-muted">Este profesional no está aceptando nuevas reseñas por el momento.</p>
                        <?php }?>
                    <?php } else { ?>
                        <hr>
                        <p class="text-muted">Ya dejaste tu reseña para este profesional. ¡Gracias!</p>
                    <?php }?>
                <?php } elseif (!(true && (true && null !== ($_SESSION['readyLogged'] ?? null)))) {?>
                    <hr>
                    <p class="text-muted">
                        <a href="login">Iniciá sesión</a> como cliente para dejar tu reseña.
                    </p>
                <?php }?>
            </div>
        </div>
    </div>
    <?php } else { ?>
        <p class="text-center text-muted py-5">Profesional no encontrado.</p>
    <?php }?>
</div>

<?php $_smarty_tpl->renderSubTemplate("file:Templates/Shared/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
