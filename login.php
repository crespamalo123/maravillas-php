<?php
// Cambiamos la base de datos
$conexion = new mysqli("localhost", "root", "", "usuarios_db");
if ($conexion->connect_error) die("Error: " . $conexion->connect_error);

if (isset($_POST['email'], $_POST['password'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();
        if (password_verify($password, $usuario['password'])) {
            echo "Bienvenido, " . $usuario['nombre'] . "! <a href='index.html'>Ir a las 7 maravillas</a>";
        } else {
            echo "Contraseña incorrecta. <a href='login.html'>Intentar de nuevo</a>";
        }
    } else {
        echo "Usuario no existe. <a href='registro.html'>Regístrate</a>";
    }

    $stmt->close();
}

$conexion->close();
?>

