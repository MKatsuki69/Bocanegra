<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos</title>
</head>
<body>
    <?php include("includes/navBar2.php"); 
    date_default_timezone_set('America/Mexico_City');
    $fecha = isset($_GET['fecha']) ? $_GET['fecha'] : date("Y-m-d");
    $soloActivos = isset($_GET['activo']) ? true : false;
    ?>
    <div class="container text-left">
        <div>
            <form method="get" action="">
                <div class="container">
                    <div class="row justify-content-between">
                        <div class="col-6">
                            <label>Seleccione fecha:</label>
                            <input type="date" name="fecha" value="<?php echo $fecha; ?>" required>
                            <button type="submit" class="btn btn-primary">Filtrar</button>
                        </div>
                        <div class="col-3">   
                            <label>
                                <input type="checkbox" name="activo" value="1" <?php echo $soloActivos ? "checked" : ""; ?>> Solo mostrar pedidos Activos
                            </label>
                                <button type="button" class="btn btn-success" onclick="window.location.href='levantarPedidoM.php'">Iniciar Pedido</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <br>

        <?php
        include("includes/conexion.php");

        // Verificar si se envió la fecha
        //if (isset($_GET['fecha'])) {
          //  $fecha = $_GET['fecha'];
            $soloActivos = isset($_GET['activo']) ? true : false;

            echo "<h4>Pedidos del día $fecha</h4>";

            // Consulta filtrada por fecha y estado si aplica
            $sql = "SELECT p.idPedido, p.fechaHora, p.nombre, p.estado, m.numero, e.nombreE, 
                           COALESCE(SUM(dp.subtotal),0) AS Total
                    FROM mesa m 
                    INNER JOIN pedido p ON m.idMesa = p.idMesa 
                    INNER JOIN empleados e ON e.idEmpleado = p.idEmpleado 
                    LEFT JOIN detallePedido dp ON p.idPedido = dp.idPedido
                    WHERE DATE(p.fechaHora) = ?
                    ".($soloActivos ? " AND p.estado = 'Activo'" : "")."
                    GROUP BY p.idPedido, p.fechaHora, p.nombre, p.estado, m.numero, e.nombreE
                    ORDER BY p.idPedido DESC";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $fecha);
            $stmt->execute();
            $result = $stmt->get_result();

           if ($result->num_rows > 0) {
    echo "<table class='table table-striped-columns'>
            <thead>
                <tr>
                    <th>idPedido</th>
                    <th>Fecha y Hora</th>
                    <th>Nombre del Cliente</th>
                    <th>Estado</th>
                    <th>Mesa</th>
                    <th>Empleado</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>";
    while ($fila = $result->fetch_assoc()) {
        // Definir color según estado
        $color = "";
        if ($fila['estado'] == "Activo") {
            $color = "red";
        } elseif ($fila['estado'] == "Pagado") {
            $color = "green";
        }

        echo "<tr>
                <td>".$fila['idPedido']."</td>
                <td>".$fila['fechaHora']."</td>
                <td>".$fila['nombre']."</td>
                <td style='color:".$color."'>".$fila['estado']."</td>
                <td>".$fila['numero']."</td>
                <td>".$fila['nombreE']."</td>
                <td>$".number_format($fila['Total'], 2)."</td>
                <td>
                    <a href='verPedidoM.php?idPedido=".$fila['idPedido']."'><img src='img/ver.jpg' width=35></a>
                    <a href='eliminarPedidoM.php?idPedido=".$fila['idPedido']."'><img src='img/eliminar.jpg' width=35></a>
                    <a href='cuentaM.php?idPedido=".$fila['idPedido']."'><img src='img/pagar.jpg' width=35></a>
                </td>
              </tr>";
    }
    echo "</tbody></table>";


} else {
    echo "<div class='alert alert-warning'>No hay pedidos registrados en la fecha $fecha ".($soloActivos ? "con estado Activo" : "").".</div>";
}
        // } else {
        //     echo "<p>Por favor selecciona una fecha para ver los pedidos.</p>";
        // }
        ?>
    </div>
    <?php include("includes/footer.php"); ?>
</body>
</html>