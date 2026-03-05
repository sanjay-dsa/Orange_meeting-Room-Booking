<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user'){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$myBookings = $conn->query("SELECT bookings.*, rooms.room_name 
                            FROM bookings 
                            JOIN rooms ON bookings.room_id = rooms.id
                            WHERE user_id=$user_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard - Orange</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg,#ff7a18,#ffb347);
        }
        .glass {
            backdrop-filter: blur(15px);
            background: rgba(255,255,255,0.2);
            border-radius: 20px;
        }
    </style>
</head>

<body class="min-h-screen p-10">

<h1 class="text-3xl text-white font-bold mb-8">🟠 User Dashboard</h1>

<a href="book.php" class="bg-white text-orange-600 px-5 py-2 rounded mb-6 inline-block">
    Book Room
</a>

<div class="glass p-6 text-white shadow-xl">
    <h2 class="text-xl font-bold mb-4">My Bookings</h2>

    <table class="w-full text-left">
        <tr class="border-b border-white">
            <th>Room</th>
            <th>Date</th>
            <th>Start</th>
            <th>End</th>
            <th>Status</th>
        </tr>

        <?php while($row = $myBookings->fetch_assoc()): ?>
        <tr class="border-b border-white">
            <td><?php echo $row['room_name']; ?></td>
            <td><?php echo $row['booking_date']; ?></td>
            <td><?php echo $row['start_time']; ?></td>
            <td><?php echo $row['end_time']; ?></td>
            <td><?php echo $row['status']; ?></td>
        </tr>
        <?php endwhile; ?>

    </table>
</div>

<br>
<a href="../logout.php" class="bg-red-500 text-white px-5 py-2 rounded">Logout</a>
<a href="calendar.php"
class="bg-white text-orange-600 px-4 py-2 rounded">

Open Booking Calendar

</a>
</body>
</html>