<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ob_start();
include "conexion.php";
ob_clean();

$cedula = $_POST['estCedula'] ?? '';
$nombre = $_POST['estNombre'] ?? '';
$apellido = $_POST['estApellido'] ?? '';
$direccion = $_POST['estDireccion'] ?? '';
$telefono = $_POST['estTelefono'] ?? '';

$sqlInsert = "INSERT INTO estudiantes (estCedula, estNombre, estApellido, estDireccion, estTelefono) VALUES ('$cedula', '$nombre', '$apellido', '$direccion', '$telefono')";

$result = $conn->query($sqlInsert);

header('Content-Type: application/json; charset=utf-8');
if ($result === TRUE) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["errorMsg" => $conn->error]);
}
$conn->close();
