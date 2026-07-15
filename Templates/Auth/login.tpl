{include file="Templates/Shared/header.tpl"}

<div class="container">
    <h1>{$titulo}</h1>
    <form method="POST" action="loginVerify" class="login">
    <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">
        <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <input type="email" class="form-control" id="email" name="email"
                   aria-describedby="emailHelp" placeholder="Ingresá tu e-mail" required>
            <div id="emailHelp" class="form-text">Tus datos están a salvo.</div>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" class="form-control" id="password" name="password"
                   placeholder="Ingresá tu contraseña" required>
        </div>
        <button type="submit" class="btn btn-primary">Iniciar sesión</button>

        <a href="register" class="d-block mt-3">¿No estás registrado?</a>
        {if $error != ""}
            <h3 class="alert alert-danger mt-3">{$error}</h3>
        {/if}
    </form>
</div>

{include file="Templates/Shared/footer.tpl"}
