<?php
$conexion = new mysqli("localhost", "root", "", "seguros_db");

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = $_POST['usuario'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];
    $tipo_seguro = $_POST['tipo_seguro'];

    $sql = "INSERT INTO usuarios (usuario, nombre, apellido, correo, contrasena, tipo_seguro)
            VALUES ('$usuario', '$nombre', '$apellido', '$correo', '$contrasena', '$tipo_seguro')";

    if ($conexion->query($sql) === TRUE) {
        echo "<script>
                alert('Registro exitoso');
                window.location.href='login.html';
              </script>";
    } else {
        echo "Error: " . $conexion->error;
    }

    $conexion->close();
}
?>
