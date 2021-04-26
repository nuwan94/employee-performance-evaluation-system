<?php

require('../../common/db_connection.php');


if (isset($_GET['from']) && isset($_GET['to']) && $_GET['from'] != '') {

    // require('../../assets/plugins/fpdf/fpdf.php');
    require('../../assets/plugins/fpdf/pdf_mc_table.php');

    $from = $_GET['from'];
    $to = $_GET['to'];

    $sql = "SELECT `P`.*, `E`.`name_with_initials`,`D`.`name` AS `dept` FROM `performance_evaluation` AS `P`, `employee` AS `E`, `department` AS `D` WHERE `E`.`department`=`D`.`no` AND `P`.`emp_id`=`E`.`emp_id` AND `P`.`final_score` IS NOT NULL AND `P`.`year` BETWEEN $from AND $to";


    $pdf = new ICC_Table('P', 'mm', 'A4');
    $pdf->AliasNbPages();

    $pdf->AddPage();
    $pdf->Image('../../assets/img/letterhead.jpg', 0, 0, $pdf->GetPageWidth(), $pdf->GetPageHeight());

    $width_cell = array(55, 20, 20, 40, 35);

    $pdf->SetWidths($width_cell);
    $pdf->SetLineHeight(6);
    $pdf->SetAligns(array('', 'C', 'C', 'C', 'C', 'C', 'C'));

    $pdf->SetXY(0, 44);
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell($pdf->GetPageWidth(), 10, 'Evaluation Scores Report', 0, 0, 'C');

    $pdf->SetXY(0, 54);
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell($pdf->GetPageWidth(), 10, 'From ' . $from . ' to ' . $to, 0, 0, 'C');

    $pdf->SetXY(20, 74);
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFillColor(193, 229, 252);

    $pdf->Cell($width_cell[0], 10, 'Employee', 1, 0, 'C', true);
    $pdf->Cell($width_cell[1], 10, 'Year', 1, 0, 'C', true);
    $pdf->Cell($width_cell[2], 10, 'Quarter', 1, 0, 'C', true);
    $pdf->Cell($width_cell[3], 10, 'Department', 1, 0, 'C', true);
    $pdf->Cell($width_cell[4], 10, 'Final Score', 1, 1, 'C', true);

    $pdf->SetFont('Arial', '', 10);
    $pdf->SetFillColor(235, 236, 236);
    $fill = false;

    $pdf->SetMargin(20);
    
    foreach ($conn->query($sql) as $item) {
        $pdf->Row(array(
            $item['emp_id'] . ' ' . $item['name_with_initials'],
            $item['year'],
            'Q'.$item['quarter'],
            $item['dept'],
            $item['final_score'].'%'
        ));
    }

    $pdf->Output('', 'ICC - Evaluation Scores Report - ' . $from . ' to ' . $to);
} else {
    include_once('../../common/header.php');
    echo '<div class="alert alert-danger">Please select time period</div>';
}
