<?php
session_start();
if(!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$conexion = new mysqli("127.0.0.1", "root", "", "tecnova");

// Operaciones CRUD para Ventas - CON VERIFICACIÓN
if(isset($_POST['accion']) && $_POST['accion'] == 'insertar') {
    // Calcular total
    $producto_id = $_POST['producto_id'];
    $cantidad = $_POST['cantidad'];
    
    // Obtener precio del producto
    $sql_precio = "SELECT precio FROM productos WHERE id = ?";
    $stmt_precio = $conexion->prepare($sql_precio);
    $stmt_precio->bind_param("i", $producto_id);
    $stmt_precio->execute();
    $result_precio = $stmt_precio->get_result();
    $producto = $result_precio->fetch_assoc();
    
    $total = $producto['precio'] * $cantidad;
    
    // Insertar venta
    $sql = "INSERT INTO ventas (cliente_id, producto_id, cantidad, total) VALUES (?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("iiid", $_POST['cliente_id'], $producto_id, $cantidad, $total);
    $stmt->execute();
    
    // Actualizar stock
    $sql_stock = "UPDATE productos SET stock = stock - ? WHERE id = ?";
    $stmt_stock = $conexion->prepare($sql_stock);
    $stmt_stock->bind_param("ii", $cantidad, $producto_id);
    $stmt_stock->execute();
    
}

// Operación ELIMINAR - CON VERIFICACIÓN
if(isset($_GET['accion']) && $_GET['accion'] == 'eliminar') {
    // Primero obtener información de la venta para restaurar stock
    $sql_venta = "SELECT producto_id, cantidad FROM ventas WHERE id = ?";
    $stmt_venta = $conexion->prepare($sql_venta);
    $stmt_venta->bind_param("i", $_GET['id']);
    $stmt_venta->execute();
    $result_venta = $stmt_venta->get_result();
    $venta = $result_venta->fetch_assoc();
    
    // Restaurar stock
    $sql_restore = "UPDATE productos SET stock = stock + ? WHERE id = ?";
    $stmt_restore = $conexion->prepare($sql_restore);
    $stmt_restore->bind_param("ii", $venta['cantidad'], $venta['producto_id']);
    $stmt_restore->execute();
    
    // Eliminar venta
    $sql = "DELETE FROM ventas WHERE id=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $_GET['id']);
    $stmt->execute();
}

// Obtener datos para los selects
$clientes = $conexion->query("SELECT id, nombre FROM clientes ORDER BY nombre");
$productos = $conexion->query("SELECT id, nombre, precio, stock FROM productos WHERE stock > 0 ORDER BY nombre");

// Obtener ventas con información de cliente y producto
$ventas = $conexion->query("
    SELECT v.*, c.nombre as cliente_nombre, p.nombre as producto_nombre, p.precio as precio_unitario 
    FROM ventas v 
    LEFT JOIN clientes c ON v.cliente_id = c.id 
    LEFT JOIN productos p ON v.producto_id = p.id 
    ORDER BY v.fecha_venta DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gestión de Ventas</title>
    <style>
        .form-container { 
            background: #f5f5f5; 
            padding: 20px; 
            margin: 10px 0; 
            border-radius: 5px; 
            border-left: 4px solid #007bff;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 10px; 
            text-align: left; 
        }
        th { 
            background-color: #007bff; 
            color: white; 
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .btn { 
            padding: 6px 12px; 
            margin: 2px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }
        .btn-eliminar { 
            background: #dc3545; 
            color: white; 
        }
        .btn-guardar {
            background: #007bff;
            color: white;
        }
        select, input {
            padding: 8px;
            margin: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 250px;
        }
        .total {
            color: #007bff;
            font-weight: bold;
            font-size: 16px;
        }
        .info-venta {
            background: #e7f3ff;
            padding: 10px;
            border-radius: 4px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <h2>💰 Gestión de Ventas</h2>
    
    <!-- Formulario para Nueva Venta -->
    <div class="form-container">
        <h3>➕ Nueva Venta</h3>
        <form method="POST">
            <input type="hidden" name="accion" value="insertar">
            
            <label>Cliente:</label><br>
            <select name="cliente_id" required>
                <option value="">Seleccionar cliente</option>
                <?php while($cliente = $clientes->fetch_assoc()): ?>
                    <option value="<?php echo $cliente['id']; ?>"><?php echo $cliente['nombre']; ?></option>
                <?php endwhile; ?>
            </select>
            <br>
            
            <label>Producto:</label><br>
            <select name="producto_id" id="producto_select" required onchange="actualizarPrecio()">
                <option value="">Seleccionar producto</option>
                <?php while($producto = $productos->fetch_assoc()): ?>
                    <option value="<?php echo $producto['id']; ?>" 
                            data-precio="<?php echo $producto['precio']; ?>"
                            data-stock="<?php echo $producto['stock']; ?>">
                        <?php echo $producto['nombre']; ?> - $<?php echo number_format($producto['precio'], 2); ?> (Stock: <?php echo $producto['stock']; ?>)
                    </option>
                <?php endwhile; ?>
            </select>
            <br>
            
            <label>Cantidad:</label><br>
            <input type="number" name="cantidad" id="cantidad" min="1" value="1" required onchange="calcularTotal()">
            <br>
            
            <div class="info-venta">
                <strong>Precio unitario: $<span id="precio_unitario">0.00</span></strong><br>
                <strong>Total: $<span id="total_venta">0.00</span></strong><br>
                <span id="info_stock" style="color: #666;"></span>
            </div>
            
            <button type="submit" class="btn btn-guardar">💾 Registrar Venta</button>
        </form>
    </div>

    <!-- Lista de Ventas -->
    <h3>📋 Historial de Ventas</h3>
    <?php if($ventas && $ventas->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unit.</th>
                <th>Total</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($venta = $ventas->fetch_assoc()): ?>
            <tr>
                <td><?php echo $venta['id']; ?></td>
                <td><?php echo date('d/m/Y H:i', strtotime($venta['fecha_venta'])); ?></td>
                <td><?php echo $venta['cliente_nombre']; ?></td>
                <td><?php echo $venta['producto_nombre']; ?></td>
                <td><?php echo $venta['cantidad']; ?></td>
                <td>$<?php echo number_format($venta['precio_unitario'], 2); ?></td>
                <td class="total">$<?php echo number_format($venta['total'], 2); ?></td>
                <td>
                    <a href="ventas.php?accion=eliminar&id=<?php echo $venta['id']; ?>" 
                       class="btn btn-eliminar" 
                       onclick="return confirm('¿Eliminar esta venta? Se restaurará el stock.')">🗑️ Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No hay ventas registradas.</p>
    <?php endif; ?>

    <script>
        function actualizarPrecio() {
            const productoSelect = document.getElementById('producto_select');
            const selectedOption = productoSelect.options[productoSelect.selectedIndex];
            const precio = selectedOption.getAttribute('data-precio') || 0;
            const stock = selectedOption.getAttribute('data-stock') || 0;
            
            document.getElementById('precio_unitario').textContent = parseFloat(precio).toFixed(2);
            document.getElementById('info_stock').textContent = `Stock disponible: ${stock} unidades`;
            
            // Limitar cantidad máxima al stock disponible
            document.getElementById('cantidad').max = stock;
            
            calcularTotal();
        }
        
        function calcularTotal() {
            const precio = parseFloat(document.getElementById('precio_unitario').textContent) || 0;
            const cantidad = parseInt(document.getElementById('cantidad').value) || 0;
            const total = precio * cantidad;
            
            document.getElementById('total_venta').textContent = total.toFixed(2);
        }
        
        // Inicializar
        document.addEventListener('DOMContentLoaded', function() {
            actualizarPrecio();
        });
    </script>
</body>
</html>