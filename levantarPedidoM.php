<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    include "includes/navBar2.php";
?>
    <div class="container text-left">
        <form action="procesarPedidoM.php" method="post">
            <legend>Levantar Pedido</legend>
            <div class="mb-3">
                <label for="mesa" class="form-label">Número de Mesa</label>
                <select class="form-select form-select-lg mb-3" name="mesaCombo" aria-label="Default select example">
                    <?php 
                    include("includes/conexion.php");
                    $sql = "SELECT idMesa, numero FROM mesa";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo '<option value="'.$row['idMesa'].'">'.$row['numero'].'</option>';
                        }
                    } else {
                        echo '<option value="" disabled>No hay mesas disponibles</option>';
                    }
                    ?>
                </select>
            </div>
           <div class="mb-3">
                <label for="cliente" class="form-label">Nombre del Cliente (Opcional)</label>
                <input type="text" name="txtCliente" class="form-control" aria.describedby="clienteHelp" placeholder="Ramón Mota">
            </div>
            <div class="mb-3">
                <label for="mesero" class="form-label">Mesero</label>
                <select class="form-select form-select-lg mb-3" name="meseroCombo" aria-label="Default select example">
                    <?php 
                    include("includes/conexion.php");
                    $sql = "SELECT idEmpleado, nombreE FROM empleados where puesto!='Administrador'";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo '<option value="'.$row['idEmpleado'].'">'.$row['nombreE'].'</option>';
                        }
                    } else {
                        echo '<option value="" disabled>No hay meseros disponibles</option>';
                    }
                    ?>
                </select>
            </div>
                <button type="submit" class="btn btn-primary">Iniciar Pedido</button>
        </form>
    </div>
    <?php
    include "includes/footer.php";
    ?>
</body>
</html>