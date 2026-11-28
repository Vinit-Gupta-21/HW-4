<?php

include "db.php";
$result = $conn->query("select * from hospital");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1 style="text-align:center">Hospital Appointment Details</h1>
    <div style="display:flex; justify-content:center; ">
        <form action="pdf_download.php" ><button style="background-color:green; color:white;">Export to pdf</button></form>
</div>
    <div style="display:flex; justify-content:center">
        <table border="1" cellpadding="20" style="text-align:center">
        <tr style="background-color : lightblue">
            <td>Appointment ID</td>
            <td>Patient Name</td>
            <td>Doctor Name</td>
            <td>Department</td>
            <td>Appointment Date</td>
            <td>Time</td>
            <td>Status</td>
        </tr>
        <?php while($row=$result->fetch_assoc()){?>
        <tr>
            <td><?php echo $row["appointment_id"];?></td>
            <td><?php echo $row["patient_name"];?></td>
            <td><?php echo $row["doctor_name"];?></td>
            <td><?php echo $row["department"];?></td>
            <td><?php echo $row["appointment_date"];?></td>
            <td><?php echo $row["time"];?></td>
            <td><?php echo $row["status"];?></td>
        </tr>
        <?php }?>
    </table>
    </div>
</body>
</html>