<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<?php 
include_once "includes/conexion.php";
include "includes/navBar2.php";

// Si el usuario selecciona una fecha desde un formulario
date_default_timezone_set('America/Mexico_City');
$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : date("Y-m-d");


// Consulta con JOIN
$sql = "SELECT p.idPago, p.monto, p.nota, p.idPedido, mp.descripcion, pe.fechaHora
        FROM pago p
        INNER JOIN pedido pe ON p.idPedido = pe.idPedido
        INNER JOIN metodopago mp on mp.idMetodoPago = p.idMetodoPago
        WHERE DATE(pe.fechaHora) = '$fecha';";

$stmt = $conn->query($sql);
?>

<div class="container mt-4">
    <form method="GET" class="mb-3">
        <label>Seleccione fecha:</label>
        <input type="date" name="fecha" value="<?php echo $fecha; ?>" required>
        <button type="submit" class="btn btn-primary">Filtrar</button>
    </form>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>idPago</th>
                <th>Monto</th>
                <th>Nota</th>
                <th>idPedido</th>
                <th>Metodo de Pago</th>
                <th>Fecha/Hora Pedido</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if ($stmt->num_rows > 0) {
            while($fila = $stmt->fetch_assoc()){
                echo "<tr>
                    <td>".$fila['idPago']."</td>
                    <td>".$fila['monto']."</td>
                    <td>".$fila['nota']."</td>
                    <td>".$fila['idPedido']."</td>
                    <td>".$fila['descripcion']."</td>
                    <td>".$fila['fechaHora']."</td>
                    <td>
                        <a href='editarPagoM.php?idPago=".$fila['idPago']."'><img src='img/editar.jpg' width=35> </a>
                        <a href='eliminarPagoM.php?idPago=".$fila['idPago']."'><img src='img/eliminar.jpg' width=35></a>
                        <a href='altaFacturaM.php?idPago=".$fila['idPago']."'><img src='img/factura.jpg' width=35> </a>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='7' class='text-center'>No hay pagos en la fecha seleccionada</td></tr>";
        }
        ?>
        </tbody>
    </table>

    <button type="button" class="btn btn-success" onclick="window.location.href='consultaFacturaM.php'">Ver Facturas</button>
</div>

<?php include "includes/footer.php"; ?>
</body>
</html>