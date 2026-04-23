<?php
include("includes/conexion.php");

if (isset($_GET['idDetallePedido']) && isset($_GET['idPedido'])) {
    $idDetallePedido = $_GET['idDetallePedido'];
    $idPedido = $_GET['idPedido'];

    $sql = "DELETE FROM detallePedido WHERE idDetallePedido = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $idDetallePedido);

    if ($stmt->execute()) {
        echo "<script>
                alert('Producto eliminado del pedido');
                window.location.assign('verPedidoM.php?idPedido=".$idPedido."');
              </script>";
    } else {
        echo "<script>
                alert('No se pudo eliminar el producto, error: ".$stmt->error."');
                window.history.back();
              </script>";
    }

    $stmt->close();
} else {
    echo "<script>alert('Parámetros incompletos');window.history.back();</script>";
}

$conn->close();
?>
