<nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand"
           href="{if isset($smarty.session.readyLogged) && $smarty.session.rol == 'admin'}home{else}catalogo{/if}">
           AppServicios
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
                aria-controls="navbarMain" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto">

                {if isset($smarty.session.readyLogged) && $smarty.session.rol == 'admin'}
                    <li class="nav-item"><a class="nav-link" href="home">Panel</a></li>
                    <li class="nav-item"><a class="nav-link" href="usuariosHome">Usuarios</a></li>
                    <li class="nav-item"><a class="nav-link" href="serviciosHome">Servicios</a></li>
                    <li class="nav-item"><a class="nav-link" href="categoriasHome">Administrar Rubros</a></li>

                {elseif isset($smarty.session.readyLogged) && $smarty.session.rol == 'prestador'}
                    <li class="nav-item"><a class="nav-link" href="profesional/panel">Mi Panel Profesional</a></li>
                    <li class="nav-item"><a class="nav-link" href="catalogo">Ver Catálogo</a></li>

                {else}
                    <li class="nav-item"><a class="nav-link" href="catalogo">Ver Catálogo</a></li>
                    {if isset($smarty.session.readyLogged)}
                        <li class="nav-item"><a class="nav-link" href="miPerfil">Mi Perfil</a></li>
                    {/if}
                {/if}

            </ul>

            {if !isset($smarty.session.readyLogged)}
                <div class="d-flex align-items-center">
                    <span class="badge bg-warning text-dark me-2">¡Iniciá sesión para operar!</span>
                    <a href="login" class="btn btn-outline-light btn-sm me-2">Iniciar sesión</a>
                    <a href="register" class="btn btn-light btn-sm">Registrarse</a>
                </div>
            {else}
                <span class="text-light me-3 small">
                    {$smarty.session.nombre} &middot;
                    <span class="badge bg-secondary">{$smarty.session.rol}</span>
                </span>
                <a href="logout" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
            {/if}
        </div>
    </div>
</nav>
