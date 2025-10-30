<?php
$mensaje = '';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    include('conexion.php');
    $usuario = $_POST["usuario"];
    $clave = $_POST["clave"];
    if (empty($usuario) || empty($clave)) {
        $mensaje = "Error: Por favor, rellena todos los campos.";
    } else {
        $hash = password_hash($clave, PASSWORD_DEFAULT);
        $db = conectar();
        try {
            $stmt = $db->prepare("INSERT INTO usuarios (usuario, password) VALUES (?, ?)");
            $stmt->execute([$usuario, $hash]);
            $mensaje = "¡Usuario registrado correctamente!";
        } catch (PDOException $e) {
            $mensaje = $e->getCode() == 23000 ? "Error: El nombre de usuario ya existe." : "Error al registrar: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html><body>
    <h2>Registro de Nuevo Usuario</h2>
    <form method="POST">
      Usuario: <input type="text" name="usuario" required><br><br>
      Contraseña: <input type="password" name="clave" required><br><br>
      <button type="submit">Registrar</button>
    </form>
    <p style="color: blue;"><?php echo $mensaje; ?></p><hr>
    <a href="login.php">Iniciar sesión</a>
</body></html>