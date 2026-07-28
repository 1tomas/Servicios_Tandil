<?php
/* Smarty version 5.8.0, created on 2026-07-15 16:01:56
  from 'file:./Templates/Servicios/home.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a5792d4877e96_10115115',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '4091761936bdc280703957e78324d288e8b672af' => 
    array (
      0 => './Templates/Servicios/home.tpl',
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
function content_6a5792d4877e96_10115115 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Servicios';
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/navbar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Gestión de Servicios Publicados</h3>
        <a href="<?php echo htmlspecialchars((string) ((defined('BASE_URL') ? constant('BASE_URL') : null)), ENT_QUOTES, 'UTF-8');?>
serviciosPendientes" class="btn btn-warning fw-bold">
            Ir a Servicios Pendientes ⏳
        </a>
    </div>
    
    <p class="text-muted">Acá podés auditar y eliminar los servicios que ya están en el catálogo. Para aprobar las nuevas propuestas de los prestadores, usá la Bandeja de Pendientes.</p>

    <div class="card p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Prestador</th>
                        <th>Servicio</th>
                        <th>Categoría</th>
                        <th>Precio base</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($_smarty_tpl->getValue('servicios')) {?>
                        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('servicios'), 's');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('s')->value) {
$foreach0DoElse = false;
?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->nombre), ENT_QUOTES, 'UTF-8');?>
 <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->apellido), ENT_QUOTES, 'UTF-8');?>
</strong></td>
                            <td>
                                <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->titulo), ENT_QUOTES, 'UTF-8');?>
<br>
                                <small class="text-muted"><?php echo htmlspecialchars((string) ($_smarty_tpl->getSmarty()->getModifierCallback('truncate')($_smarty_tpl->getValue('s')->descripcion,60)), ENT_QUOTES, 'UTF-8');?>
</small>
                            </td>
                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->categoria), ENT_QUOTES, 'UTF-8');?>
</span></td>
                            <td>$<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->precio), ENT_QUOTES, 'UTF-8');?>
</td>
                            <td>
                                <?php if ($_smarty_tpl->getValue('s')->estado == 'aprobado') {?>
                                    <span class="badge bg-success">Aprobado</span>
                                <?php } else { ?>
                                    <span class="badge bg-warning text-dark"><?php echo htmlspecialchars((string) ($_smarty_tpl->getSmarty()->getModifierCallback('capitalize')($_smarty_tpl->getValue('s')->estado)), ENT_QUOTES, 'UTF-8');?>
</span>
                                <?php }?>
                            </td>
                            <td class="text-center">
                                <form action="deleteServicio/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->id), ENT_QUOTES, 'UTF-8');?>
" method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Estás seguro de que querés dar de baja este servicio de forma permanente?')">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) ($_SESSION['csrf_token']), ENT_QUOTES, 'UTF-8');?>
">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">🗑️ Eliminar</button>
                                </form>
                            </td>
                        </tr>
                        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No hay servicios publicados en el sistema.</td>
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
