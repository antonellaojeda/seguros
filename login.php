<?php
$conexion = new mysqli("localhost", "root", "", "seguros_db");

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = $_POST['username'];
    $contrasena = $_POST['password'];

    $sql = "SELECT * FROM usuarios 
            WHERE usuario='$usuario' AND contrasena='$contrasena' 
            LIMIT 1";

    $resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {

    $fila = $resultado->fetch_assoc();
    $nombre = $fila['nombre'];
    $tipo = $fila['tipo_seguro'];

    echo "<script>
            window.location.href='bienvenido.php?nombre=$nombre&tipo=$tipo';
          </script>";
} else {
        echo "<script>
                alert('Usuario o contraseña incorrectos');
                window.location.href='login.html';
              </script>";
    }
}
?>
