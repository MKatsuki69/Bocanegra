<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facturación</title>
</head>
<body>
    <?php
    include("includes/navBar2.php");
    $idPago = $_GET['idPago'] ?? '';
    ?>

    <div class="container text-left">
        <table class="table table-stripped-columns">
            <tr>
               <th>idFactura</th>
               <th>email</th>
               <th>RFC</th>
               <th>idPago</th>
               <th>Acciones</th>
            </tr>
            <?php
            include_once "includes/conexion.php";
            $sql="SELECT * FROM `facturacion` WHERE 1;";
            $stmt=$conn-> query($sql);
            while($fila=$stmt->fetch_assoc()){
                echo "<tr>
                    <td>".htmlspecialchars($fila['idFactura'])."</td>
                    <td>".htmlspecialchars($fila['email'])."</td>
                    <td>".htmlspecialchars($fila['rfc'])."</td>
                    <td>".htmlspecialchars($fila['idPago'])."</td>
                    <td>
                        <a href='editarFacturaM.php?idFactura=".$fila['idFactura']."'><img src='img/editar.jpg' width=35></a>
                        <a href='eliminarFacturaM.php?idFactura=".$fila['idFactura']."'><img src='img/eliminar.jpg' width=35></a>
                    </td>
                </tr>";
            }
            ?>
        </table>
    </div>

    <div class="container text-left">    
        <form action="altaFacturaM.php" method="post">
            <legend>Registro de Factura</legend>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="txtEmail" class="form-control" placeholder="joseperez1432@gmail.com" required>
            </div>
            <div class="mb-3">
                <label for="rfc" class="form-label">RFC</label>
                <input type="text" name="txtRfc" class="form-control" placeholder="PECJ561108K23" required>
            </div>
            <input type="hidden" name="idPago" value="<?php echo htmlspecialchars($idPago); ?>">
            <button type="submit" class="btn btn-primary">Guardar</button>
        </form>
    </div>

    <?php
    include("includes/footer.php");

    if ($_POST) {
        $email = $_POST['txtEmail'];
        $rfc = $_POST['txtRfc'];
        $idPago = $_POST['idPago'];

        $stmt = $conn->prepare("INSERT INTO facturacion (email, rfc, idPago) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $email, $rfc, $idPago);

        if ($stmt->execute()) {
            echo "<script>alert('Factura registrada correctamente');window.location.href='altaFacturaM.php';</script>";
            exit;
        } else {
            echo "Error al registrar la factura: " . $conn->error;
        }
        $conn->close();
    }
    ?>
</body>
</html>