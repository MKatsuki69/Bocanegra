<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
</head>
<body>
        <?php
    include("includes/navBar2.php");
    ?>
  <div class="container text-left">
    <table class="table table-striped-columns">
        <tr>
            <th>idProducto</th>
            <th>Nombre</th>
            <th>Descripcion</th>
            <th>Precio</th>
            <th>Categoria</th>
        </tr>
        <?php 
        include_once "includes/conexion.php";
        $sql="SELECT p.idProducto, p.nombre, p.descripcion, p.precio, c.nombreC  FROM producto p inner join categoria c on p.idCategoria = c.idCategoria WHERE 1 ORDER BY c.nombreC;";
         $stmt=$conn-> query($sql);
         while($fila=$stmt->fetch_assoc()){
            echo" <tr>
            <td>".$fila['idProducto']."</td>
            <td>".$fila['nombre']."</td>
            <td>".$fila['descripcion']."</td>
            <td>$".$fila['precio']."</td>
            <td>".$fila['nombreC']."</td>
            <td> <a href='editarProductoM.php?idProducto=".$fila['idProducto']."'><img src='img/editar.jpg' width=35> </a><a href='eliminarProducto.php?idProducto=".$fila['idProducto']."'> <img src='img/eliminar.jpg' width=35></a></td>
        </tr>";
         }

        ?>
    </table>
        </div>
    <?php
    include("includes/footer.php");
    ?>
</body>
</html>