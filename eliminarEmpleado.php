<?php
include "includes/conexion.php";
$idEmpleado=$_GET['idEmpleado'];
$sql= "DELETE FROM `empleados` WHERE idEmpleado=?";
$stmt=$conn->prepare($sql);
$stmt -> bind_param("s",$idEmpleado);
if($stmt->execute()){
    echo "<script>alert ('Empleado Eliminado');window.location.assign('altaEmpleados.php');</script>";
}else{
    echo "<script>alert ('No se pudo eliminar al empleado, error".$stmt->error."');windows.history.go(-1)</script>";
}
$conn -> close();
$stmt -> close();
?>