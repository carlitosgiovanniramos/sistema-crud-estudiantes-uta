<?php

include "models/conexion.php";
require "fpdf186/fpdf.php";

$idVenta = $_GET['id'];

$pdf = new FPDF();
$pdf->AddPage();

$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'FACTURA DE COMPRA',0,1,'C');

$pdf->Ln(5);

$sqlVenta = "SELECT * FROM ventas WHERE id='$idVenta'";
$resVenta = $conn->query($sqlVenta);
$venta = $resVenta->fetch_assoc();

$pdf->SetFont('Arial','',12);
$pdf->Cell(40,10,'Numero de venta: '.$venta['id'],0,1);
$pdf->Cell(40,10,'Fecha: '.$venta['fecha'],0,1);

$pdf->Ln(5);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(80,10,'Producto',1);
$pdf->Cell(30,10,'Cantidad',1);
$pdf->Cell(40,10,'Precio',1);
$pdf->Cell(40,10,'Subtotal',1);
$pdf->Ln();

$sqlDetalle = "SELECT p.nombre, p.precio, d.cantidad, d.subtotal
               FROM detalle_venta d
               INNER JOIN productos p ON d.producto_id = p.id
               WHERE d.venta_id='$idVenta'";

$resDetalle = $conn->query($sqlDetalle);

$pdf->SetFont('Arial','',12);

while($fila = $resDetalle->fetch_assoc()){

    $pdf->Cell(80,10,$fila['nombre'],1);
    $pdf->Cell(30,10,$fila['cantidad'],1);
    $pdf->Cell(40,10,'$'.number_format($fila['precio'],2),1);
    $pdf->Cell(40,10,'$'.number_format($fila['subtotal'],2),1);
    $pdf->Ln();
}

$pdf->SetFont('Arial','B',12);
$pdf->Cell(150,10,'TOTAL',1);
$pdf->Cell(40,10,'$'.number_format($venta['total'],2),1);

$pdf->Output();

?>