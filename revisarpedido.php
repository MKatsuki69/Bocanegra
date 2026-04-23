<?php
// File: consultaDetallePedido.php (mejorada)

include("includes/conexion.php");
include("classes/DetallePedido.php");

$detallePedido = new DetallePedido($conn);

include("includes/navBar.php");
?>

<div class="container">
    <h2>Detalles de Todos los Pedidos</h2>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Pedido ID</th>
                <th>Detalle ID</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unit.</th>
                <th>Subtotal</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $sql = "SELECT dp.*, p.nombre as producto 
                    FROM detallepedido dp 
                    INNER JOIN producto p ON dp.idProducto = p.idProducto 
                    ORDER BY dp.idPedido DESC, dp.idDetallePedido";
            $stmt = $conn->query($sql);
            
            while($fila = $stmt->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $fila['idPedido']; ?></td>
                    <td><?php echo $fila['idDetallePedido']; ?></td>
                    <td><?php echo $fila['producto']; ?></td>
                    <td><?php echo $fila['cantidad']; ?></td>
                    <td>$<?php echo $fila['precioUnitario']; ?></td>
                    <td>$<?php echo $fila['subtotal']; ?></td>
                    <td>
                        <a href="verPedido.php?idPedido=<?php echo $fila['idPedido']; ?>" 
                           class="btn btn-info btn-sm">Ver Pedido</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include("includes/footer.php"); ?>