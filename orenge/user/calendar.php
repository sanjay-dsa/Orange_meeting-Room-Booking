<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

// Fetch bookings
$bookings = $conn->query("
SELECT b.id,r.room_name,b.booking_date,b.start_time,b.end_time
FROM bookings b
JOIN rooms r ON b.room_id=r.id
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Room Booking Calendar</title>

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<style>

body{
background:linear-gradient(135deg,#ff7a18,#ffb347);
}

.glass{
background:rgba(255,255,255,0.2);
backdrop-filter:blur(20px);
border-radius:20px;
padding:20px;
}

</style>

</head>

<body class="p-10">

<h1 class="text-white text-3xl font-bold mb-6">
🟠 Meeting Room Calendar
</h1>

<div class="glass">

<div id="calendar"></div>

</div>

<script>

document.addEventListener('DOMContentLoaded', function() {

var calendarEl = document.getElementById('calendar');

var calendar = new FullCalendar.Calendar(calendarEl, {

initialView: 'dayGridMonth',

events: [

<?php while($row=$bookings->fetch_assoc()){ ?>

{
title: "<?php echo $row['room_name']; ?>",
start: "<?php echo $row['booking_date']; ?>T<?php echo $row['start_time']; ?>",
end: "<?php echo $row['booking_date']; ?>T<?php echo $row['end_time']; ?>"
},

<?php } ?>

],

dateClick: function(info) {

window.location.href="book.php?date="+info.dateStr;

}

});

calendar.render();

});

</script>

</body>
</html>