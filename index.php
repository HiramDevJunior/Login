<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['correo'];
    $pass = $_POST['password'];

    // Leer el archivo JSON
    $usuarios = json_decode(file_get_contents("usuarios.json"), true);
    $encontrado = false;

    foreach ($usuarios as $u) {
        if ($u['correo'] === $correo && $u['password'] === $pass) {
            // Crear la sesión
            $_SESSION['usuario'] = $u['nombre'];
            $_SESSION['rol'] = $u['rol'];
            
            header("Location: dashboard.php");
            exit();
        }
    }
    $error = "Credenciales incorrectas o no cumplen el formato.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>Login - Componentes PC</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; padding-top: 50px; background: #f4f4f4; }
        .login-card { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input { display: block; width: 100%; margin-bottom: 10px; padding: 8px; }
        .error { color: red; font-size: 0.8rem; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Iniciar Sesión</h2>
        <form method="POST">
            <input type="email" name="correo" placeholder="Correo electrónico" required>
            
            <input type="password" name="password" placeholder="Contraseña" 
                   pattern="^[A-Z](?=.*[a-z])(?=.*\d)(?=.*[\W_]).{7,}$" 
                   title="Debe iniciar con Mayúscula, tener un número, una minúscula, un carácter especial y min. 8 caracteres" required>
            
            <button type="submit">Entrar</button>
        </form>
        <?php if($error) echo "<p class='error'>$error</p>"; ?>
    </div>
</body>
</html>