<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Corte de Caja Diario</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        @media print {
            body {
                width: 80mm;
                margin: 0;
                padding: 0;
                font-family: monospace;
                font-size: 12px;
            }
            .no-print {
                display: none;
            }
            .ticket {
                width: 80mm;
                margin: 0;
                padding: 5mm;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                font-size: 11px;
            }
            th, td {
                padding: 4px 2px;
                text-align: right;
            }
            th:first-child, td:first-child {
                text-align: left;
            }
            .text-center {
                text-align: center !important;
            }
            h2 {
                font-size: 16px;
                text-align: center;
                margin: 5mm 0;
            }
            hr {
                margin: 3mm 0;
                border: none;
                border-top: 1px dashed #000;
            }
            .footer {
                text-align: center;
                font-size: 10px;
                margin-top: 5mm;
            }
        }
        
        .ticket {
            max-width: 80mm;
            margin: 0 auto;
            font-family: monospace;
        }
    </style>
</head>
<body>
<?php
include("includes/navBar2.php");
include("includes/conexion.php");

// Zona horaria y fecha actual
date_default_timezone_set('America/Mexico_City');
$hoy = date("Y-m-d");

// Fechas de inicio y fin; por defecto el día de hoy
$fechaInicio = $_GET['fecha_inicio'] ?? $hoy;
$fechaFin    = $_GET['fecha_fin'] ?? $hoy;

// Normalizar rango (si viene invertido, intercambiar)
if ($fechaFin < $fechaInicio) {
    $tmp = $fechaInicio;
    $fechaInicio = $fechaFin;
    $fechaFin = $tmp;
}

// Texto de rango para encabezado
$rangoTexto = ($fechaInicio === $fechaFin)
    ? date("d/m/Y", strtotime($fechaInicio))
    : "del " . date("d/m/Y", strtotime($fechaInicio)) . " al " . date("d/m/Y", strtotime($fechaFin));

// Consultar pagos del rango seleccionado
$sql = "SELECT ped.idPedido, p.idPago, p.monto, p.nota, m.descripcion AS metodo, ped.fechaHora
        FROM pago p
        INNER JOIN metodopago m ON p.idMetodoPago = m.idMetodoPago
        INNER JOIN pedido ped ON p.idPedido = ped.idPedido
        WHERE DATE(ped.fechaHora) BETWEEN ? AND ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $fechaInicio, $fechaFin);
$stmt->execute();
$result = $stmt->get_result();

// Variables para totales
$totalDia = 0;
$totalEfectivo = 0;
$totalTarjeta = 0;
?>
<div class="container mt-4">
    <h2>Corte de Caja - <?php echo $rangoTexto; ?></h2>

    <!-- Selector de rango de fechas -->
    <form method="GET" class="mb-3 row g-2 align-items-end">
        <div class="col-auto">
            <label for="fecha_inicio" class="form-label">Desde:</label>
            <input type="date" id="fecha_inicio" name="fecha_inicio" value="<?php echo $fechaInicio; ?>" class="form-control">
        </div>
        <div class="col-auto">
            <label for="fecha_fin" class="form-label">Hasta:</label>
            <input type="date" id="fecha_fin" name="fecha_fin" value="<?php echo $fechaFin; ?>" class="form-control">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Ver Corte</button>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID Pedido</th>
                <th>Notas</th>
                <th>Método de Pago</th>
                <th>Fecha</th>
                <th>Monto</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        if ($result->num_rows > 0) {
            while($fila = $result->fetch_assoc()){ 
                $totalDia += $fila['monto'];
                if($fila['metodo'] === "Efectivo"){
                    $totalEfectivo += $fila['monto'];
                } elseif($fila['metodo'] === "Tarjeta"){
                    $totalTarjeta += $fila['monto'];
                }
        ?>
            <tr>
                <td><?php echo $fila['idPedido']; ?></td>
                <td><?php echo $fila['nota']; ?></td>
                <td><?php echo $fila['metodo']; ?></td>
                <td><?php echo date("d/m/Y", strtotime($fila['fechaHora'])); ?> </td>
                <td>$<?php echo number_format($fila['monto'],2); ?></td>
            </tr>
        <?php 
            }
        } else {
            echo "<tr><td colspan='5'>No hay pagos registrados para esta fecha.</td></tr>";
        }
        ?>
        </tbody>
        <tfoot>
            <tr>
                <th class="text-center" colspan="4">TOTAL EFECTIVO</th>
                <th >$<?php echo number_format($totalEfectivo,2); ?></th>
            </tr>
            <tr>
                <th class="text-center" colspan="4">TOTAL TARJETA</th>
                <th>$<?php echo number_format($totalTarjeta,2); ?></th>
            </tr>
            <tr>
                <th  class="text-center" colspan="4">TOTAL DEL PERIODO</th>
                <th>$<?php echo number_format($totalDia,2); ?></th>
            </tr>
        </tfoot>
    </table>

    <div class="text-end">
        <a href="imprimirCorteCaja.php?fecha_inicio=<?php echo $fechaInicio; ?>&fecha_fin=<?php echo $fechaFin; ?>" target="_blank" class="btn btn-secondary">Imprimir Corte</a>
    </div>
</div>
<?php include("includes/footer.php"); ?>
</body>
</html>