<?php
/* Smarty version 5.8.0, created on 2026-06-18 00:59:57
  from 'file:Templates/navbar.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a3326edb9b845_47561086',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '4589fc2d655d82239ad16ada5f615e0ce9df4ecd' => 
    array (
      0 => 'Templates/navbar.tpl',
      1 => 1781737195,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6a3326edb9b845_47561086 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates';
?><nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="home">AppServicios</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="home">Panel</a></li>
                <li class="nav-item"><a class="nav-link" href="usuariosHome">Usuarios</a></li>
                <li class="nav-item"><a class="nav-link" href="serviciosHome">Servicios</a></li>
                <li class="nav-item"><a class="nav-link" href="categoriasHome">Categorías</a></li>

            </ul>

            <?php if (!(true && (true && null !== ($_SESSION['readyLogged'] ?? null)))) {?>
                <div class="d-flex align-items-center">
                    <span class="badge bg-warning text-dark me-2">¡Iniciá sesión para operar!</span>
                    <a href="login" class="btn btn-outline-light btn-sm">Iniciar sesión</a>
                </div>
            <?php } else { ?>
                <span class="text-light me-3 small">
                    <?php echo $_SESSION['nombre'];?>
 &middot;
                    <span class="badge bg-secondary"><?php echo $_SESSION['rol'];?>
</span>
                </span>
                <a href="logout" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
            <?php }?>
        </div>
    </div>
</nav>
<?php }
}
