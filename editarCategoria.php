<?php
include("includes/conexion.php");

$idCategoria = $_POST['idCategoria'] ?? $_GET['idCategoria'] ?? '';

if ($idCategoria) {
    // Usar sentencia preparada para evitar SQL Injection
    $stmt = $conn->prepare("SELECT * FROM categoria WHERE idCategoria = ?");
    $stmt->bind_param("i", $idCategoria);
    $stmt->execute();
    $fila = $stmt->get_result()->fetch_assoc();
}

include("includes/navBar.php");
?>

<div class="container text-left">
    <form action="editarCategoria.php" method="post">
        <legend>Editar Información de Categorias</legend>
        <input type="hidden" name="idCategoria" value="<?php echo htmlspecialchars($idCategoria); ?>">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" name="txtNombre" class="form-control" placeholder="Desayunos, Entradas, Postres"
                   value="<?php echo htmlspecialchars($fila['nombreC'] ?? ''); ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
</div>

<?php
include("includes/footer.php");

if ($_POST) {
    $idCategoria = $_POST['idCategoria'];
    $nombre = $_POST['txtNombre'];

    $stmt = $conn->prepare("UPDATE categoria SET nombreC = ? WHERE idCategoria = ?");
    $stmt->bind_param("si", $nombre, $idCategoria);

    if ($stmt->execute()) {
                echo "<script>alert ('Categoria $nombre actualizada de forma satisfactoria');window.location.assign('altaCategoria.php');</script>";
        exit; // Importante para detener la ejecución después de redirigir
    } else {
        echo "Error al actualizar el registro: " . $conn->error;
    }

    $conn->close();
}
?>