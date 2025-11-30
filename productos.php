<?php
session_start();
if(!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$conexion = new mysqli("127.0.0.1", "root", "", "tecnova");

// Operaciones CRUD para Productos - CON VERIFICACIÓN
if(isset($_POST['accion'])) {
    if($_POST['accion'] == 'insertar') {
        $sql = "INSERT INTO productos (nombre, descripcion, precio, stock, categoria) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssdis", $_POST['nombre'], $_POST['descripcion'], $_POST['precio'], $_POST['stock'], $_POST['categoria']);
        $stmt->execute();
    } elseif($_POST['accion'] == 'actualizar') {
        $sql = "UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=?, categoria=? WHERE id=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssdisi", $_POST['nombre'], $_POST['descripcion'], $_POST['precio'], $_POST['stock'], $_POST['categoria'], $_POST['id']);
        $stmt->execute();
    }
}

// Operación ELIMINAR - CON VERIFICACIÓN
if(isset($_GET['accion']) && $_GET['accion'] == 'eliminar') {
    $sql = "DELETE FROM productos WHERE id=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $_GET['id']);
    $stmt->execute();
}

// Obtener productos
$productos = $conexion->query("SELECT * FROM productos ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gestión de Productos</title>
    <style>
        .form-container { 
            background: #f5f5f5; 
            padding: 20px; 
            margin: 10px 0; 
            border-radius: 5px; 
            border-left: 4px solid #28a745;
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
            background-color: #28a745; 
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
        .btn-editar { 
            background: #ffc107; 
            color: black; 
        }
        .btn-eliminar { 
            background: #dc3545; 
            color: white; 
        }
        .btn-guardar {
            background: #28a745;
            color: white;
        }
        .btn-cancelar {
            background: #6c757d;
            color: white;
        }
        input, select, textarea {
            padding: 8px;
            margin: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 200px;
        }
        .precio {
            color: #28a745;
            font-weight: bold;
        }
        .stock-bajo {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h2>📦 Gestión de Productos</h2>
    
    <!-- Formulario para Insertar/Editar -->
    <div class="form-container">
        <h3><?php echo isset($_GET['editar']) ? '✏️ Editar' : '➕ Agregar'; ?> Producto</h3>
        <form method="POST">
            <input type="hidden" name="accion" value="<?php echo isset($_GET['editar']) ? 'actualizar' : 'insertar'; ?>">
            <input type="hidden" name="id" value="<?php echo $_GET['id'] ?? ''; ?>">
            
            <input type="text" name="nombre" placeholder="Nombre del producto" 
                   value="<?php echo $_GET['nombre'] ?? ''; ?>" required>
            
            <input type="number" name="precio" step="0.01" placeholder="Precio" 
                   value="<?php echo $_GET['precio'] ?? ''; ?>" required>
            
            <input type="number" name="stock" placeholder="Stock" 
                   value="<?php echo $_GET['stock'] ?? ''; ?>" required>
            
            <select name="categoria">
                <option value="">Seleccionar categoría</option>
                <option value="Electrónica" <?php echo (($_GET['categoria'] ?? '') == 'Electrónica') ? 'selected' : ''; ?>>Electrónica</option>
                <option value="Audio" <?php echo (($_GET['categoria'] ?? '') == 'Audio') ? 'selected' : ''; ?>>Audio</option>
                <option value="Seguridad" <?php echo (($_GET['categoria'] ?? '') == 'Seguridad') ? 'selected' : ''; ?>>Seguridad</option>
                <option value="Internet" <?php echo (($_GET['categoria'] ?? '') == 'Internet') ? 'selected' : ''; ?>>Internet</option>
                <option value="Teléfonos" <?php echo (($_GET['categoria'] ?? '') == 'Teléfonos') ? 'selected' : ''; ?>>Teléfonos</option>
            </select>
            
            <br>
            <textarea name="descripcion" placeholder="Descripción del producto" 
                      rows="3" style="width: 415px;"><?php echo $_GET['descripcion'] ?? ''; ?></textarea>
            <br>
            
            <button type="submit" class="btn btn-guardar">
                <?php echo isset($_GET['editar']) ? '🔄 Actualizar' : '💾 Guardar'; ?> Producto
            </button>
            <?php if(isset($_GET['editar'])): ?>
                <a href="productos.php" class="btn btn-cancelar">❌ Cancelar</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Lista de Productos -->
    <h3>📋 Lista de Productos</h3>
    <?php if($productos && $productos->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Categoría</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($producto = $productos->fetch_assoc()): ?>
            <tr>
                <td><?php echo $producto['id']; ?></td>
                <td><strong><?php echo $producto['nombre']; ?></strong></td>
                <td><?php echo $producto['descripcion']; ?></td>
                <td class="precio">$<?php echo number_format($producto['precio'], 2); ?></td>
                <td class="<?php echo $producto['stock'] < 10 ? 'stock-bajo' : ''; ?>">
                    <?php echo $producto['stock']; ?> unidades
                </td>
                <td><?php echo $producto['categoria']; ?></td>
                <td>
                    <a href="productos.php?editar=1&id=<?php echo $producto['id']; ?>&nombre=<?php echo urlencode($producto['nombre']); ?>&descripcion=<?php echo urlencode($producto['descripcion']); ?>&precio=<?php echo $producto['precio']; ?>&stock=<?php echo $producto['stock']; ?>&categoria=<?php echo urlencode($producto['categoria']); ?>" 
                       class="btn btn-editar">✏️ Editar</a>
                    <a href="productos.php?accion=eliminar&id=<?php echo $producto['id']; ?>" 
                       class="btn btn-eliminar" 
                       onclick="return confirm('¿Eliminar este producto?')">🗑️ Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No hay productos registrados.</p>
    <?php endif; ?>
</body>
</html>