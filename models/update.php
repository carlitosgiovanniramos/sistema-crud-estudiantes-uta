<?php
ob_start();
include "conexion.php";
ob_clean();

$cedula    = $_POST['estCedula'] ?? '';
$nombre    = $_POST['estNombre'] ?? '';
$apellido  = $_POST['estApellido'] ?? '';
$direccion = $_POST['estDireccion'] ?? '';
$telefono  = $_POST['estTelefono'] ?? '';

$sqlUpdate = "UPDATE estudiantes SET estNombre='$nombre', estApellido='$apellido', estDireccion='$direccion', estTelefono='$telefono' WHERE estCedula='$cedula'";
$result = $conn->query($sqlUpdate);

header('Content-Type: application/json; charset=utf-8');
if ($result === TRUE) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["errorMsg" => $conn->error]);
}
$conn->close();
