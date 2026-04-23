<?php
include("includes/conexion.php");
$idMesa = $_POST['idMesa'] ?? $_GET['idMesa'] ?? '';

include("includes/navBar.php");

if ($idMesa) {
    // Usar sentencia preparada para evitar SQL Injection
    $stmt = $conn->prepare("SELECT * FROM mesa WHERE idMesa = ?");
    $stmt->bind_param("i", $idMesa);
    $stmt->execute();
    $fila = $stmt->get_result()->fetch_assoc();
}
?>

<div class="container text-left">
    <form action="editarMesa.php" method="post">
        <legend>Editar Información de Mesa</legend>
        <input type="hidden" name="idMesa" value="<?php echo htmlspecialchars($idMesa); ?>">

        <div class="mb-3">
            <label for="numeroMesa" class="form-label">Nombre de la Mesa</label>
            <input type="text" name="txtNumero" class="form-control" placeholder="Mesa 10"
                   value="<?php echo htmlspecialchars($fila['numero'] ?? ''); ?>" required>
        </div>

        <div class="mb-3">
            <label for="capacidad" class="form-label">Capacidad</label>
            <input type="number" name="txtCapacidad" class="form-control" placeholder="4"
                   value="<?php echo htmlspecialchars($fila['capacidad'] ?? ''); ?>" min="1" required>
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
</div>

<?php
include("includes/footer.php");

if ($_POST) {
    $idMesa = $_POST['idMesa'];
    $numero = $_POST['txtNumero'];
    $capacidad = $_POST['txtCapacidad'];

    // Validación extra en servidor
    if ($numero > 0 && $capacidad > 0) {
        $stmt = $conn->prepare("UPDATE mesa SET numero = ?, capacidad = ? WHERE idMesa = ?");
        $stmt->bind_param("iii", $numero, $capacidad, $idMesa);

        if ($stmt->execute()) {
            echo "<script>alert('Mesa $numero actualizada de forma satisfactoria');window.location.assign('altaMesa.php');</script>";
            exit;
        } else {
            echo "Error al actualizar el registro: " . $conn->error;
        }
    } else {
        echo "Número y capacidad deben ser mayores que cero.";
    }

    $conn->close();
}
?>