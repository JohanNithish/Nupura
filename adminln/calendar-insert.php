<?php

//insert.php

$connect = new PDO('mysql:host=localhost;dbname=nupura', 'root', '');

if(isset($_POST["appointment"]))
{
 $query = "
 INSERT INTO event 
 (appointment, start_date, end_date) 
 VALUES (:appointment, :start_event, :end_event)
 ";
 $statement = $connect->prepare($query);
 $statement->execute(
  array(
   ':appointment'  => $_POST['appointment'],
   ':start_event' => $_POST['start'],
   ':end_event' => $_POST['end']
  )
 );
}


?>