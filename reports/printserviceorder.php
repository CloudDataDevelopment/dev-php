<?php

/**
 * Reporte en PDF con FPDF v2.0
 * 
 * Fecha: 17/01/2023.  
 * Autor: Marco Robles / JOSÉ TORRES
 * Web:   https://github.com/mroblesdev 
 * WEB : clouddatapage.com
 */

require "conexion.php";
require "plantilla.php";

if (!empty($_POST)) {

    $idGrado = mysqli_escape_string($mysqli, $_POST['iduser']);

    $sqlGrado = "SELECT * FROM Authentication WHERE phone = $idGrado";
    $resultadoGrado = $mysqli->query($sqlGrado);
    $row_grado = $resultadoGrado->fetch_assoc();
    $nombreGrado = $row_grado['phone'];

    $docto = "ORDEN DE SERVICIOS VAZGO TRAVEL CANCÚN";
    $tituloReporte = "OPERADORA TURISTICA VAZGOTRAVEL P.";
    $date= $_POST['date'];
    $sql = "SELECT * FROM so_pdf WHERE date = '".$date."' ";
    $resultado = $mysqli->query($sql);

    $pdf = new PDF("L", "mm", "letter");
    $pdf->SetTitle($tituloReporte);
    $pdf->SetAuthor('CLOUD DATA PAGE');
    $pdf->AliasNbPages();
    $pdf->SetMargins(8, 8, 8);
    $pdf->AddPage();

    $pdf->SetFont("Arial", "B", 9);

    $pdf->Cell(10, 5, "SERV", 1, 0, "C");
    $pdf->Cell(20, 5, "FECHA", 1, 0, "C");
    $pdf->Cell(10, 5, "HORA", 1, 0, "C");
    $pdf->Cell(20, 5, "OPERADOR", 1, 0, "C");
    $pdf->Cell(20, 5, "UNIDAD", 1, 0, "C");
    $pdf->Cell(40, 5, "ORIGEN", 1, 0, "C");
    $pdf->Cell(30, 5, "SERVICIO", 1, 0, "C");
    $pdf->Cell(50, 5, "AGENCIA", 1, 0, "C");
    $pdf->Cell(50, 5, "CLIENTE", 1, 0, "C");
    $pdf->Cell(10, 5, "PAX", 1, 1, "C");
/*$pdf->Cell(50, 5, $date, 1, 1, "C");
$pdf->Cell(50, 5,  $idGrado, 1, 1, "C");
$pdf->Cell(50, 5,  $nombreGrado, 1, 1, "C");*/

    $pdf->SetFont("Arial", "", 8);

    while ($fila = $resultado->fetch_assoc()) {
        $pdf->Cell(10, 5, $fila['num_srv'], 1, 0, "C");
        $pdf->Cell(20, 5, $fila['date'], 1, 0, "C");
        $pdf->Cell(10, 5, $fila['hour'], 1, 0, "C");
        $pdf->Cell(20, 5, $fila['driver'], 1, 0, "C");
        //$pdf->Cell(40, 5, mb_convert_encoding($fila['nombre'], 'ISO-8859-1', 'UTF-8'), 1, 0, "C");
        $pdf->Cell(20, 5, $fila['vehicule'], 1, 0, "C");
        $pdf->Cell(40, 5, $fila['origin'], 1, 0, "C");
        //$pdf->Cell(30, 5, $nombreGrado, 1, 0, "C");
        $pdf->Cell(30, 5, $fila['service'], 1, 0, "C");
        $pdf->Cell(50, 5, $fila['agency'], 1, 0, "C");
        $pdf->Cell(50, 5, $fila['customer'], 1, 0, "C");
        $pdf->Cell(10, 5, $fila['pax'], 1, 1, "C");
    }

    $pdf->Output('I', $tituloReporte . '.pdf');
}
