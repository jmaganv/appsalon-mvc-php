<div class="campo">
    <label for="nombre">Nombre</label>
    <input 
    type="text"
    id="nombre"
    name="nombre"
    placeholder="Ingrese nombre"
    value="<?php echo $servicio->nombre; ?>"
    >
</div>
<div class="campo">
    <label for="precio">Precio</label>
    <input 
    type="number"
    id="precio"
    name="precio"
    placeholder="Ingrese precio"
    value="<?php echo $servicio->precio; ?>"
    >
</div>