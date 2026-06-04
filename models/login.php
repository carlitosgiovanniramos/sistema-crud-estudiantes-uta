<?php

session_start();

include "conexion.php";

$usuario = $_POST['usuario'];
$clave = $_POST['clave'];

$sql = "SELECT * FROM usuarios
        WHERE usuario='$usuario'
        AND clave='$clave'";

$res = $conn->query($sql);

if($res->num_rows > 0){

    $fila = $res->fetch_assoc();

    $_SESSION['usuario'] = $fila['usuario'];
    $_SESSION['perfil'] = $fila['perfil'];
}

header("Location: ../index.php?opcion=servicios");
exit();

?>