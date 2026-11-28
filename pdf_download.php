<?php

include "db.php";
require 'vendor/autoload.php';

$pdf = new TCPDF();
$pdf->AddPage();
$pdf->setFont("times","I","12");
$result =$conn->query("select * from hospital");

$html = '<table border="1" cellpadding="20" style="text-align:center">
        <tr>
            <td>Appointment ID</td>
            <td>Patient Name</td>
            <td>Doctor Name</td>
            <td>Department</td>
            <td>Appointment Date</td>
            <td>Time</td>
            <td>Status</td>
        </tr> ';

while($row=$result->fetch_assoc()){
    $html.='<tr>
            <td> '.$row["appointment_id"].'</td>
            <td> '.$row["patient_name"].'</td>
            <td> '.$row["doctor_name"].'</td>
            <td> '.$row["department"].'</td>
            <td> '.$row["appointment_date"].'</td>
            <td> '.$row["time"].'</td>
            <td> '.$row["status"].'</td>
        </tr>';
}

$html.='</table';
$pdf->writeHtml($html,true,false,true,false,'');
$pdf->output("hos_appoint.pdf","D");


?>