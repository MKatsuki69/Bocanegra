<?php
include "includes/conexion.php";
$idMesa=$_GET['idMesa'];
$sql= "DELETE FROM `Mesa` WHERE idMesa=?";
$stmt=$conn->prepare($sql);
$stmt -> bind_param("s",$idMesa);
if($stmt->execute()){
    echo "<script>alert ('Mesa eliminada');window.location.assign('altaMesa.php');</script>";
}else{
    echo "<script>alert ('No se pudo eliminar la mesa, error".$stmt->error."');windows.history.go(-1)</script>";
}
$conn -> close();
$stmt -> close();
?>