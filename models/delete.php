<?php
ob_start();
include "conexion.php";
ob_clean();

$cedula = $_POST['estCedula'] ?? '';

$sqlDelete = "DELETE FROM estudiantes WHERE estCedula='$cedula'";
$result = $conn->query($sqlDelete);

header('Content-Type: application/json; charset=utf-8');
if ($result === TRUE) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["errorMsg" => $conn->error]);
}
$conn->close();
