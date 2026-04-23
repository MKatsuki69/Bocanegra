<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito</title>
</head>
<body> 
    <?php
        include("includes/navBar2.php");
    ?>
    <div class="container">
        <div class="row justify-content-between">
            <div class='col-12 col-md-5'>      
                <?php
                    include_once "includes/conexion.php";
                    $sql="SELECT * FROM `pedido` WHERE DATE(fechaHora) like CURDATE() ORDER BY `idPedido` DESC LIMIT 1";
                    $stmt=$conn-> query($sql);
                    $fila=$stmt->fetch_assoc();
                    $idPedido=$fila['idPedido'];
                    if (!$idPedido) {
                        echo "<script>alert('Pedido no especificado');window.history.back();</script>";
                        exit;
                    }
                    echo "<h3>Pedido #$idPedido</h3>";
                ?>  

                <!-- Filtro por categoría -->
                <?php
                    // Obtener categorías
                    $sql = "SELECT * FROM categoria ORDER BY nombreC ASC";
                    $categorias = $conn->query($sql);

                    // Verificar si se seleccionó una categoría
                    $categoriaSeleccionada = isset($_GET['categoria']) ? $_GET['categoria'] : '';

                    echo "<form method='GET' action='carritoM.php'>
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
                ?>

                <table class="table table-striped-columns">
                    <tr>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Nota</th>
                    </tr>
                    <?php 
                        // Consulta de productos filtrados
                        $sql="SELECT p.idProducto, p.nombre, p.descripcion, p.precio, c.nombreC  
                              FROM producto p 
                              INNER JOIN categoria c ON p.idCategoria = c.idCategoria";

                        if ($categoriaSeleccionada != '') {
                            $sql .= " WHERE p.idCategoria = $categoriaSeleccionada";
                        }

                        $sql .= " ORDER BY c.nombreC DESC;";
                        $stmt=$conn-> query($sql);

                        while($fila = $stmt->fetch_assoc()){
                            echo "<tr>
                                <td>".$fila['nombre']."</td>
                                <td>$".$fila['precio']."</td>
                                <form action='carritoM.php' method='post'>
                                    <td><input type='text' name='txtNota'></td>
                                    <input type='hidden' name='idPedido' value='".$idPedido."'>
                                    <input type='hidden' name='idProducto' value='".$fila['idProducto']."'>
                                    <td><button type='submit'><img src='img/agregarCarrito.jpg' width=35></button></td>
                                </form>
                            </tr>";
                        }
                    ?>
                </table>
            </div>
            <div class='col-12 col-md-6'>
                <h3>Resumen del Pedido</h3>
                <table class="table table-striped-columns">
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Nota</th>
                        <th>Precio Unitario</th>
                        <th>Subtotal</th>
                        <th>Acciones</th>
                    </tr>
                    <?php
                        $sql="SELECT dP.idDetallePedido ,p.nombre, dP.cantidad, dP.nota, dP.precioUnitario, dP.subtotal  
                              FROM detallepedido dP 
                              INNER JOIN producto p ON dP.idProducto = p.idProducto  
                              WHERE idPedido = $idPedido";
                        $stmt=$conn-> query($sql);
                        while($fila=$stmt->fetch_assoc()){
                            echo" <tr>
                            <td>".$fila['nombre']."</td>
                            <td>".$fila['cantidad']."</td>
                            <td>".$fila['nota']."</td>
                            <td>$".$fila['precioUnitario']."</td> 
                            <td>$".$fila['subtotal']."</td>
                            <td> 
                                <a href='restarProductoM.php?idDetallePedido=".$fila['idDetallePedido']."'><img src='img/menos.jpg' width=35> </a>
                                <a href='sumarProductoM.php?idDetallePedido=".$fila['idDetallePedido']."'><img src='img/mas.jpg' width=35> </a>
                            </td>
                            </tr>";
                        }
                        $sql="SELECT SUM(subtotal) as Total FROM `detallePedido` where idPedido = $idPedido ";
                        $stmt=$conn-> query($sql);
                        $fila=$stmt->fetch_assoc();
                        $total=$fila['Total'];
                        if (!$idPedido) {
                            echo "<script>alert('Pedido no especificado');window.history.back();</script>";
                            exit;
                        }
                        echo "<tr>
                                <td colspan='3' align='center'>TOTAL</td>
                                <td></td>
                                <td>$".$total."</td>
                                <td align='center'>
                                    <a href='imprimirComanda.php?idPedido=".$idPedido."' target='_blank'  
                                    class='btn btn-success'>IMPRIMIR</a>
                                </td>
                            </tr>";

                        // Procesar inserción/actualización de productos en el pedido
                        if ($_SERVER["REQUEST_METHOD"] == "POST") {
                            $idProducto = $_POST['idProducto'];
                            $idPedido   = $_POST['idPedido'];
                            $nota       = $_POST['txtNota'];

                            // Obtener precio unitario del producto
                            $sql = "SELECT precio FROM producto WHERE idProducto = $idProducto";
                            $stmt = $conn->query($sql);
                            $fila = $stmt->fetch_assoc();
                            $precioUnitario = $fila['precio'];

                            // Verificar si el producto ya existe en el pedido
                            $sql = "SELECT idDetallePedido, cantidad, subtotal  
                                    FROM detallepedido  
                                    WHERE idPedido = $idPedido AND idProducto = $idProducto";
                            $stmt = $conn->query($sql);

                            if ($stmt->num_rows > 0) {
                                // Ya existe → actualizar cantidad y subtotal
                                $fila = $stmt->fetch_assoc();
                                $nuevaCantidad = $fila['cantidad'] + 1;
                                $nuevoSubtotal = $precioUnitario * $nuevaCantidad;

                                $sql = "UPDATE detallepedido  
                                        SET cantidad = $nuevaCantidad, nota = '$nota', subtotal = $nuevoSubtotal  
                                        WHERE idDetallePedido = ".$fila['idDetallePedido'];
                            } else {
                                // No existe → insertar nuevo registro
                                $subtotal = $precioUnitario * 1;
                                $sql = "INSERT INTO detallepedido (idPedido, idProducto, cantidad, nota, precioUnitario, subtotal)  
                                        VALUES ($idPedido, $idProducto, 1, '$nota', $precioUnitario, $subtotal)";
                            }

                            if ($conn->query($sql) === TRUE) {
                                echo "<script>window.location.href='carritoM.php';</script>";
                            } else {
                                echo "<script>alert('Error: " . $conn->error . "');window.history.back();</script>";
                            }
                        }
                    ?>
                </table>
            </div>
        </div>
    </div>
</body>
</html>