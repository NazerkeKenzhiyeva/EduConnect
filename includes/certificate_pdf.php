<?php

require_once __DIR__ . '/../vendor/tfpdf/font/unifont/ttfonts.php';
require_once __DIR__ . '/../vendor/tfpdf/tfpdf.php';

function certificate_text(tFPDF $pdf, string $text, int $size, int $lineHeight): void
{
    $pdf->SetFont('DejaVu', 'B', $size);
    while ($size > 15 && $pdf->GetStringWidth($text) > 234) {
        $pdf->SetFontSize(--$size);
    }
    $pdf->MultiCell(237, $lineHeight, $text, 0, 'C');
}

function course_certificate_pdf(string $student, string $course, string $completionDate): string
{
    $pdf = new tFPDF('L', 'mm', 'A4');
    $pdf->SetTitle('EduConnect Certificate of Completion');
    $pdf->SetAuthor('EduConnect');
    $pdf->SetMargins(30, 20, 30);
    $pdf->SetAutoPageBreak(false);
    $pdf->AddPage();
    $pdf->AddFont('DejaVu', '', 'DejaVuSansCondensed.ttf', true);
    $pdf->AddFont('DejaVu', 'B', 'DejaVuSansCondensed-Bold.ttf', true);

    $pdf->SetDrawColor(36, 85, 181);
    $pdf->SetLineWidth(0.8);
    $pdf->Rect(12, 12, 273, 186);
    $pdf->SetLineWidth(0.25);
    $pdf->SetDrawColor(187, 204, 235);
    $pdf->Rect(16, 16, 265, 178);

    $pdf->SetTextColor(36, 85, 181);
    $pdf->SetY(28);
    $pdf->SetFont('DejaVu', 'B', 14);
    $pdf->Cell(0, 8, 'EduConnect', 0, 1, 'C');
    $pdf->SetTextColor(27, 24, 54);
    $pdf->SetFont('DejaVu', 'B', 31);
    $pdf->Cell(0, 17, 'Certificate of Completion', 0, 1, 'C');
    $pdf->SetDrawColor(36, 85, 181);
    $pdf->SetLineWidth(0.5);
    $pdf->Line(132, 60, 165, 60);

    $pdf->SetY(68);
    $pdf->SetTextColor(73, 68, 100);
    $pdf->SetFont('DejaVu', '', 13);
    $pdf->Cell(0, 9, 'This certifies that', 0, 1, 'C');
    $pdf->SetTextColor(27, 24, 54);
    certificate_text($pdf, $student, 33, 12);
    $pdf->Ln(5);
    $pdf->SetTextColor(73, 68, 100);
    $pdf->SetFont('DejaVu', '', 13);
    $pdf->Cell(0, 9, 'successfully completed all lessons in', 0, 1, 'C');
    $pdf->SetTextColor(36, 85, 181);
    certificate_text($pdf, $course, 25, 10);

    $art = __DIR__ . '/../images/certificate/';
    $pdf->Image($art . 'seal.png', 50, 144, 39);
    $pdf->Image($art . 'signature.png', 205, 149, 51);

    $pdf->SetTextColor(73, 68, 100);
    $pdf->SetFont('DejaVu', '', 10);
    $pdf->SetXY(107, 157);
    $pdf->Cell(83, 7, 'Completed on', 0, 1, 'C');
    $pdf->SetFont('DejaVu', 'B', 13);
    $pdf->SetXY(107, 164);
    $pdf->Cell(83, 9, $completionDate, 0, 1, 'C');

    $pdf->SetDrawColor(187, 204, 235);
    $pdf->SetLineWidth(0.25);
    $pdf->Line(200, 178, 261, 178);
    $pdf->SetFont('DejaVu', '', 10);
    $pdf->SetXY(200, 179);
    $pdf->Cell(61, 7, 'EduConnect team', 0, 1, 'C');
    return $pdf->Output('S');
}
