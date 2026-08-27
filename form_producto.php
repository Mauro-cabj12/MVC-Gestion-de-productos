<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Productos MVC</title>
<style>
    body {
        font-family: "Segoe UI", Arial;
        background-color: #f5f6fa;
        margin: 30px;
    }
    form {
        background: white;
        padding: 20px;
        width: 400px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        margin: auto;
    }
    input[type=text], input[type=number] {
        width: 100%;
        padding: 8px;
        margin-bottom: 8px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    button {
        background-color: #1e3799;
        color: white;
        padding: 8px 12px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
</style>
</head>
<body>

<h1 style="text-align:center;color:#1e3799;">Gestión de Productos (MVC)</h1>

<form method="post" action="index.php">
    <input type="hidden" name="id" value="<?php echo $producto_editar ? $producto_editar['PRODUCTO_ID'] : ''; ?>">

    <label>Nombre:</label>
    <input type="text" name="nombre" required value="<?php echo $producto_editar ? $producto_editar['NOMBRE_PROD'] : ''; ?>">

    <label>Descripción:</label>
    <input type="text" name="descripcion" required value="<?php echo $producto_editar ? $producto_editar['DESCRIPCION'] : ''; ?>">

    <label>Precio:</label>
    <input type="number" name="precio" required value="<?php echo $producto_editar ? $producto_editar['PRECIO'] : ''; ?>">

    <label>Stock:</label>
    <input type="number" name="stock" required value="<?php echo $producto_editar ? $producto_editar['STOCK'] : ''; ?>">

    <br><br>

    <?php if ($producto_editar): ?>
        <button type="submit" name="accion" value="editar">Guardar Cambios</button>
    <?php else: ?>
        <button type="submit" name="accion" value="agregar">Agregar Producto</button>
    <?php endif; ?>
</form>