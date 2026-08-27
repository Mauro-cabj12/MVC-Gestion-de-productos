<?php
function obtenerProductos($conn) {
    $sql = "SELECT * FROM productos ORDER BY PRODUCTO_ID ASC";
    return mysqli_query($conn, $sql);
}

function obtenerProductoPorId($conn, $id) {
    $sql = "SELECT * FROM productos WHERE PRODUCTO_ID=$id";
    $resultado = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($resultado);
}

function agregarProducto($conn, $nombre, $descripcion, $precio, $stock) {
    $sql = "INSERT INTO productos (NOMBRE_PROD, DESCRIPCION, PRECIO, STOCK)
            VALUES ('$nombre', '$descripcion', '$precio', '$stock')";
    return mysqli_query($conn, $sql);
}

function actualizarProducto($conn, $id, $nombre, $descripcion, $precio, $stock) {
    $sql = "UPDATE productos
            SET NOMBRE_PROD='$nombre', DESCRIPCION='$descripcion', PRECIO='$precio', STOCK='$stock'
            WHERE PRODUCTO_ID=$id";
    return mysqli_query($conn, $sql);
}

function eliminarProducto($conn, $id) {
    $sql = "DELETE FROM productos WHERE PRODUCTO_ID=$id";
    return mysqli_query($conn, $sql);
}
?>