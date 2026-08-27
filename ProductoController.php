<?php
require_once("config/conexion.php");
require_once("models/ProductoModel.php");

$accion = isset($_POST['accion']) ? $_POST['accion'] : '';

if ($accion == 'agregar') {
    agregarProducto($conn, $_POST['nombre'], $_POST['descripcion'], $_POST['precio'], $_POST['stock']);
}

if ($accion == 'editar') {
    actualizarProducto($conn, $_POST['id'], $_POST['nombre'], $_POST['descripcion'], $_POST['precio'], $_POST['stock']);
}

if ($accion == 'eliminar') {
    eliminarProducto($conn, $_POST['id']);
}

$producto_editar = null;
if ($accion == 'seleccionar') {
    $producto_editar = obtenerProductoPorId($conn, $_POST['id']);
}

$productos = obtenerProductos($conn);

require("views/form_producto.php");
require("views/lista_productos.php");
?>