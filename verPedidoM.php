<?php
// File: verPedido.php

include("includes/conexion.php");
include("DetallesPedido.php");

$idPedido = $_GET['idPedido'] ?? null;

if (!$idPedido) {
    echo "<script>alert('Pedido no especificado');window.history.back();</script>";
    exit;
}

// Obtener información del pedido
$sqlPedido = "SELECT p.*, m.numero as mesa, e.nombreE as empleado 
              FROM pedido p 
              LEFT JOIN mesa m ON p.idMesa = m.idMesa 
              LEFT JOIN empleados e ON p.idEmpleado = e.idEmpleado 
              WHERE p.idPedido = ?";
$stmtPedido = $conn->prepare($sqlPedido);
$stmtPedido->bind_param("i", $idPedido);
$stmtPedido->execute();
$pedido = $stmtPedido->get_result()->fetch_assoc();

// Obtener detalles del pedido
$detallePedido = new DetallePedido($conn); 
$detalles = $detallePedido->obtenerPorPedido($idPedido);
$total = $detallePedido->calcularTotalPedido($idPedido);

include("includes/navBar2.php");
?>

<div class="container" action="POST">
    <div class="row">
        <div class="col-12">
            <h2>Pedido #<?php echo $idPedido; ?></h2>
            
            <div class="card mb-4">
                <div class="card-header">
                    Información del Pedido
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <strong>Cliente:</strong> <?php echo $pedido['nombre']; ?>
                        </div>
                        <div class="col-md-4">
                            <strong>Mesa:</strong> <?php echo $pedido['mesa'] ?? 'No asignada'; ?>
                        </div>
                        <div class="col-md-4">
                            <strong>Empleado:</strong> <?php echo $pedido['empleado']; ?>
                        </div>
                        <div class="col-md-4">
                            <strong>Fecha:</strong> <?php echo $pedido['fechaHora']; ?>
                        </div>
                        <div class="col-md-4">
                            <strong>Estado:</strong> 
                            <span class="badge bg-<?php 
                                switch($pedido['estado']) {
                                    case 'pendiente': echo 'warning'; break;
                                    case 'preparando': echo 'info'; break;
                                    case 'completado': echo 'success'; break;
                                    case 'cancelado': echo 'danger'; break;
                                    default: echo 'secondary';
                                }
                            ?>"><?php echo $pedido['estado']; ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Detalles del Pedido</span>
                    <a href="carritoEditarM.php?idPedido=<?php echo $idPedido; ?>" class="btn btn-primary btn-sm">
                        Modificar Pedido
                    </a>
                </div>
                <div class="card-body">
                    <?php if ($detalles->num_rows > 0): ?>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Descripción</th>
                                    <th>Cantidad</th>
                                    <th>Precio Unit.</th>
                                    <th>Subtotal</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($detalle = $detalles->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $detalle['nombreProducto']; ?></td>
                                        <td><?php echo $detalle['descripcion']; ?></td>
                                        <td><?php echo $detalle['cantidad']; ?></td>
                                        <td>$<?php echo $detalle['precioUnitario']; ?></td>
                                        <td>$<?php echo $detalle['subtotal']; ?></td>
                                        <td>
                                            <a href="borrarProductoM.php?idDetallePedido=<?php echo $detalle['idDetallePedido']; ?>&idPedido=<?php echo $idPedido; ?>" 
                                               class="btn btn-danger btn-sm" 
                                               onclick="return confirm('¿Eliminar este item?')">
                                                Eliminar
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-end"><strong>Total del Pedido:</strong></td>
                                    <td colspan="2"><strong>$<?php echo $total; ?></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                        

                    <?php else: ?>
                        <div class="alert alert-warning text-center">
                            No hay productos en este pedido.
                            <br>
                            <a href="carritoEditarM.php?idPedido=<?php echo $idPedido; ?>" class="btn btn-primary mt-2">
                                Agregar Primer Producto
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>