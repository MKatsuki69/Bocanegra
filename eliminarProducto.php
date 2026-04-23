<?php
include "includes/conexion.php";
$idProducto=$_GET['idProducto'];
$sql= "DELETE FROM `producto` WHERE idProducto=?";
$stmt=$conn->prepare($sql);
$stmt -> bind_param("s",$idProducto);
if($stmt->execute()){
    echo "<script>alert ('Producto Eliminado');window.location.assign('altaProductos.php');</script>";
}else{
    echo "<script>alert ('No se pudo eliminar al Producto, error".$stmt->error."');windows.history.go(-1)</script>";
}
$conn -> close();
$stmt -> close();
?>