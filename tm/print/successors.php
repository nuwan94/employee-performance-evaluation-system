<?php

require('../../common/db_connection.php');
require('../../common/meta.php');
require_once('../../utils/date-utils.php');

require('../../assets/plugins/fpdf/pdf_mc_table.php');



$sql = "SELECT `E`.*, AVG(`P`.`final_score`) AS `avg` FROM `employee` AS `E`, `performance_evaluation` AS `P` WHERE `E`.`department`!=0 AND `E`.`emp_id` = `P`.`emp_id` AND `P`.`final_score` IS NOT NULL GROUP BY `P`.`emp_id`";


$pdf = new ICC_Table('P', 'mm', 'A4');
$pdf->AliasNbPages();

$pdf->AddPage();
$pdf->Image('../../assets/img/letterhead.jpg', 0, 0, $pdf->GetPageWidth(), $pdf->GetPageHeight());

$width_cell = array(55, 40, 40, 35);

$pdf->SetWidths($width_cell);
$pdf->SetLineHeight(6);
$pdf->SetAligns(array('', 'C', 'C', 'C', 'C', 'C', 'C'));

$pdf->SetXY(0, 44);
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell($pdf->GetPageWidth(), 10, 'Successor Report', 0, 0, 'C');

$pdf->SetXY(20, 64);
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(193, 229, 252);

$pdf->Cell($width_cell[0], 10, 'Employee', 1, 0, 'C', true);
$pdf->Cell($width_cell[1], 10, 'Service', 1, 0, 'C', true);
$pdf->Cell($width_cell[2], 10, 'Department', 1, 0, 'C', true);
$pdf->Cell($width_cell[3], 10, 'Final Score', 1, 1, 'C', true);

$pdf->SetFont('Arial', '', 10);
$pdf->SetFillColor(235, 236, 236);
$fill = false;

$pdf->SetMargin(20);

foreach ($conn->query($sql) as $item) {
    $pdf->Row(array(
        $item['emp_id'] . ' ' . $item['name_with_initials'],
        time_elapsed_string($item['date_joined']),
        $meta_departments[$item['department']]['name'],
        $item['avg'] . '%'
    ));
}

$pdf->Output('', 'ICC - Successor Report');
