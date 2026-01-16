<?php
   
   $host = 'localhost';
   $username = 'root';
   $password = '';
   $dbname = 'pos_db';

   $conn = new mysqli($host, $username, $password, $dbname);

   if ($conn->connect_error) {
       die("Connection failed: " . $conn->connect_error);
   }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="sales_report.css">
    <title>Sales Report</title>
</head>
<body>
    

 <h4>This is the Sales Report Page</h4>

</body>
</html>