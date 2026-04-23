<?php
include "includes/conexion.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mesero = $_POST['meseroCombo'];
    $mesa = $_POST['mesaCombo'];
    $cliente = $_POST['txtCliente'];
    $sql = "CALL InsertarPedido(?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iis", $mesero, $mesa, $cliente);
    if ($stmt->execute()) {
        echo "<script>alert('Pedido Iniciado'); window.location.assign('carritoM.php');</script>";
    } else {
        echo "<script>alert('No se pudo iniciar el pedido, error: " . $stmt->error . "'); window.history.go(-1);</script>";
    }
    $stmt->close();
    $conn->close();
} else {
    echo "Método de solicitud no válido.";
}