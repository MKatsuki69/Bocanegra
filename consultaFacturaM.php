<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    include("includes/navBar2.php");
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
    <?php
    include "includes/footer.php";
    ?>
</body>
</html>