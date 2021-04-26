<?php

require('../../common/db_connection.php');

function MultiAlignCell($pdf, $w, $h, $text, $border = 0, $ln = 0, $align = 'L', $fill = false)
{
    $x = $pdf->GetX() + $w;
    $y = $pdf->GetY();

    $pdf->MultiCell($w, $h, $text, $border, $align, $fill);

    if ($ln == 0) {
        $pdf->SetXY($x, $y);
    }
}


if (isset($_GET['from']) && isset($_GET['to']) && $_GET['from'] != '') {

    // require('../../assets/plugins/fpdf/fpdf.php');
    require('../../assets/plugins/fpdf/pdf_mc_table.php');

    $from = $_GET['from'];
    $to = $_GET['to'];

    $sql = "SELECT `P`.*, `E`.`name_with_initials` FROM `improvement_plan` AS `P`, `employee` AS `E`, `department` AS `D` WHERE `E`.`department`=`D`.`no` AND `P`.`emp_id`=`E`.`emp_id` AND `P`.`year` BETWEEN $from AND $to";

    $pdf = new ICC_Table('P', 'mm', 'A4');
    $pdf->AliasNbPages();

    $pdf->AddPage();
    $pdf->Image('../../assets/img/letterhead.jpg', 0, 0, $pdf->GetPageWidth(), $pdf->GetPageHeight());

    $width_cell = array(40, 15, 15, 25, 25, 25, 25);

    $pdf->SetWidths($width_cell);
    $pdf->SetLineHeight(5);
    $pdf->SetAligns(array('', 'C', 'C', '', '', '', ''));

    $pdf->SetXY(0, 44);
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell($pdf->GetPageWidth(), 10, 'Performance Improvement Plan', 0, 0, 'C');

    $pdf->SetXY(0, 54);
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell($pdf->GetPageWidth(), 10, 'From ' . $from . ' to ' . $to, 0, 0, 'C');

    $pdf->SetXY(20, 74);
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFillColor(193, 229, 252);

    $current_x = $pdf->GetX();
    MultiAlignCell($pdf, $width_cell[0], 15, 'Employee', 1, 0, 'C', true);
    MultiAlignCell($pdf, $width_cell[1], 15, 'Year', 1, 0, 'C', true);
    MultiAlignCell($pdf, $width_cell[2], 15, 'Quarter', 1, 0, 'C', true);
    MultiAlignCell($pdf, $width_cell[3], 5, 'Specific areas to be improved', 1, 0, 'C', true);
    MultiAlignCell($pdf, $width_cell[4], 5, 'Actions to be taken to improve', 1, 0, 'C', true);
    MultiAlignCell($pdf, $width_cell[5], 5, 'Time frame for improvement', 1, 0, 'C', true);
    MultiAlignCell($pdf, $width_cell[6], 7.5, 'Progress achieved', 1, 1, 'C', true);

    $pdf->SetFont('Arial', '', 10);
    $pdf->SetFillColor(235, 236, 236);
    $fill = false;

    $pdf->SetMargin(20);

    foreach ($conn->query($sql) as $item) {
        $pdf->Row(array(
            $item['emp_id'] . ' ' . $item['name_with_initials'],
            $item['year'],
            'Q' . $item['quarter'],
            $item['areas'],
            $item['actions'],
            $item['time_frame'],
            $item['progress']
        ));
    }

    $pdf->Output('', 'ICC - Performance Improvement Plan - ' . $from . ' to ' . $to);
} else {
    include_once('../../common/header.php');
    echo '<div class="alert alert-danger">Please select time period</div>';
}
