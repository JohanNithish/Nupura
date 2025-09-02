<?php

//update.php

$connect = new PDO('mysql:host=localhost;dbname=nupura', 'root', '');

if(isset($_POST["id"]))
{
 $query = "
 UPDATE event 
 SET appointment=:appointment, start_date=:start_event, end_date=:end_event 
 WHERE id=:id
 ";
 $statement = $connect->prepare($query);
 $statement->execute(
  array(
   ':appointment'  => $_POST['appointment'],
   ':start_event' => $_POST['start'],
   ':end_event' => $_POST['end'],
   ':id'   => $_POST['id']
  )
 );
}

?>