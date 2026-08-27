<table border="1" cellpadding="10" cellspacing="0" style="margin:auto; margin-top:20px; background:white;">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Descripción</th>
        <th>Precio</th>
        <th>Stock</th>
        <th>Acciones</th>
    </tr>

    <?php while ($fila = mysqli_fetch_assoc($productos)): ?>
    <tr>
        <td><?php echo $fila['PRODUCTO_ID']; ?></td>
        <td><?php echo $fila['NOMBRE_PROD']; ?></td>
        <td><?php echo $fila['DESCRIPCION']; ?></td>
        <td><?php echo $fila['PRECIO']; ?></td>
        <td><?php echo $fila['STOCK']; ?></td>
        <td>
            <form method="post" action="index.php" style="display:inline;">
                <input type="hidden" name="id" value="<?php echo $fila['PRODUCTO_ID']; ?>">
                <button type="submit" name="accion" value="seleccionar">Editar</button>
            </form>

            <form method="post" action="index.php" style="display:inline;">
                <input type="hidden" name="id" value="<?php echo $fila['PRODUCTO_ID']; ?>">
                <button type="submit" name="accion" value="eliminar">Eliminar</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>