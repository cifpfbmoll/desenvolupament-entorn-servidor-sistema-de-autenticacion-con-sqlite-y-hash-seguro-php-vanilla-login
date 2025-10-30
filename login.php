<?php
$mensaje = '';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    include('conexion.php');
    $usuario = $_POST["usuario"];
    $clave = $_POST["clave"];
    if (empty($usuario) || empty($clave)) {
        $mensaje = "Error: Por favor, rellena todos los campos.";
    } else {
        $db = conectar();
        $stmt = $db->prepare("SELECT password FROM usuarios WHERE usuario = ?");
        $stmt->execute([$usuario]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row && password_verify($clave, $row["password"])) {
            $mensaje = "¡Inicio de sesión correcto! Bienvenido, " . htmlspecialchars($usuario) . ".";
        } else {
            $mensaje = "Usuario o contraseña incorrectos.";
        }
    }
}
?>
<!DOCTYPE html>
<html><body>
    <h2>Inicio de Sesión</h2>
    <form method="POST">
      Usuario: <input type="text" name="usuario" required><br><br>
      Contraseña: <input type="password" name="clave" required><br><br>
      <button type="submit">Ingresar</button>
    </form>
    <p style="color: green;"><?php echo $mensaje; ?></p><hr>
    <a href="registro.php">Crear una cuenta</a>
</body></html>