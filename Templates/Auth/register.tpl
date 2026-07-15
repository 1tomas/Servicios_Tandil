{include file="Templates/Shared/header.tpl"}

<div class="container">
    <h1>{$titulo}</h1>
    <form method="POST" action="registerVerify" class="register" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre"
                       value="{$datos.nombre}" placeholder="Ingresá tu nombre" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="apellido" class="form-label">Apellido</label>
                <input type="text" class="form-control" id="apellido" name="apellido"
                       value="{$datos.apellido}" placeholder="Ingresá tu apellido" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="dni" class="form-label">DNI</label>
                <input type="text" class="form-control" id="dni" name="dni"
                       value="{$datos.dni}" placeholder="Sin puntos ni espacios" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="telefono" class="form-label">Teléfono celular</label>
                <input type="tel" class="form-control" id="telefono" name="telefono"
                       value="{$datos.telefono}" placeholder="Ej: 2494123456" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Correo electrónico</label>
                <input type="email" class="form-control" id="email" name="email"
                       value="{$datos.email}" aria-describedby="emailHelp" placeholder="Ingresá tu e-mail" required>
                <div id="emailHelp" class="form-text">Tus datos están a salvo.</div>
            </div>
            <div class="col-md-6 mb-3">
                <label for="rol" class="form-label">Tipo de cuenta</label>
                <select class="form-select" id="rol" name="rol">
                    <option value="cliente" {if $datos.rol == "cliente"}selected{/if}>Cliente</option>
                    <option value="prestador" {if $datos.rol == "prestador"}selected{/if}>Prestador de servicios</option>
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
    {if $error != ""}
        <h3 class="alert alert-danger mt-3">{$error}</h3>
    {/if}
</div>

{include file="Templates/Shared/footer.tpl"}
