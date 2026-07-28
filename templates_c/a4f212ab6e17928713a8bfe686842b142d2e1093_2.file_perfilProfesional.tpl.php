<?php
/* Smarty version 5.8.0, created on 2026-07-15 16:02:35
  from 'file:./Templates/Cliente/perfilProfesional.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a5792fb59fb66_59824066',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a4f212ab6e17928713a8bfe686842b142d2e1093' => 
    array (
      0 => './Templates/Cliente/perfilProfesional.tpl',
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
function content_6a5792fb59fb66_59824066 (\Smarty\Template $_smarty_tpl) {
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
                    <img src="<?php echo htmlspecialchars((string) ((defined('BASE_URL') ? constant('BASE_URL') : null)), ENT_QUOTES, 'UTF-8');?>
Public/uploads/docs/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->foto_perfil), ENT_QUOTES, 'UTF-8');?>
"
                         class="rounded-circle mb-3 mx-auto"
                         style="width:140px; height:140px; object-fit:cover;"
                         alt="<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->nombre), ENT_QUOTES, 'UTF-8');?>
">
                <?php } else { ?>
                    <div class="rounded-circle bg-secondary text-white mx-auto mb-3 d-flex align-items-center justify-content-center"
                         style="width:140px; height:140px; font-size:48px;">
                        <?php echo htmlspecialchars((string) (mb_strtoupper((string) substr((string) $_smarty_tpl->getValue('profesional')->nombre, (int) 0, (int) 1) ?? '', 'UTF-8')), ENT_QUOTES, 'UTF-8');?>

                    </div>
                <?php }?>
                <h4><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->nombre), ENT_QUOTES, 'UTF-8');?>
 <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->apellido), ENT_QUOTES, 'UTF-8');?>
</h4>
<div class="mb-3">
    <?php if ($_smarty_tpl->getValue('profesional')->cantidad_resenas > 0) {?>
        <span class="text-warning fs-5">★</span>
        <div class="text-muted small"><?php echo htmlspecialchars((string) (sprintf("%.1f",$_smarty_tpl->getValue('profesional')->promedio_puntuacion)), ENT_QUOTES, 'UTF-8');?>
 de 5 (<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->cantidad_resenas), ENT_QUOTES, 'UTF-8');?>
 reseñas)</div>
    <?php } else { ?>
        <div class="text-muted small">Sin reseñas todavía</div>
    <?php }?>
</div>

                <!-- Contacto -->
                <?php if ($_smarty_tpl->getValue('profesional')->whatsapp) {?>
                    <a href="https://wa.me/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->whatsapp), ENT_QUOTES, 'UTF-8');?>
" target="_blank"
                       class="btn btn-success w-100 mb-2">
                       💬 Contactar por WhatsApp
                    </a>
                <?php }?>
                <?php if ($_smarty_tpl->getValue('profesional')->telefono) {?>
                    <a href="tel:<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->telefono), ENT_QUOTES, 'UTF-8');?>
" class="btn btn-outline-secondary w-100">
                       📞 <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->telefono), ENT_QUOTES, 'UTF-8');?>

                    </a>
                <?php }?>
                <?php if (!$_smarty_tpl->getValue('profesional')->whatsapp && !$_smarty_tpl->getValue('profesional')->telefono) {?>
                    <p class="text-muted small">Este profesional no publicó datos de contacto.</p>
                <?php }?>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card p-4 mb-4">
                <h5 class="mb-3">Servicios que ofrece</h5>
                <?php if ($_smarty_tpl->getValue('servicios')) {?>
                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('servicios'), 's');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('s')->value) {
$foreach0DoElse = false;
?>
                    <div class="border-bottom pb-3 mb-3">
                        <span class="badge bg-secondary mb-1"><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->categoria), ENT_QUOTES, 'UTF-8');?>
</span>
                        <h6 class="mb-1"><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->titulo), ENT_QUOTES, 'UTF-8');?>
</h6>
                        <p class="text-muted mb-1"><?php echo htmlspecialchars((string) ((($tmp = $_smarty_tpl->getValue('s')->descripcion ?? null)===null||$tmp==='' ? 'Sin descripción.' ?? null : $tmp)), ENT_QUOTES, 'UTF-8');?>
</p>
                        <?php if ($_smarty_tpl->getValue('s')->precio) {?>
                            <strong>$<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->precio), ENT_QUOTES, 'UTF-8');?>
</strong>
                        <?php }?>
                    </div>
                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                <?php } else { ?>
                    <p class="text-muted mb-0">Este profesional todavía no tiene servicios publicados.</p>
                <?php }?>
            </div>

                            <?php if ((true && (true && null !== ($_GET['exito'] ?? null)))) {?>
                    <div class="alert alert-success">✓ <?php echo htmlspecialchars((string) ($_GET['exito']), ENT_QUOTES, 'UTF-8');?>
</div>
                <?php }?>
                <?php if ((true && (true && null !== ($_GET['error'] ?? null)))) {?>
                    <div class="alert alert-danger">✕ <?php echo htmlspecialchars((string) ($_GET['error']), ENT_QUOTES, 'UTF-8');?>
</div>
                <?php }?>
            <!-- Reseñas -->
            <div class="card p-4">
                <h5 class="mb-3">Reseñas (<?php echo htmlspecialchars((string) ($_smarty_tpl->getSmarty()->getModifierCallback('count')($_smarty_tpl->getValue('resenas'))), ENT_QUOTES, 'UTF-8');?>
)</h5>
                <?php if ($_smarty_tpl->getValue('resenas')) {?>
                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('resenas'), 'r');
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('r')->value) {
$foreach1DoElse = false;
?>
                    <div class="border-bottom pb-2 mb-2">
                        <strong><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('r')->cliente_nombre), ENT_QUOTES, 'UTF-8');?>
 <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('r')->cliente_apellido), ENT_QUOTES, 'UTF-8');?>
</strong>
                        
                        <span class="text-warning ms-2"><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('r')->puntuacion), ENT_QUOTES, 'UTF-8');?>
 ★</span>
                        
                        <p class="mb-1"><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('r')->comentario), ENT_QUOTES, 'UTF-8');?>
</p>
                        <small class="text-muted"><?php echo htmlspecialchars((string) ($_smarty_tpl->getSmarty()->getModifierCallback('date_format')($_smarty_tpl->getValue('r')->creado_en,'%d/%m/%Y')), ENT_QUOTES, 'UTF-8');?>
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
                        <form action="dejarResena/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->id), ENT_QUOTES, 'UTF-8');?>
" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) ($_SESSION['csrf_token']), ENT_QUOTES, 'UTF-8');?>
">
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
