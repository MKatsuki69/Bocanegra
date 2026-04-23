<?php
include "includes/conexion.php";
$idCategoria=$_GET['idCategoria'];
$sql= "DELETE FROM `categoria` WHERE idCategoria=?";
$stmt=$conn->prepare($sql);
$stmt -> bind_param("s",$idCategoria);
if($stmt->execute()){
    echo "<script>alert ('Categoria Eliminada');window.location.assign('altaCategoria.php');</script>";
}else{
    echo "<script>alert ('No se pudo eliminar la categoria, error".$stmt->error."');windows.history.go(-1)</script>";
}
$conn -> close();
$stmt -> close();
?>