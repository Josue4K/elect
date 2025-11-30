<?php
session_start();
if(!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$conexion = new mysqli("127.0.0.1", "root", "", "tecnova");

// Operaciones CRUD - CON VERIFICACIÓN
if(isset($_POST['accion'])) {
    if($_POST['accion'] == 'insertar') {
        $sql = "INSERT INTO clientes (nombre, email, telefono, direccion) VALUES (?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssss", $_POST['nombre'], $_POST['email'], $_POST['telefono'], $_POST['direccion']);
        $stmt->execute();
    } elseif($_POST['accion'] == 'actualizar') {
        $sql = "UPDATE clientes SET nombre=?, email=?, telefono=?, direccion=? WHERE id=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssssi", $_POST['nombre'], $_POST['email'], $_POST['telefono'], $_POST['direccion'], $_POST['id']);
        $stmt->execute();
    }
}

// Operación ELIMINAR - CON VERIFICACIÓN
if(isset($_GET['accion']) && $_GET['accion'] == 'eliminar') {
    $sql = "DELETE FROM clientes WHERE id=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $_GET['id']);
    $stmt->execute();
}

// Obtener clientes
$clientes = $conexion->query("SELECT * FROM clientes ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gestión de Clientes</title>
    <style>
        .form-container { background: #f5f5f5; padding: 20px; margin: 10px 0; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #003366; color: white; }
        .btn { padding: 5px 10px; margin: 2px; border: none; border-radius: 3px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-editar { background: #28a745; color: white; }
        .btn-eliminar { background: #dc3545; color: white; }
        input { padding: 8px; margin: 5px; border: 1px solid #ddd; border-radius: 4px; }
        button { padding: 8px 15px; background: #003366; color: white; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>📋 Gestión de Clientes</h2>
    
    <!-- Formulario para Insertar/Editar -->
    <div class="form-container">
        <h3><?php echo isset($_GET['editar']) ? 'Editar' : 'Agregar'; ?> Cliente</h3>
        <form method="POST">
            <input type="hidden" name="accion" value="<?php echo isset($_GET['editar']) ? 'actualizar' : 'insertar'; ?>">
            <input type="hidden" name="id" value="<?php echo $_GET['id'] ?? ''; ?>">
            
            <input type="text" name="nombre" placeholder="Nombre completo" 
                   value="<?php echo $_GET['nombre'] ?? ''; ?>" required>
            <input type="email" name="email" placeholder="Email" 
                   value="<?php echo $_GET['email'] ?? ''; ?>" required>
            <input type="tel" name="telefono" placeholder="Teléfono" 
                   value="<?php echo $_GET['telefono'] ?? ''; ?>">
            <input type="text" name="direccion" placeholder="Dirección" 
                   value="<?php echo $_GET['direccion'] ?? ''; ?>">
            
            <button type="submit"><?php echo isset($_GET['editar']) ? 'Actualizar' : 'Guardar'; ?> Cliente</button>
            <?php if(isset($_GET['editar'])): ?>
                <a href="clientes.php" style="margin-left: 10px;">Cancelar</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Lista de Clientes -->
    <h3>Lista de Clientes</h3>
    <?php if($clientes->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Dirección</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($cliente = $clientes->fetch_assoc()): ?>
            <tr>
                <td><?php echo $cliente['id']; ?></td>
                <td><?php echo $cliente['nombre']; ?></td>
                <td><?php echo $cliente['email']; ?></td>
                <td><?php echo $cliente['telefono']; ?></td>
                <td><?php echo $cliente['direccion']; ?></td>
                <td>
                    <a href="clientes.php?editar=1&id=<?php echo $cliente['id']; ?>&nombre=<?php echo urlencode($cliente['nombre']); ?>&email=<?php echo urlencode($cliente['email']); ?>&telefono=<?php echo urlencode($cliente['telefono']); ?>&direccion=<?php echo urlencode($cliente['direccion']); ?>" 
                       class="btn btn-editar">Editar</a>
                    <a href="clientes.php?accion=eliminar&id=<?php echo $cliente['id']; ?>" 
                       class="btn btn-eliminar" 
                       onclick="return confirm('¿Eliminar este cliente?')">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No hay clientes registrados.</p>
    <?php endif; ?>
</body>
</html>