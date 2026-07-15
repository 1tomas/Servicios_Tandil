<?php
/* Smarty version 5.8.0, created on 2026-07-15 13:44:02
  from 'file:Templates/Shared/navbar.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a577282927a75_14000875',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '62f3d706e95ab9850050109b02cb531382d52d14' => 
    array (
      0 => 'Templates/Shared/navbar.tpl',
      1 => 1784126304,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6a577282927a75_14000875 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Shared';
?><nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand"
           href="<?php if ((true && (true && null !== ($_SESSION['readyLogged'] ?? null))) && $_SESSION['rol'] == 'admin') {?>home<?php } else { ?>catalogo<?php }?>">
           AppServicios
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
                aria-controls="navbarMain" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto">

                <?php if ((true && (true && null !== ($_SESSION['readyLogged'] ?? null))) && $_SESSION['rol'] == 'admin') {?>
                    <li class="nav-item"><a class="nav-link" href="home">Panel</a></li>
                    <li class="nav-item"><a class="nav-link" href="usuariosHome">Usuarios</a></li>
                    <li class="nav-item"><a class="nav-link" href="serviciosHome">Servicios</a></li>
                    <li class="nav-item"><a class="nav-link" href="categoriasHome">Administrar Rubros</a></li>

                <?php } elseif ((true && (true && null !== ($_SESSION['readyLogged'] ?? null))) && $_SESSION['rol'] == 'prestador') {?>
                    <li class="nav-item"><a class="nav-link" href="profesional/panel">Mi Panel Profesional</a></li>
                    <li class="nav-item"><a class="nav-link" href="catalogo">Ver Catálogo</a></li>

                <?php } else { ?>
                    <li class="nav-item"><a class="nav-link" href="catalogo">Ver Catálogo</a></li>
                    <?php if ((true && (true && null !== ($_SESSION['readyLogged'] ?? null)))) {?>
                        <li class="nav-item"><a class="nav-link" href="miPerfil">Mi Perfil</a></li>
                    <?php }?>
                <?php }?>

            </ul>

            <?php if (!(true && (true && null !== ($_SESSION['readyLogged'] ?? null)))) {?>
                <div class="d-flex align-items-center">
                    <span class="badge bg-warning text-dark me-2">¡Iniciá sesión para operar!</span>
                    <a href="login" class="btn btn-outline-light btn-sm me-2">Iniciar sesión</a>
                    <a href="register" class="btn btn-light btn-sm">Registrarse</a>
                </div>
            <?php } else { ?>
                <span class="text-light me-3 small">
                    <?php echo htmlspecialchars((string) ($_SESSION['nombre']), ENT_QUOTES, 'UTF-8');?>
 &middot;
                    <span class="badge bg-secondary"><?php echo htmlspecialchars((string) ($_SESSION['rol']), ENT_QUOTES, 'UTF-8');?>
</span>
                </span>
                <a href="logout" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
            <?php }?>
        </div>
    </div>
</nav>
<?php }
}
