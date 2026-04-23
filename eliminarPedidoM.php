<?php
include "includes/conexion.php";
$idPedido=$_GET['idPedido'];
$sql= "DELETE FROM `pedido` WHERE idPedido=?;";
$stmt=$conn->prepare($sql);
$stmt -> bind_param("i",$idPedido);
if($stmt->execute()){
    echo "<script>alert ('Pedido eliminado');window.location.assign('consultaPedidoM.php');</script>";
}else{
    echo "<script>alert ('No se pudo eliminar el pedido, error".$stmt->error."');windows.history.go(-1)</script>";
}
$conn -> close();
$stmt -> close();
?>  