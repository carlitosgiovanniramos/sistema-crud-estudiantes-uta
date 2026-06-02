<?php
include "models/conexion.php";
require "fpdf186/fpdf.php";

$sqlSelect = "SELECT estCedula, estNombre, estApellido, estDireccion, estTelefono FROM estudiantes";
$result = $conn->query($sqlSelect);

$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12);

$pdf->Cell(0, 10, 'Reporte de Estudiantes', 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(35, 8, 'Cedula', 1);
$pdf->Cell(45, 8, 'Nombre', 1);
$pdf->Cell(45, 8, 'Apellido', 1);
$pdf->Cell(90, 8, 'Direccion', 1);
$pdf->Cell(35, 8, 'Telefono', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 9);
if ($result && $result->num_rows > 0) {
	while ($row = $result->fetch_assoc()) {
		$pdf->Cell(35, 8, $row['estCedula'], 1);
		$pdf->Cell(45, 8, $row['estNombre'], 1);
		$pdf->Cell(45, 8, $row['estApellido'], 1);
		$pdf->Cell(90, 8, $row['estDireccion'], 1);
		$pdf->Cell(35, 8, $row['estTelefono'], 1);
		$pdf->Ln();
	}
}

$conn->close();

$pdf->Output('I', 'reporte_estudiantes.pdf');
?>
