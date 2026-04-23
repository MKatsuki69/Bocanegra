<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Carrito</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        /* Evitar fondo azul en el botón de la imagen */
        .btn-img {
            background: none;
            border: none;
            padding: 0;
            cursor: pointer;
        }
        .table td, .table th { vertical-align: middle; }
    </style>
</head>
<body>
<?php
    include("includes/navBar2.php");
    include("includes/conexion.php");

    // Validar idPedido
    $idPedido = isset($_GET['idPedido']) ? intval($_GET['idPedido']) : null;
    if (!$idPedido) {
        echo "<div class='alert alert-danger'>Pedido no especificado</div>";
        exit;
    }

    // Filtro de categoría
    $sqlCat = "SELECT idCategoria, nombreC FROM categoria ORDER BY nombreC ASC";
    $categorias = $conn->query($sqlCat);

    // Normalizar la categoría seleccionada (vacío o entero)
    $categoriaSeleccionada = isset($_GET['categoria']) && $_GET['categoria'] !== ''
        ? intval($_GET['categoria'])
        : '';

    echo "<div class='container my-3'>
            <h3>Editar Pedido #$idPedido</h3>
            <div class='row justify-content-between'>
                <div class='col-12 col-md-5'>
                    <h4>Agregar Productos</h4>";

    // Combo box de categorías
    echo "<form method='GET' action='carritoEditarM.php' class='mb-3'>
            <input type='hidden' name='idPedido' value='".$idPedido."'>
            <label class='form-label'><strong>Filtrar por categoría:</strong></label><br>
            <div style='display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 15px;'>";
    
    // Radio button para "Todas"
    $checked = ($categoriaSeleccionada === '') ? "checked" : "";
    echo "<div class='btn-group' role='group'>
            <input type='radio' class='btn-check' name='categoria' id='categoria_todas' value='' $checked onchange='this.form.submit()'>
            <label class='btn btn-outline-primary' for='categoria_todas'>
                Todas
            </label>
          </div>";
    
    // Reiniciar el cursor para iterar nuevamente
    $categorias->data_seek(0);
    
    // Radio buttons para cada categoría
    while($cat = $categorias->fetch_assoc()){
        $checked = ($categoriaSeleccionada !== '' && $categoriaSeleccionada == intval($cat['idCategoria'])) ? "checked" : "";
        $idCat = $cat['idCategoria'];
        $nombreCat = $cat['nombreC'];
        
        // Mapeo de emojis por categoría
        $emojis = array(
            'bebidas' => '🍹',
            'postres' => '🍰',
                            'dessert' => '🍰',
                            'desayuno' => '🥐',
                            'breakfast' => '🥐',
                            'hamburguesa' => '🍔',
                            'burger' => '🍔',
                            'complementos' => '🍟',
                            'extras' => '➕',
                            'pastas' => '🍝',
        );
        
        // Buscar emoji coincidente
        $emoji = '🍽️'; // emoji por defecto
        $nombreLower = strtolower($nombreCat);
        foreach($emojis as $palabra => $icon) {
            if(strpos($nombreLower, $palabra) !== false) {
                $emoji = $icon;
                break;
            }
        }
        
        echo "<div class='btn-group' role='group'>
                <input type='radio' class='btn-check' name='categoria' id='categoria_$idCat' value='$idCat' $checked onchange='this.form.submit()'>
                <label class='btn btn-outline-primary' for='categoria_$idCat'>
                    $nombreCat $emoji
                </label>
              </div>";
    }
    echo "</div>
          </form>";

    echo "<table class='table table-striped-columns'>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Nota</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>";

    // Consulta de productos filtrados con manejo seguro y variables claras
    $sqlProductos = "SELECT p.idProducto, p.nombre, p.descripcion, p.precio, c.nombreC
                     FROM producto p
                     INNER JOIN categoria c ON p.idCategoria = c.idCategoria";
    $resultProductos = null;

    if ($categoriaSeleccionada !== '') {
        $sqlProductos .= " WHERE p.idCategoria = ? ORDER BY c.nombreC DESC";
        $stmtProd = $conn->prepare($sqlProductos);
        $stmtProd->bind_param("i", $categoriaSeleccionada);
        $stmtProd->execute();
        $resultProductos = $stmtProd->get_result();
    } else {
        $sqlProductos .= " ORDER BY c.nombreC DESC";
        $resultProductos = $conn->query($sqlProductos);
    }

    while($fila = $resultProductos->fetch_assoc()){
        echo "<tr>
                <td>".$fila['nombre']."</td>
                <td>$".$fila['precio']."</td>
                <td>
                    <form action='carritoEditarM.php?idPedido=".$idPedido."&categoria=".($categoriaSeleccionada !== '' ? $categoriaSeleccionada : '')."' method='post' class='d-flex gap-2'>
                        <input type='text' name='txtNota' class='form-control' placeholder='Nota opcional'>
                        <input type='hidden' name='idProducto' value='".$fila['idProducto']."'>
                        <input type='hidden' name='idPedido' value='".$idPedido."'>
                </td>
                <td>
                        <button type='submit' class='btn-img' title='Agregar'>
                            <img src='img/agregarCarrito.jpg' width='35' alt='Agregar al carrito'>
                        </button>
                    </form>
                </td>
            </tr>";
    }
    echo "    </tbody>
          </table>
        </div>";

    echo "  <div class='col-12 col-md-6'>
                <h4>Resumen del Pedido</h4>
                <table class='table table-striped-columns'>
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Nota</th>
                            <th>Subtotal</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>";

    // Resumen del pedido
    $sqlResumen = "SELECT p.nombre, dp.cantidad, dp.nota, dp.subtotal, dp.idDetallePedido
                   FROM detallePedido dp
                   INNER JOIN producto p ON dp.idProducto = p.idProducto
                   WHERE dp.idPedido = ?";
    $stmtResumen = $conn->prepare($sqlResumen);
    $stmtResumen->bind_param("i", $idPedido);
    $stmtResumen->execute();
    $resultResumen = $stmtResumen->get_result();

    while($fila = $resultResumen->fetch_assoc()){
        echo "<tr>
                <td>".$fila['nombre']."</td>
                <td>".$fila['cantidad']."</td>
                <td>".$fila['nota']."</td>
                <td>$".$fila['subtotal']."</td>
                <td>
                    <a href='actualizarCantidadM.php?idDetallePedido=".$fila['idDetallePedido']."&accion=restar&idPedido=".$idPedido.($categoriaSeleccionada !== '' ? "&categoria=".$categoriaSeleccionada : "")."'
                       title='Restar'><img src='img/menos.jpg' width='25' alt='Restar'></a>
                    <a href='actualizarCantidadM.php?idDetallePedido=".$fila['idDetallePedido']."&accion=sumar&idPedido=".$idPedido.($categoriaSeleccionada !== '' ? "&categoria=".$categoriaSeleccionada : "")."'
                       title='Sumar'><img src='img/mas.jpg' width='25' alt='Sumar'></a>
                </td>
            </tr>";
    }

    // Calcular el total actualizado
    $sqlTotal = "SELECT SUM(subtotal) AS Total FROM detallePedido WHERE idPedido = ?";
    $stmtTotal = $conn->prepare($sqlTotal);
    $stmtTotal->bind_param("i", $idPedido);
    $stmtTotal->execute();
    $resultTotal = $stmtTotal->get_result();
    $filaTotal = $resultTotal->fetch_assoc();
    $total = $filaTotal['Total'] ?? 0;

    echo "  <tr>
                <td colspan='2' align='center'><strong>TOTAL</strong></td>
                <td></td>
                <td><strong>$".$total."</strong></td>
                <td align='center'>
                    <a href='imprimirComanda.php?idPedido=".$idPedido."' target='_blank' class='btn btn-success'>IMPRIMIR</a>
                </td>
            </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>";

    // Procesar inserción/actualización (agregar producto)
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $idProducto = isset($_POST['idProducto']) ? intval($_POST['idProducto']) : 0;
        $idPedidoPost = isset($_POST['idPedido']) ? intval($_POST['idPedido']) : 0;
        $nota = isset($_POST['txtNota']) ? trim($_POST['txtNota']) : '';

        // Validaciones básicas
        if ($idProducto <= 0 || $idPedidoPost !== $idPedido) {
            echo "<div class='alert alert-danger'>Datos inválidos al agregar producto</div>";
        } else {
            // Obtener precio unitario
            $sqlPrecio = "SELECT precio FROM producto WHERE idProducto = ?";
            $stmtPrecio = $conn->prepare($sqlPrecio);
            $stmtPrecio->bind_param("i", $idProducto);
            $stmtPrecio->execute();
            $resultPrecio = $stmtPrecio->get_result();

            if ($resultPrecio->num_rows > 0) {
                $precioUnitario = floatval($resultPrecio->fetch_assoc()['precio']);

                // Verificar si ya existe el detalle para sumar cantidad
                $sqlCheck = "SELECT idDetallePedido, cantidad FROM detallePedido WHERE idPedido = ? AND idProducto = ?";
                $stmtCheck = $conn->prepare($sqlCheck);
                $stmtCheck->bind_param("ii", $idPedido, $idProducto);
                $stmtCheck->execute();
                $resultCheck = $stmtCheck->get_result();

                if ($resultCheck->num_rows > 0) {
                    $filaCheck = $resultCheck->fetch_assoc();
                    $nuevaCantidad = intval($filaCheck['cantidad']) + 1;
                    $nuevoSubtotal = $precioUnitario * $nuevaCantidad;

                    $sqlUpdate = "UPDATE detallePedido SET cantidad = ?, nota = ?, subtotal = ? WHERE idDetallePedido = ?";
                    $stmtUpdate = $conn->prepare($sqlUpdate);
                    $stmtUpdate->bind_param("isdi", $nuevaCantidad, $nota, $nuevoSubtotal, $filaCheck['idDetallePedido']);
                    $stmtUpdate->execute();
                } else {
                    $subtotal = $precioUnitario; // cantidad 1
                    $sqlInsert = "INSERT INTO detallePedido (idPedido, idProducto, cantidad, nota, precioUnitario, subtotal)
                                  VALUES (?, ?, ?, ?, ?, ?)";
                    $stmtInsert = $conn->prepare($sqlInsert);
                    $uno = 1;
                    $stmtInsert->bind_param("iiisdd", $idPedido, $idProducto, $uno, $nota, $precioUnitario, $subtotal);
                    $stmtInsert->execute();
                }

                // Redirección manteniendo el filtro de categoría
                $redirCat = ($categoriaSeleccionada !== '' ? "&categoria=".$categoriaSeleccionada : "");
                echo "<script>window.location.href='carritoEditarM.php?idPedido=".$idPedido.$redirCat."';</script>";
            } else {
                echo "<div class='alert alert-danger'>Producto no encontrado</div>";
            }
        }
    }
?>
</body>
</html>