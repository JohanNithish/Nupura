<?php

//load.php
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');
$connect = new PDO('mysql:host=localhost;dbname=nupura', 'root', '');

$data = array();

$query = "SELECT * FROM event ORDER BY id";

$statement = $connect->prepare($query);

$statement->execute();

$result = $statement->fetchAll();

foreach($result as $row)
{

$StartDate = date('Y-m-d', strtotime($row["start_date"]));

$Status = $row["status"];

if($currentDate <=  $StartDate ){
$Color ='#00a013';
$BColor ='#00a013';
}else{
$Color ='#df0000';
$BColor ='#df0000'; 
}
if($Status != 'Booked'){
$Color ='#00a013';
$BColor ='#00a013';
}else{
$Color ='#df0000';
$BColor ='#df0000'; 	
}
$data[] = array(
'id'   => $row["id"],
'title'   => $row["time"],
'appointment'   => $row["appointment"],
'time'   => $row["time"],
'Status'   => $Status,
'Name'   => $row["name"],
'Mobile'   => $row["mobile"],
'Email'   => $row["email"],
'start'   => $row["start_date"],
'end'   => $row["end_date"],
'backgroundColor' => $Color,
'borderColor' => $BColor
);
}

echo json_encode($data);

?>