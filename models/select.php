<?php

ob_start();
include "conexion.php";
ob_clean();

$sqlSelect = "SELECT * FROM estudiantes";
$result = $conn->query($sqlSelect);

$usuarios = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $usuarios[] = $row;
    }
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    "total" => count($usuarios),
    "rows" => $usuarios
]);

$conn->close();

?>