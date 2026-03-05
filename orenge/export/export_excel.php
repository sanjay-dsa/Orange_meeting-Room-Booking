<?php
include("../config/db.php");

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=bookings.xls");

$result = $conn->query("SELECT * FROM bookings");

echo "ID\tUser\tRoom\tDate\tStart\tEnd\n";

while($row = $result->fetch_assoc()){
    echo $row['id']."\t".$row['user_id']."\t".$row['room_id']."\t".$row['booking_date']."\t".$row['start_time']."\t".$row['end_time']."\n";
}
?>