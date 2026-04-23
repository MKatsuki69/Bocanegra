<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mesas</title>
</head>
<body>
    <?php
    include("includes/navBar.php");
    ?>
     <div class="container text-center">
        <table class="table table-striped-columns">
            <tr>
            <th>idMesa</th>
                <th>numero</th>
                <th>capacidad</th>
            </tr>
            <?php 
            include_once "includes/conexion.php";
            $sql="SELECT * FROM `mesa` WHERE 1;";
            $stmt=$conn-> query($sql);
            while($fila=$stmt->fetch_assoc()){
                echo" <tr>
                <td>".$fila['idMesa']."</td>
                <td>".$fila['numero']."</td>
                <td>".$fila['capacidad']."</td>
                <td> <a href='editarMesa.php?idMesa=".$fila['idMesa']."'><img src='img/editar.jpg' width=35> </a><a href='eliminarMesa.php?idMesa=".$fila['idMesa']."'> <img src='img/eliminar.jpg' width=35></a></td>
            </tr>";
            }
            ?>
        </table>
    </div>
    <div class="container text-left">
        <form action="altaMesa.php" method="post">
            <legend>Nueva Mesa</legend>
            <div class="mb-3">
                <label for="numeroMesa" class="form-label">Nombre de la Mesa</label>
                <input type="text" name="txtNumero" class="form-control" aria.describedby="numeroHelp" placeholder="Mesa 10" required>
            </div>
            <div class="mb-3">
                <label for="capacidad" class="form-label">Capacidad</label>
                <input type="number" name="txtCapacidad" class="form-control" aria.describedby="capacidadoHelp" placeholder="4" required>
            </div>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </form>
    </div>
    <?php
     include("includes/footer.php");
    if($_POST){
        include_once "includes/conexion.php";
        $numero=$_POST['txtNumero'];
        $capacidad=$_POST['txtCapacidad'];
        $sql="INSERT INTO `mesa`(`numero`, `capacidad`) VALUES ('$numero','$capacidad')";
        if($conn->query($sql)===TRUE){
            echo "<script>alert('Mesa agregada correctamente');window.location='altaMesa.php';</script>";
        }else{
            echo "Error: ".$sql."<br>".$conn->error;
        }
        $conn->close();
    }
    ?>
</body>
</html>