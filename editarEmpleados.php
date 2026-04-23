<?php
include("includes/conexion.php");
$idEmpleado = $_POST['idEmpleado'] ?? $_GET['idEmpleado'] ?? '';
if ($idEmpleado) {
    // Usar sentencia preparada para evitar SQL Injection
    $stmt = $conn->prepare("SELECT * FROM empleados WHERE idEmpleado = ?");
    $stmt->bind_param("i", $idEmpleado);
    $stmt->execute();
    $fila = $stmt->get_result()->fetch_assoc();
}
    include("includes/navBar.php");
?>
   <div class="container text-left">
    <form action="editarEmpleados.php" method="post">
        <legend>Editar Información de Empleados</legend>
        <input type="hidden" name="idEmpleado" value="<?php echo $idEmpleado; ?>">
      <div class="mb-3">
          <label for="nombre" class="form-label">Nombre</label>
          <input type="text" name="txtNombre" class="form-control" aria.describedby="nameHelp" placeholder="José" value= "<?php echo $fila ['nombreE'];?>" required>
      </div>
      <div class="mb-3">
          <label for="puesto" class="form-label">Puesto</label>
          <select class="form-select form-select-lg mb-3" name="puestoCombo" aria-label="Default select example" value= "<?php echo $fila ['puesto'];?>">
              <option>Mesero</option>
              <option>Cajero</option>
                <option>Administrador</option>
              </select>
      </div>
      <div class="mb-3">
          <label for="fechaNac" class="form-label">Fecha de Nacimiento</label>
          <input type="date" name="fechaNacimiento" class="form-control" aria.describedby="ayudaCump" placeholder="2001/04/13" value= "<?php echo $fila ['fechaNacimiento'];?>" required>
      </div>
      <div class="mb-3">
          <label for="fechaNac" class="form-label">Fecha de Ingreso</label>
          <input type="date" name="fechaIngreso" class="form-control" aria.describedby="ayudaIngreso" placeholder="2025/04/13" value= "<?php echo $fila ['fechaIngreso'];?>" required>
      </div>
      <div class="mb-3">
          <label for="telefono" class="form-label">Telefono</label>
          <input type="number" name="txtTelefono" class="form-control" aria.describedby="telefonoHelp" placeholder="35114523454" value= "<?php echo $fila ['telefono'];?>" required>
      </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
</div>
   <?php
    include "includes/footer.php";
    if($_POST){
        $idEmpleado=$_POST['idEmpleado'];
        $nombre=$_POST['txtNombre'];
        $puesto=$_POST['puestoCombo'];
        $fechaNacimiento=$_POST['fechaNacimiento'];
        $fechaIngreso=$_POST['fechaIngreso'];
        $telefono=$_POST['txtTelefono'];

        $stmt = $conn->prepare("UPDATE empleados SET nombreE = ?, puesto = ?, fechaNacimiento = ?, fechaIngreso = ?, telefono = ? WHERE idEmpleado = ?");
        $stmt->bind_param("sssssi", $nombre, $puesto, $fechaNacimiento, $fechaIngreso, $telefono, $idEmpleado);

        if ($stmt->execute()) {
                echo "<script>alert ('Empleado $nombre actualizado de forma satisfactoria');window.location.assign('altaEmpleados.php');</script>";
            exit; // Importante para detener la ejecución después de redirigir
        } else {
            echo "Error al actualizar el registro: " . $conn->error;
        }

        $conn->close();
    }
?>