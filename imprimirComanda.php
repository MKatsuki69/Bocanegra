<?php
include("includes/conexion.php");
$idPedido = $_GET['idPedido'];

// Obtener datos del pedido (hora y mesa)
$sql = "SELECT ped.fechaHora, ped.idMesa, m.numero AS numeroMesa
        FROM pedido ped
        INNER JOIN mesa m ON ped.idMesa = m.idMesa
        WHERE ped.idPedido = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $idPedido);
$stmt->execute();
$pedido = $stmt->get_result()->fetch_assoc();

// Obtener detalles del pedido
$sql = "SELECT p.nombre, dP.cantidad, dP.nota, dP.precioUnitario, dP.subtotal
        FROM detallepedido dP
        INNER JOIN producto p ON dP.idProducto = p.idProducto
        WHERE dP.idPedido = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $idPedido);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Comanda #<?php echo $idPedido; ?></title>
</head>
<body onload="window.print()">
    <h2>Comanda Pedido #<?php echo $idPedido; ?></h2>
    <p><strong>Hora:</strong> <?php echo date("H:i:s", strtotime($pedido['fechaHora'])); ?></p>
    <p><strong>Mesa:</strong> 
        <?php 
        // Si la mesa es 0 → mostrar "Para llevar"
        echo ($pedido['numeroMesa'] == 0) ? "Para llevar" : $pedido['numeroMesa']; 
        ?>
    </p>

    <table border="1" cellspacing="0" cellpadding="5">
        <?php while($fila = $result->fetch_assoc()){ 
            $total += $fila['subtotal']; ?>
            <tr>
               <td colspan = "5" ><i><?php echo $fila['nombre']; ?></i>
               <strong> <?php echo $fila['cantidad']; ?> </strong>
               <br> <?php echo $fila['nota']; ?>
                <br> Precio Unitario $<?php echo number_format($fila['precioUnitario'],2); ?>
                 Subtotal $<?php echo number_format($fila['subtotal'],2); ?> </td>
            </tr>
        <?php } ?>
        <tr>
            <td colspan="4"><strong>Total</strong></td>
            <td>$<?php echo number_format($total,2); ?></td>
        </tr>
    </table>
    <p class="text-center">¡Gracias por su visita!
    <br>¡Vuelva pronto!
    <br>
    </p>
    <div style="text-align: center;">
        <img src="img/BocaLog.jpg" alt="Logo Boca Negra" width="100px">
    </div>
</body>
</html>