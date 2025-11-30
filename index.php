<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechNova - Electrónica y Tecnología</title>
    <style>
        body { margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4; }
        header { background-color: #003366; color: white; padding: 1rem; text-align: center; position: relative; }
        header h1 { margin: 0; font-size: 2rem; }
        .user-info { position: absolute; top: 10px; right: 20px; color: white; background: rgba(0,0,0,0.3); padding: 8px 15px; border-radius: 4px; font-size: 14px; }
        .user-info a { color: white; text-decoration: none; }
        .user-info a:hover { text-decoration: underline; }
        nav { background-color: #0056b3; padding: 0.5rem; }
        .menu { list-style: none; margin: 0; padding: 0; display: flex; justify-content: center; flex-wrap: wrap; }
        .menu li { position: relative; margin: 0 5px; }
        .menu li a { color: white; text-decoration: none; padding: 10px 15px; display: block; border-radius: 4px; transition: background-color 0.3s; }
        .menu li a:hover { background-color: rgba(255,255,255,0.2); }
        .submenu ul { display: none; position: absolute; background-color: white; min-width: 200px; box-shadow: 0 8px 16px rgba(0,0,0,0.2); z-index: 1000; border-radius: 4px; }
        .submenu:hover ul { display: block; }
        .submenu ul li { margin: 0; }
        .submenu ul li a { color: #333; padding: 10px; border-bottom: 1px solid #eee; }
        .submenu ul li a:hover { background-color: #f0f0f0; }
        .menu li a.login-link { background-color: #003366; color: white; border-radius: 4px; padding: 8px 12px; margin: 0 2px; font-weight: bold; }
        .menu li a.crud-link { background-color: #28a745; color: white; border-radius: 4px; padding: 8px 12px; margin: 0 2px; font-weight: bold; }
        .menu li a.login-link:hover { background-color: #002244; }
        .menu li a.crud-link:hover { background-color: #218838; }
        .barra-lateral { background-color: #e9ecef; padding: 20px; margin: 10px; border-radius: 5px; border-left: 4px solid #ffc107; }
        .barra-lateral h3 { color: #333; margin-top: 0; }
        main { margin: 20px; }
        iframe { width: 100%; height: 80vh; border: none; border-radius: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        footer { background-color: #003366; color: white; text-align: center; padding: 1rem; margin-top: 20px; }
        @media (max-width: 768px) { .menu { flex-direction: column; } .menu li { margin: 2px 0; } .user-info { position: static; text-align: center; margin-top: 10px; } }
    </style>
</head>
<body>
    <header>
        <h1>Electrónica y Tecnología</h1>
        <div class="user-info">
            <?php if(isset($_SESSION['usuario'])): ?>
                Bienvenido <strong><?php echo $_SESSION['nombre'] ?? $_SESSION['usuario']; ?></strong> | 
                <a href="logout.php">Cerrar Sesión</a>
            <?php endif; ?>
        </div>
    </header>

    <nav>
        <ul class="menu">
            <li><a href="inic.html" target="contenido">Inicio</a></li>
            <li class="submenu">
                <a href="#">¿Quiénes somos?</a>
                <ul>
                    <li><a href="historia.html" target="contenido">Historia</a></li>
                    <li><a href="mision.html" target="contenido">Misión</a></li>
                    <li><a href="vision.html" target="contenido">Visión</a></li>
                    <li><a href="valores.html" target="contenido">Valores</a></li>
                </ul>
            </li>
            <li class="submenu">
                <a href="#">Servicios</a>
                <ul>
                    <li><a href="telef.html" target="contenido">Teléfonos</a></li>
                    <li><a href="segurid.html" target="contenido">Seguridad</a></li>
                    <li><a href="inter.html" target="contenido">Internet</a></li>
                    <li><a href="audi.html" target="contenido">Audio</a></li>
                </ul>
            </li>
            <li><a href="ofert.html" target="contenido">Ofertas</a></li>
            <li><a href="contacto.html" target="contenido">Contáctanos</a></li>
            
            <?php if(isset($_SESSION['usuario'])): ?>
                <li><a href="clientes.php" target="contenido" class="crud-link">📋 Clientes</a></li>
                <li><a href="productos.php" target="contenido" class="crud-link">📦 Productos</a></li>
                <li><a href="ventas.php" target="contenido" class="crud-link">💰 Ventas</a></li>
            <?php else: ?>
                <li><a href="login.php" class="login-link">🔐 Iniciar Sesión</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <aside class="barra-lateral">
        <h3>Ofertas Especiales</h3>
        <p>Descuentos en distintos productos seleccionados.</p>
    </aside>

    <main>
        <iframe name="contenido" src="inic.html"></iframe>
    </main>

    <footer>
        <p>&copy; 2025 TechNova. Todos los derechos reservados.</p>
    </footer>
</body>
</html>