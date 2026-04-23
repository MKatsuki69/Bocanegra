<?php
include_once "includes/conexion.php";
if(isset($_GET['idPago'])){
    $idPago=$_GET['idPago'];
    $sql="DELETE FROM `pago` WHERE idPago=$idPago;";
    if($conn->query($sql)===TRUE){
        header("Location: consultaPagosM.php");
    }else{
        echo "Error al eliminar el pago: ".$conn->error;
    }
} else {
    echo "ID de pago no proporcionado.";
}
?>
