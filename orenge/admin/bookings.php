<?php
session_start();
include("../config/db.php");

// Admin Protection
// if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
//     header("Location: ../login.php");
//     exit();
// }

// Approve Booking
if(isset($_GET['approve'])){
    $id = $_GET['approve'];
    $conn->query("UPDATE bookings SET status='approved' WHERE id=$id");
}

// Reject Booking
if(isset($_GET['reject'])){
    $id = $_GET['reject'];
    $conn->query("UPDATE bookings SET status='rejected' WHERE id=$id");
}

// Fetch All Bookings with User + Room
$bookings = $conn->query("
    SELECT bookings.*, users.name, rooms.room_name
    FROM bookings
    JOIN users ON bookings.user_id = users.id
    JOIN rooms ON bookings.room_id = rooms.id
    ORDER BY booking_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Bookings - Orange</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: linear-gradient(135deg,#ff7a18,#ffb347);
        }
        .glass {
            backdrop-filter: blur(20px);
            background: rgba(255,255,255,0.2);
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.3);
        }
    </style>
</head>

<body class="min-h-screen p-10">

<h1 class="text-3xl font-bold text-white mb-8">🟠 Admin Booking Management</h1>

<div class="glass p-6 shadow-2xl text-white overflow-x-auto">

<table class="w-full text-left">

    <thead>
        <tr class="border-b border-white">
            <th class="p-2">User</th>
            <th class="p-2">Room</th>
            <th class="p-2">Date</th>
            <th class="p-2">Start</th>
            <th class="p-2">End</th>
            <th class="p-2">Status</th>
            <th class="p-2">Action</th>
        </tr>
    </thead>

    <tbody>
    <?php while($row = $bookings->fetch_assoc()): ?>
        <tr class="border-b border-white/30 hover:bg-white/10 transition">

            <td class="p-2"><?php echo $row['name']; ?></td>
            <td class="p-2"><?php echo $row['room_name']; ?></td>
            <td class="p-2"><?php echo $row['booking_date']; ?></td>
            <td class="p-2"><?php echo $row['start_time']; ?></td>
            <td class="p-2"><?php echo $row['end_time']; ?></td>

            <td class="p-2">
                <?php if($row['status'] == 'approved'): ?>
                    <span class="bg-green-500 px-3 py-1 rounded-full text-sm">Approved</span>
                <?php elseif($row['status'] == 'rejected'): ?>
                    <span class="bg-red-500 px-3 py-1 rounded-full text-sm">Rejected</span>
                <?php else: ?>
                    <span class="bg-yellow-400 text-black px-3 py-1 rounded-full text-sm">Pending</span>
                <?php endif; ?>
            </td>

            <td class="p-2 space-x-2">
                <?php if($row['status'] == 'pending'): ?>
                    <a href="?approve=<?php echo $row['id']; ?>"
                       class="bg-green-500 px-3 py-1 rounded text-white hover:bg-green-600">
                       Approve
                    </a>

                    <a href="?reject=<?php echo $row['id']; ?>"
                       class="bg-red-500 px-3 py-1 rounded text-white hover:bg-red-600">
                       Reject
                    </a>
                <?php else: ?>
                    <span class="text-gray-200 text-sm">No Action</span>
                <?php endif; ?>
            </td>

        </tr>
    <?php endwhile; ?>
    </tbody>

</table>

</div>

<div class="mt-8">
    <a href="dashboard.php"
       class="bg-white text-orange-600 px-5 py-2 rounded mr-3 hover:bg-orange-100">
       Back to Dashboard
    </a>

    <a href="../logout.php"
       class="bg-red-500 text-white px-5 py-2 rounded hover:bg-red-600">
       Logout
    </a>
</div>

</body>
</html>