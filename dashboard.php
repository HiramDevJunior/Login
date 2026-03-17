<?php
session_start();

// Si no hay sesión, mandarlo al login
if (!isset($_SESSION['rol'])) {
    header("Location: index.php");
    exit();
}

$nombre = $_SESSION['usuario'];
$rol = $_SESSION['rol'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>Dashboard - <?php echo $rol; ?></title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .nav { background: #333; color: white; padding: 10px; border-radius: 5px; }
        .content { margin-top: 20px; border: 1px solid #ddd; padding: 20px; }
    </style>
</head>
<body>
    <div class="nav">
        <span>Bienvenido, <strong><?php echo $nombre; ?></strong> | Rol: <?php echo $rol; ?></span>
        <a href="logout.php" style="color: #ff4d4d; float: right;">Cerrar Sesión</a>
    </div>

    <div class="content">
        <?php if ($rol == 'Administrador'): ?>
            <h2>Panel de Control Total</h2>
            <p>Aquí puedes gestionar inventario de procesadores, gráficas y usuarios.</p>
            <ul><li>Ver reportes de ventas mensuales</li><li>Editar Stock</li></ul>

        <?php elseif ($rol == 'Vendedor'): ?>
            <h2>Gestión de Ventas</h2>
            <p>Registrar nueva venta de componentes.</p>
            <button>Nueva Venta</button>

        <?php else: ?>
            <h2>Catálogo de Productos</h2>
            <p>¡Hola! Revisa nuestras ofertas en memorias RAM y SSD.</p>
            <div style="display: flex; gap: 10px;">
                <div style="border: 1px solid #ccc; padding: 10px;">RTX 4060 - $300</div>
                <div style="border: 1px solid #ccc; padding: 10px;">Ryzen 5 5600 - $150</div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>