<?php
include "includes/conexion.php";
$idFactura=$_GET['idFactura'];
$sql= "DELETE FROM `facturacion` WHERE idFactura=?";
$stmt=$conn->prepare($sql);
$stmt -> bind_param("s",$idFactura);
if($stmt->execute()){
    echo "<script>alert ('Datos de Facturación eliminados');window.location.assign('altaFacturaM.php');</script>";
}else{
    echo "<script>alert ('No se pudieron eliminar los datos, error".$stmt->error."');windows.history.go(-1)</script>";
}
$conn -> close();
$stmt -> close();
?>