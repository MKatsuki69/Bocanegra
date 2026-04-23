<?php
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
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Corte de Caja Diario - Impresión</title>
    <style>
        * {
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: monospace;
            background-color: #f0f0f0;
        }
        
        @media print {
            body {
                width: 80mm;
                margin: 0;
                padding: 0;
                background-color: white;
            }
            .ticket {
                width: 80mm;
                margin: 0;
                padding: 5mm;
                page-break-after: always;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                font-size: 11px;
            }
            td {
                padding: 3px 2px;
                text-align: right;
            }
            td:first-child {
                text-align: left;
            }
            h2 {
                font-size: 14px;
                text-align: center;
                margin: 5mm 0 2mm 0;
                font-weight: bold;
            }
            p {
                text-align: center;
                font-size: 10px;
                margin: 2mm 0;
            }
            hr {
                margin: 3mm 0;
                border: none;
                border-top: 1px dashed #000;
            }
            .footer {
                text-align: center;
                font-size: 9px;
                margin-top: 3mm;
            }
            .totales-table {
                margin-top: 3mm;
            }
            .total-line {
                border-top: 2px solid #000;
                font-weight: bold;
            }
        }
        
        .ticket {
            max-width: 80mm;
            margin: 10mm auto;
            padding: 10mm;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body onload="window.print()">

<div class="ticket">
    <h2>CORTE DE CAJA</h2>
    <p><?php echo $rangoTexto; ?></p>
    <hr>

    <table>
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
                <td>#<?php echo $fila['idPedido']; ?></td>
                <td>$<?php echo number_format($fila['monto'],2); ?></td>
            </tr>
        <?php 
            }
        } else {
            echo "<tr><td colspan='2' style='text-align: center;'>No hay pagos registrados</td></tr>";
        }
        ?>
        </tbody>
    </table>
    
    <hr>
    
    <table class="totales-table">
        <tr>
            <td>EFECTIVO</td>
            <td>$<?php echo number_format($totalEfectivo,2); ?></td>
        </tr>
        <tr>
            <td>TARJETA</td>
            <td>$<?php echo number_format($totalTarjeta,2); ?></td>
        </tr>
        <tr class="total-line">
            <td>TOTAL</td>
            <td>$<?php echo number_format($totalDia,2); ?></td>
        </tr>
    </table>

    <div class="footer">
        <p><?php echo date("d/m/Y H:i:s"); ?></p>
        <p>¡Gracias!</p>
    </div>
</div>

</body>
</html>
