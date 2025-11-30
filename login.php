<?php
session_start();
if(isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = trim($_POST['user_login']);
    $password = trim($_POST['pass_login']);
    
    if(empty($usuario) || empty($password)) {
        $error = "Complete todos los campos";
    } else {
        $conexion = new mysqli("127.0.0.1", "root", "", "tecnova");
        
        if($conexion->connect_error) {
            $error = "Error de conexión";
        } else {
            $sql = "SELECT * FROM usuarios WHERE usuario = ? AND password = ?";
            $stmt = $conexion->prepare($sql);
            
            if($stmt) {
                $stmt->bind_param("ss", $usuario, $password);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if($result->num_rows > 0) {
                    $user_data = $result->fetch_assoc();
                    $_SESSION['usuario'] = $user_data['usuario'];
                    $_SESSION['nombre'] = $user_data['nombre'];
                    header("Location: index.php");
                    exit();
                } else {
                    $error = "Usuario o contraseña incorrectos";
                }
                $stmt->close();
            }
            $conexion->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TechNova</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            background: white;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            width: 300px;
        }
        .login-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .login-header h2 {
            color: #003366;
            margin: 0 0 5px 0;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }
        .btn-login {
            width: 100%;
            background-color: #003366;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        .error-message {
            color: red;
            text-align: center;
            margin-bottom: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h2>Iniciar Sesión</h2>
            <p>TechNova - Electrónica y Tecnología</p>
        </div>
        
        <?php if(!empty($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" autocomplete="off" id="loginForm">
            <div class="form-group">
                <input type="text" name="user_login" placeholder="Usuario" required autocomplete="new-username">
            </div>
            
            <div class="form-group">
                <input type="password" name="pass_login" placeholder="Contraseña" required autocomplete="new-password">
            </div>
            
            <button type="submit" class="btn-login">Ingresar</button>
        </form>
    </div>

    <script>
        // JavaScript para limpiar cualquier autocompletado
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('loginForm').reset();
        });
    </script>
</body>
</html>