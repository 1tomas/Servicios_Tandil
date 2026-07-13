<nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="home">AppServicios</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="home">Panel</a></li>
                <li class="nav-item"><a class="nav-link" href="usuariosHome">Usuarios</a></li>
                <li class="nav-item"><a class="nav-link" href="serviciosHome">Servicios</a></li>
                <li class="nav-item"><a class="nav-link" href="categoriasHome">Categorías</a></li>

            </ul>

            {if !isset($smarty.session.readyLogged)}
                <div class="d-flex align-items-center">
                    <span class="badge bg-warning text-dark me-2">¡Iniciá sesión para operar!</span>
                    <a href="login" class="btn btn-outline-light btn-sm">Iniciar sesión</a>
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
