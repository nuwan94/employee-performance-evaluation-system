<?php

require('../../common/db_connection.php');


if (isset($_GET['id']) && $_GET['id'] != '') {

    require('../../assets/plugins/fpdf/pdf_mc_table.php');

    $vid = $_GET['id'];

    $sql = "SELECT `A`.*, `E`.* FROM `announcement` AS `V`, `applicants` AS `A`, `employee` AS `E` WHERE `A`.`vacancy_id`=`V`.`vacancy_id` AND `A`.`emp_id`=`E`.`emp_id` AND `V`.`vacancy_id`='$vid'";

    $pdf = new ICC_Table('P', 'mm', 'A4');
    $pdf->AliasNbPages();

    $pdf->AddPage();
    $pdf->Image('../../assets/img/letterhead.jpg', 0, 0, $pdf->GetPageWidth(), $pdf->GetPageHeight());

    $width_cell = array(50, 50, 40, 30);

    $pdf->SetWidths($width_cell);
    $pdf->SetLineHeight(7);
    $pdf->SetAligns(array('', 'C', 'C', 'C', 'C'));

    $pdf->SetXY(0, 44);
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell($pdf->GetPageWidth(), 10, 'Promotion Applicants Report', 0, 0, 'C');

    $pdf->SetXY(0, 54);
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell($pdf->GetPageWidth(), 10, 'Vacancy ID : ' . $vid, 0, 0, 'C');

    $pdf->SetXY(20, 74);
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFillColor(193, 229, 252);

    $pdf->Cell($width_cell[0], 10, 'Employee', 1, 0, 'C', true);
    $pdf->Cell($width_cell[1], 10, 'Current Job', 1, 0, 'C', true);
    $pdf->Cell($width_cell[2], 10, 'Date', 1, 0, 'C', true);
    $pdf->Cell($width_cell[3], 10, 'Status', 1, 1, 'C', true);

    $pdf->SetFont('Arial', '', 10);
    $pdf->SetFillColor(235, 236, 236);
    $fill = false;

    $pdf->SetMargin(20);

    foreach ($conn->query($sql) as $item) {
        $pdf->Row(array(
            $item['emp_id'] . ' ' . $item['name_with_initials'],
            $item['job_title'],
            $item['apply_date'],
            ($item['applicant_status'] != 0) ? (($item['applicant_status'] == 1) ? 'Accepted' : 'Rejected') : 'pending'
        ));
    }

    $pdf->Output('', 'ICC - Promotion Applicants Report - ' . $vid);
} else {
    include_once('../../common/header.php');
    echo '<div class="alert alert-danger">Please select a vacancy id from list.</div>';
}
