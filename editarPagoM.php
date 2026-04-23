<?php
include("includes/navBar.php");
include("includes/conexion.php");

$idPago = isset($_GET['idPago']) ? (int)$_GET['idPago'] : null;
$pago = null;

if ($idPago) {
    $stmt = $conn->prepare("SELECT * FROM pago WHERE idPago = ?");
    $stmt->bind_param("i", $idPago);
    $stmt->execute();
    $pago = $stmt->get_result()->fetch_assoc();
}
?>

<div class="container mb-3">
    <?php if ($pago): ?>
        <form action="editarPagoM.php" method="post">
            <input type="hidden" name="idPago" value="<?php echo htmlspecialchars($idPago); ?>">

            <label for="monto">Monto</label>
            <input type="number" step="0.01" name="monto" class="form-control"
                   value="<?php echo htmlspecialchars($pago['monto']); ?>" required>

            <label for="nota">Nota</label>
            <input type="text" name="nota" class="form-control"
                   value="<?php echo htmlspecialchars($pago['nota']); ?>">

            <label for="metodoPago">Método de Pago</label>
            <select name="metodoPago" class="form-select" required>
                <?php
                $sql = "SELECT idMetodoPago, descripcion FROM metodoPago";
                $result = $conn->query($sql);
                while($row = $result->fetch_assoc()) {
                    $selected = ($row['idMetodoPago'] == $pago['idMetodoPago']) ? "selected" : "";
                    echo "<option value='{$row['idMetodoPago']}' $selected>{$row['descripcion']}</option>";
                }
                ?>
            </select>

            <button type="submit" class="btn btn-warning mt-3">Actualizar Recibo de pago</button>
        </form>
    <?php else: ?>
        <p class="text-danger">No se encontró el pago con ID <?php echo $idPago; ?></p>
    <?php endif; ?>
</div>

<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $idPago = (int)$_POST['idPago'];
    $monto = (float)$_POST['monto'];
    $nota = $_POST['nota'] ?? "";
    $metodoPago = (int)$_POST['metodoPago'];

    $stmt = $conn->prepare("UPDATE pago SET monto = ?, nota = ?, idMetodoPago = ? WHERE idPago = ?");
    $stmt->bind_param("dsii", $monto, $nota, $metodoPago, $idPago);

    if ($stmt->execute()) {
        echo "<script>alert('Pago actualizado correctamente');window.location.assign('consultaPagos.php');</script>";
        exit();
    } else {
        echo "Error en la actualización: " . $stmt->error;
    }
}
include "includes/footer.php";
?>