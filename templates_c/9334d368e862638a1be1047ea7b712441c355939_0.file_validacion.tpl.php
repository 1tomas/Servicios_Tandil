<?php
/* Smarty version 5.8.0, created on 2026-07-11 18:00:05
  from 'file:./Templates/Admin/validacion.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a526885951083_44447036',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '9334d368e862638a1be1047ea7b712441c355939' => 
    array (
      0 => './Templates/Admin/validacion.tpl',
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
function content_6a526885951083_44447036 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Admin';
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/navbar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="container">
    <a href="home" class="btn btn-outline-secondary btn-sm mb-3">← Volver al panel</a>

    <?php if ($_smarty_tpl->getValue('profesional')) {?>
    <div class="card p-4 mb-4">
        <h4><?php echo $_smarty_tpl->getValue('profesional')->nombre;?>
 <?php echo $_smarty_tpl->getValue('profesional')->apellido;?>
</h4>
        <p class="text-muted mb-1">DNI: <code><?php echo $_smarty_tpl->getValue('profesional')->dni;?>
</code> &middot; Email: <?php echo $_smarty_tpl->getValue('profesional')->email;?>
</p>
        <span class="badge <?php if ($_smarty_tpl->getValue('profesional')->documento_validado) {?>bg-success<?php } else { ?>bg-warning text-dark<?php }?>">
            <?php if ($_smarty_tpl->getValue('profesional')->documento_validado) {?>Validado<?php } else { ?>Pendiente<?php }?>
        </span>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card p-3 h-100">
                <h6>DNI — Frente</h6>
                <?php if ($_smarty_tpl->getValue('profesional')->ruta_foto_dni_frente) {?>
                    <img src="Public/uploads/docs/<?php echo $_smarty_tpl->getValue('profesional')->ruta_foto_dni_frente;?>
"
                         class="img-fluid rounded" alt="DNI frente">
                <?php } else { ?>
                    <p class="text-muted">No subido.</p>
                <?php }?>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card p-3 h-100">
                <h6>DNI — Dorso</h6>
                <?php if ($_smarty_tpl->getValue('profesional')->ruta_foto_dni_dorso) {?>
                    <img src="Public/uploads/docs/<?php echo $_smarty_tpl->getValue('profesional')->ruta_foto_dni_dorso;?>
"
                         class="img-fluid rounded" alt="DNI dorso">
                <?php } else { ?>
                    <p class="text-muted">No subido.</p>
                <?php }?>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card p-3 h-100">
                <h6>Selfie sosteniendo el DNI</h6>
                <?php if ($_smarty_tpl->getValue('profesional')->ruta_foto_selfie) {?>
                    <img src="Public/uploads/docs/<?php echo $_smarty_tpl->getValue('profesional')->ruta_foto_selfie;?>
"
                         class="img-fluid rounded" alt="Selfie con DNI">
                <?php } else { ?>
                    <p class="text-muted">No subido.</p>
                <?php }?>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card p-3 h-100">
                <h6>Comprobante CUIT/CUIL o matrícula <small class="text-muted">(opcional)</small></h6>
                <?php if ($_smarty_tpl->getValue('profesional')->ruta_comprobante) {?>
                    <img src="Public/uploads/docs/<?php echo $_smarty_tpl->getValue('profesional')->ruta_comprobante;?>
"
                         class="img-fluid rounded" alt="Comprobante">
                <?php } else { ?>
                    <p class="text-muted">No subido.</p>
                <?php }?>
            </div>
        </div>
    </div>

    <div class="card p-3">
        <div class="btn-group">
            <a href="validarDocumento/<?php echo $_smarty_tpl->getValue('profesional')->id;?>
"
               class="btn btn-success"
               onclick="return confirm('¿Aprobar el documento de <?php echo $_smarty_tpl->getValue('profesional')->nombre;?>
? Su perfil pasará a estar visible en el catálogo.')">
               ✓ Aprobar documento
            </a>
            <a href="rechazarDocumento/<?php echo $_smarty_tpl->getValue('profesional')->id;?>
"
               class="btn btn-danger"
               onclick="return confirm('¿Rechazar el documento de <?php echo $_smarty_tpl->getValue('profesional')->nombre;?>
? Deberá volver a subir sus archivos.')">
               ✕ Rechazar
            </a>
        </div>
    </div>
    <?php } else { ?>
        <p class="text-center text-muted py-5">Profesional no encontrado.</p>
    <?php }?>
</div>

<?php $_smarty_tpl->renderSubTemplate("file:Templates/Shared/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
