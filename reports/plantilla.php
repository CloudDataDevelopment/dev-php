<?php

/**
 * Plantilla para encabezado y pie de página
 * 
 * Fecha: 17/01/2023
 * Autor: Marco Robles
 * Web:   https://github.com/mroblesdev
 */

require 'fpdf/fpdf.php';

class PDF extends FPDF
{
    // Cabecera de página
    function Header()
    {
        global $nombreGrado;
        global $tituloReporte;
        $RFC = "OPECATUREX1908";
        $Address = "CTO HACIENDA DE BEGOÑA LT 1 MZA 44 NO. 1412A COL SMZ 201 FRACC HDA REAL DEL CARIBE";
        $email = "info@vazgotravel.biz | reservations@vazgotravel.biz";
        $phone = "whatsapp +52 9981205837";
        // Logo
        $this->Image("images/logo-vg.png", 25, 10, 30);

        // Arial bold 15
        $this->SetFont("Arial", "B", 12);

        // Título
        $this->Cell(25);
        $this->Cell(210, 5,  mb_convert_encoding($tituloReporte, 'ISO-8859-1', 'UTF-8'), 0, 0, "C");

        //Fecha
        $this->SetFont("Arial", "", 9);
        $this->Cell(25, 5, "Fecha: " . date("d/m/Y"), 0, 1, "C");


        //Datos empresa
        $this->Cell(0, 5, "RFC: " . $RFC, 0, 1, "C");
        $this->Cell(0, 5, "DIRECCION: " . $Address, 0, 1, "C");
        $this->Cell(0, 5, "E-MAIL: " . $email, 0, 1, "C");
        $this->Cell(0, 5, "TELEFONO: " . $nombreGrado. ", ".$phone, 0, 1, "C");

        // Salto de línea
        $this->Ln(10);
    }

    // Pie de página
    function Footer()
    {
        // Posición: a 1,5 cm del final
        $this->SetY(-15);
        // Arial italic 8
        $this->SetFont('Arial', 'I', 8);
        // Número de página
        $this->Cell(0, 10, 'Pagina ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}
