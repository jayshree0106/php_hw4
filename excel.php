<?php
include 'db.php';
header('content-type:text/csv');
header('content-disposition:attachment;filename=emp.csv');
$output=fopen("php://output","w");
fputcsv($output,array('ID','ENAME','DEPT','DESIGNATION','SALARY','DOB','EMAIL'));
$result=$conn->query('select*from employee');
while($row=$result->fetch_assoc()){
    fputcsv($output,$row);
}

?>