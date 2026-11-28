<?php

include "db.php";
$result = $conn->query("select * from employee");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1 style="text-align:center">Employee Details</h1>
    <div style="display:flex; justify-content:center; ">
        <form action="csv_download.php" ><button style="background-color:green; color:white;">Export to excel</button></form>
</div>
    <div style="display:flex; justify-content:center">
        <table border="1" cellpadding="20" style="text-align:center">
        <tr style="background-color : lightblue">
            <td>Employee ID</td>
            <td>Employee Name</td>
            <td>Department</td>
            <td>Designation</td>
            <td>Salary</td>
            <td>Joining Date</td>
            <td>Email</td>
        </tr>
        <?php while($row=$result->fetch_assoc()){?>
        <tr>
            <td><?php echo $row["employee_id"];?></td>
            <td><?php echo $row["employee_name"];?></td>
            <td><?php echo $row["department"];?></td>
            <td><?php echo $row["designation"];?></td>
            <td><?php echo $row["salary"];?></td>
            <td><?php echo $row["joining_date"];?></td>
            <td><?php echo $row["email"];?></td>
        </tr>
        <?php }?>
    </table>
    </div>
</body>
</html>