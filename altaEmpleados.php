<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empleados</title>
</head>
<body>
    <?php
    include("includes/navBar.php");
    ?>
    <div class="container text-left">
        <table class="table table-striped-columns">
            <tr>
                <th>idEmpleado</th>
                <th>Nombre</th>
                <th>Puesto</th>
                <th>Fecha de Nacimiento</th>
                <th>Fecha de Ingreso</th>
                <th>Telefono</th>
            </tr>
            <?php 
            include_once "includes/conexion.php";
            $sql="SELECT * FROM `empleados` WHERE 1;";
            $stmt=$conn-> query($sql);
            while($fila=$stmt->fetch_assoc()){
                echo" <tr>
                <td>".$fila['idEmpleado']."</td>
                <td>".$fila['nombreE']."</td>
                <td>".$fila['puesto']."</td>
                <td>".$fila['fechaNacimiento']."</td>
                <td>".$fila['fechaIngreso']."</td>
                <td>".$fila['telefono']."</td>
                <td> <a href='editarEmpleados.php?idEmpleado=".$fila['idEmpleado']."'><img src='img/editar.jpg' width=35> </a><a href='eliminarEmpleado.php?idEmpleado=".$fila['idEmpleado']."'> <img src='img/eliminar.jpg' width=35></a></td>
            </tr>";
            }
            ?>
        </table>
        </div>
  <div class="container text-left">      
    <form action="altaEmpleados.php" method="post">
      <legend>Registro de Empleados</legend>
      <div class="mb-3">
          <label for="nombre" class="form-label">Nombre</label>
          <input type="text" name="txtNombre" class="form-control" aria.describedby="nameHelp" placeholder="José" required>
      </div>
      <div class="mb-3">
          <label for="puesto" class="form-label">Puesto</label>
          <select class="form-select form-select-lg mb-3" name="puestoCombo" aria-label="Default select example">
              <option>Mesero</option>
              <option>Cajero</option>
                <option>Administrador</option>
              </select>
      </div>
      <div class="mb-3">
          <label for="fechaNac" class="form-label">Fecha de Nacimiento</label>
          <input type="date" name="fechaNacimiento" class="form-control" aria.describedby="ayudaCump" placeholder="2001/04/13" required>
      </div>
      <div class="mb-3">
          <label for="fechaNac" class="form-label">Fecha de Ingreso</label>
          <input type="date" name="fechaIngreso" class="form-control" aria.describedby="ayudaIngreso" placeholder="2025/04/13" required>
      </div>
      <div class="mb-3">
          <label for="telefono" class="form-label">Telefono</label>
          <input type="number" name="txtTelefono" class="form-control" aria.describedby="telefonoHelp" placeholder="35114523454" required>
      </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
  </div>  
    <?php
        include_once "includes/conexion.php";
        if($_SERVER['REQUEST_METHOD']=='POST'){
            $nombre=$_POST['txtNombre'];
            $puesto=$_POST['puestoCombo'];
            $fechaNac=$_POST['fechaNacimiento'];
            $fechaIng=$_POST['fechaIngreso'];
            $telefono=$_POST['txtTelefono'];
            $sql="INSERT INTO `empleados`(`nombreE`, `puesto`, `fechaNacimiento`, `fechaIngreso`, `telefono`) VALUES ('$nombre','$puesto','$fechaNac','$fechaIng','$telefono')";
            if($conn->query($sql)===TRUE){
                echo "<script>alert('Empleado registrado correctamente');window.location.href='altaEmpleados.php';</script>";
            }else{
                echo "Error: ".$sql."<br>".$conn->error;
            }
        }

        include("includes/footer.php");
        ?>
</body>
</html>