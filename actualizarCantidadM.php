<?php
    include("includes/conexion.php");

    if (isset($_GET['idDetallePedido']) && isset($_GET['accion']) && isset($_GET['idPedido'])) {
        $idDetallePedido = $_GET['idDetallePedido'];
        $accion = $_GET['accion'];
        $idPedido = $_GET['idPedido'];

        // Obtener cantidad y precio unitario actuales
        $sql = "SELECT cantidad, precioUnitario FROM detallePedido WHERE idDetallePedido = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $idDetallePedido);
        $stmt->execute();
        $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $fila = $result->fetch_assoc();
        $cantidad = $fila['cantidad'];
        $precioUnitario = $fila['precioUnitario'];

        // Ajustar cantidad
        if ($accion === "sumar") {
    $cantidad++;
} elseif ($accion === "restar") {
    if ($cantidad > 1) {
        $cantidad--;
    } else {
        // Eliminar producto si la cantidad es 1
        $sqlDelete = "DELETE FROM detallePedido WHERE idDetallePedido = ?";
        $stmtDelete = $conn->prepare($sqlDelete);
        $stmtDelete->bind_param("i", $idDetallePedido);
        if ($stmtDelete->execute()) {
            echo "<script>window.location.href='carritoEditarM.php?idPedido=".$idPedido."';</script>";
        } else {
            echo "<script>alert('Error al eliminar: ".$stmtDelete->error."');window.history.back();</script>";
        }
        exit;
    }
}

// Si llegamos aquí, es porque se actualizó cantidad
$subtotal = $precioUnitario * $cantidad;
$sqlUpdate = "UPDATE detallePedido SET cantidad = ?, subtotal = ? WHERE idDetallePedido = ?";
$stmtUpdate = $conn->prepare($sqlUpdate);
$stmtUpdate->bind_param("idi", $cantidad, $subtotal, $idDetallePedido);

if ($stmtUpdate->execute()) {
    echo "<script>window.location.href='carritoEditar.php?idPedido=".$idPedido."';</script>";
} else {
    echo "<script>alert('Error al actualizar: ".$stmtUpdate->error."');window.history.back();</script>";
}
    }
        $stmt->close();
    }
    $conn->close();
?>