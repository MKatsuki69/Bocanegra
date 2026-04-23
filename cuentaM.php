<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuenta</title>
</head>
<body>
<?php
include("includes/navBar.php");
include("includes/conexion.php");

$idPedido = isset($_GET['idPedido']) ? $_GET['idPedido'] : null;

if ($idPedido) {
    // Datos del pedido
    $stmt = $conn->prepare("SELECT * FROM pedido WHERE idPedido = ?");
    $stmt->bind_param("i", $idPedido);
    $stmt->execute();
    $pedido = $stmt->get_result()->fetch_assoc();

    if ($pedido) {
        echo "<div class='container'>
                <h3>Cuenta del Pedido #$idPedido</h3>
                <p><strong>Nombre del Cliente:</strong> " . htmlspecialchars($pedido['nombre']) . "</p>
                <p><strong>Fecha y Hora:</strong> " . htmlspecialchars($pedido['fechaHora']) . "</p>
              </div>";
    }

    // Detalles del pedido
    $stmt = $conn->prepare("SELECT dp.cantidad, dp.subtotal, p.nombre AS nombreProducto
                            FROM detallePedido dp
                            INNER JOIN producto p ON dp.idProducto = p.idProducto
                            WHERE dp.idPedido = ?");
    $stmt->bind_param("i", $idPedido);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<div class='container'>
                <h4>Detalles del Pedido:</h4>
                <table class='table table-striped-columns'>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                    </tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . htmlspecialchars($row['nombreProducto']) . "</td>
                    <td>" . htmlspecialchars($row['cantidad']) . "</td>
                    <td>$" . number_format($row['subtotal'], 2) . "</td>
                  </tr>";
        }
        echo "</table>";

        // Total
        $stmt = $conn->prepare("SELECT SUM(subtotal) as Total FROM detallePedido WHERE idPedido = ?");
        $stmt->bind_param("i", $idPedido);
        $stmt->execute();
        $fila = $stmt->get_result()->fetch_assoc();
        $total = $fila['Total'];

        echo "<h4 class='text-end'>Total a Pagar: $" . number_format($total, 2) . "</h4></div>";
    }
}
?>

<div class="container mb-3">
    <form action="cuentaM.php" method="post">
        <input type="hidden" name="idPedido" value="<?php echo htmlspecialchars($idPedido); ?>">
        <input type="hidden" name="total" value="<?php echo $total; ?>">

        <div class="row justify-content-between">
            <div class="col-6">
                <label for="nota" class="form-label">Nota</label>
                <input type="text" name="nota" class="form-control" placeholder="Agregar una nota (opcional)">

                <div class="mb-3">
                    <label for="metodoPago" class="form-label">Método de Pago</label>
                    <select class="form-select form-select-lg mb-3" name="metodoPago" required>
                        <?php
                        $sql = "SELECT idMetodoPago, descripcion FROM metodoPago";
                        $result = $conn->query($sql);
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo '<option value="'.$row['idMetodoPago'].'">'.$row['descripcion'].'</option>';
                            }
                        } else {
                            echo '<option value="" disabled>No hay métodos de pago disponibles</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="col-3 mt-4">
                <div class="mb-5">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="check" value="1" id="checkDefault">
                        <label class="form-check-label" for="checkDefault">Quiero agregar Datos de Facturación</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Pagar</button>
            </div>
        </div>
    </form>
</div>

<?php
include("includes/footer.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $idPedido = $_POST['idPedido'];
    $total = (float)$_POST['total'];
    $nota = $_POST['nota'];
    $metodoPago = $_POST['metodoPago'];
    $check = isset($_POST['check']);

    $stmt = $conn->prepare("INSERT INTO pago (monto, nota, idPedido, idMetodoPago) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("dsii", $total, $nota, $idPedido, $metodoPago);

    if ($stmt->execute()) {
        $idPago = $conn->insert_id; // Recuperar el idPago generado

        // Actualizar estado del pedido
        $stmt = $conn->prepare("UPDATE pedido SET estado = 'Pagado' WHERE idPedido = ?");
        $stmt->bind_param("i", $idPedido);
        $stmt->execute();

        if($check){
            echo "<script>alert('Redirigiendo a Datos de Facturación');window.location.assign('altaFacturaM.php?idPago=$idPago');</script>";
        } else {
            echo "<script>alert('Pago generado de forma satisfactoria');window.location.assign('consultaPedidoM.php');</script>";
        }
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>    
</body>
</html>
<?php
