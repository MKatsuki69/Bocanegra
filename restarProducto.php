<?php
include ("includes/conexion.php");
if (isset($_GET['idDetallePedido'])) {
    $idDetallePedido = $_GET['idDetallePedido'];

    // Obtener la cantidad actual del producto en el detalle del pedido
    $sql = "SELECT cantidad FROM detallePedido WHERE idDetallePedido = $idDetallePedido";
    $result = $conn->query($sql);
    if ($result && $row = $result->fetch_assoc()) {
        $cantidadActual = $row['cantidad'];

        if ($cantidadActual > 1) {
            // Disminuir la cantidad en 1
            $nuevaCantidad = $cantidadActual - 1;
            $sql = "UPDATE detallePedido SET cantidad = $nuevaCantidad, subtotal = precioUnitario * $nuevaCantidad WHERE idDetallePedido = $idDetallePedido";
        } else {
            // Si la cantidad es 1, eliminar el producto del detalle del pedido
            $sql = "DELETE FROM detallePedido WHERE idDetallePedido = $idDetallePedido";
        }

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Producto actualizado correctamente');window.location.href='carrito.php';</script>";
        } else {
            echo "<script>alert('Error: " . $conn->error . "');window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Detalle de pedido no encontrado');window.history.back();</script>";
    }
} else {
    echo "<script>alert('ID de detalle de pedido no especificado');window.history.back();</script>";
}   
?>