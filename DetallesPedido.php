<?php
// File: classes/DetallePedido.php

class DetallePedido {
    private $conn;
    
    // Propiedades de la clase
    public $idDetallePedido;
    public $idPedido;
    public $idProducto;
    public $cantidad;
    public $precioUnitario;
    public $subtotal;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Crear nuevo detalle de pedido
    public function crear() {
        // Calcular subtotal
        $this->subtotal = $this->cantidad * $this->precioUnitario;
        
        $sql = "INSERT INTO detallepedido (idPedido, idProducto, cantidad, precioUnitario, subtotal) 
                VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iiidd", $this->idPedido, $this->idProducto, $this->cantidad, $this->precioUnitario, $this->subtotal);
        
        if ($stmt->execute()) {
            $this->idDetallePedido = $stmt->insert_id;
            return true;
        }
        return false;
    }
    
    // Obtener detalles por ID de pedido
    public function obtenerPorPedido($idPedido) {
        $sql = "SELECT dp.*, p.nombre as nombreProducto, p.descripcion 
                FROM detallepedido dp 
                INNER JOIN producto p ON dp.idProducto = p.idProducto 
                WHERE dp.idPedido = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idPedido);
        $stmt->execute();
        
        return $stmt->get_result();
    }
    
    // Actualizar cantidad de un item
    public function actualizarCantidad() {
        // Recalcular subtotal
        $this->subtotal = $this->cantidad * $this->precioUnitario;
        
        $sql = "UPDATE detallepedido SET cantidad = ?, subtotal = ? WHERE idDetallePedido = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("idi", $this->cantidad, $this->subtotal, $this->idDetallePedido);
        
        return $stmt->execute();
    }
    
    // Eliminar item del pedido
    public function eliminar() {
        $sql = "DELETE FROM detallepedido WHERE idDetallePedido = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $this->idDetallePedido);
        
        return $stmt->execute();
    }
    
    // Calcular total del pedido
    public function calcularTotalPedido($idPedido) {
        $sql = "SELECT SUM(subtotal) as total FROM detallepedido WHERE idPedido = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idPedido);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        return $row['total'] ?? 0;
    }
    
    // Verificar si producto ya existe en el pedido
    public function productoExisteEnPedido($idPedido, $idProducto) {
        $sql = "SELECT idDetallePedido, cantidad FROM detallepedido 
                WHERE idPedido = ? AND idProducto = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $idPedido, $idProducto);
        $stmt->execute();
        
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}
?>