<div class="container mt-4">
    <h5>Editar servicio</h5>
    <form action="editServicio/{$servicio->id}" method="POST">

        <div class="mb-3">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" class="form-control" id="titulo" name="titulo"
                   value="{$servicio->titulo}" required>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion" rows="3">{$servicio->descripcion}</textarea>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="categoria" class="form-label">Categoría</label>
                <input type="text" class="form-control" id="categoria" name="categoria"
                       value="{$servicio->categoria}"
                       list="categorias-edit-list">
                <datalist id="categorias-edit-list">
                    {foreach $usuarios as $u}
                    {/foreach}
                    <option value="Hogar">
                    <option value="Tecnología">
                    <option value="Salud">
                    <option value="Educación">
                </datalist>
            </div>
            <div class="col-md-3">
                <label for="precio" class="form-label">Precio (AR$)</label>
                <input type="number" step="0.01" class="form-control" id="precio" name="precio"
                       value="{$servicio->precio}">
            </div>
            <div class="col-md-3">
                <label for="estado" class="form-label">Estado</label>
                <select class="form-select" id="estado" name="estado">
                    <option value="activo"  {if $servicio->estado == 'activo'} selected{/if}>Activo</option>
                    <option value="pausado" {if $servicio->estado == 'pausado'}selected{/if}>Pausado</option>
                </select>
            </div>
        </div>

        <button class="btn btn-primary" type="submit">Guardar cambios</button>
        <a href="serviciosHome" class="btn btn-outline-secondary ms-2">Cancelar</a>
    </form>
</div>
