<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorias</title>
</head>
<body>
    <?php
    include("includes/navBar.php");
    ?>
    <div class="container text-center">
        <table class="table table-striped-columns">
            <tr>
                <th>idCategoria</th>
                <th>Nombre</th>
            </tr>
            <?php 
            include_once "includes/conexion.php";
            $sql="SELECT * FROM `categoria` WHERE 1;";
            $stmt=$conn-> query($sql);
            while($fila=$stmt->fetch_assoc()){
                echo" <tr>
                <td>".$fila['idCategoria']."</td>
                <td>".$fila['nombreC']."</td>
                <td> <a href='editarCategoria.php?idCategoria=".$fila['idCategoria']."'><img src='img/editar.jpg' width=35> </a><a href='eliminarCategoria.php?idCategoria=".$fila['idCategoria']."'> <img src='img/eliminar.jpg' width=35></a></td>
            </tr>";
            }
            ?>
        </table>
    </div>

    <div class="container text-left">  
        <form action="altaCategoria.php" method="post">
            <legend>Añadir Nueva Categoria</legend>
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" name="txtNombre" class="form-control" aria.describedby="nameHelp" placeholder="Desayunos, Entradas, Postres" required>
            </div>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </form>
    </div>
    <?php
    include("includes/footer.php");
    if($_POST){
        $nombre=$_POST['txtNombre'];
        $sql="INSERT INTO `categoria` (`idCategoria`, `nombreC`) VALUES (NULL, '$nombre');";
        if($conn->query($sql)===TRUE){
            echo "<script>alert ('Categoria $nombre agregada de forma satisfactoria');window.location.assign('altaCategoria.php');</script>";
        }else{
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
        $conn->close();
    }
    ?>
</body>
</html>