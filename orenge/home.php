<?php
session_start();

/* Check login */
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

/* Safe session values */
$role = isset($_SESSION['role']) ? $_SESSION['role'] : "user";
$name = isset($_SESSION['name']) ? $_SESSION['name'] : "User";
?>

<!DOCTYPE html>
<html>
<head>

<title>Orange Meeting Room System</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>

body{
background: linear-gradient(135deg,#ff7a18,#ffb347,#ffcc70);
background-size: 400% 400%;
animation: gradientBG 10s ease infinite;
}

@keyframes gradientBG{
0%{background-position:0% 50%;}
50%{background-position:100% 50%;}
100%{background-position:0% 50%;}
}

.card{
transition: transform 0.4s, box-shadow 0.4s;
}

.card:hover{
transform: translateY(-10px) scale(1.05);
box-shadow:0 20px 40px rgba(0,0,0,0.3);
}

</style>

</head>

<body class="min-h-screen flex items-center justify-center p-6">

<div class="max-w-5xl w-full bg-white/20 backdrop-blur-lg rounded-2xl shadow-2xl p-10 text-white">

<h1 class="text-4xl font-bold text-center mb-2">
🟠 Orange Meeting Room System
</h1>

<p class="text-center mb-8 text-lg">
Welcome <span class="font-bold"><?php echo $name; ?></span>
</p>

<div class="grid md:grid-cols-3 gap-6">

<?php if($role == "user"){ ?>

<a href="user/book.php"
class="card bg-orange-500 p-6 rounded-xl text-center">

<h2 class="text-2xl font-bold mb-2">📅 Book Room</h2>
<p>Reserve meeting rooms quickly</p>

</a>

<a href="user/calendar.php"
class="card bg-yellow-500 p-6 rounded-xl text-center">

<h2 class="text-2xl font-bold mb-2">📋 Calendar</h2>
<p>Check your meeting date</p>

</a>

<a href="user/dashboard.php"
class="card bg-purple-500 p-6 rounded-xl text-center">

<h2 class="text-2xl font-bold mb-2">📊 Dashboard</h2>
<p>Check your dashboard</p>

</a>

<?php } ?>

<?php if($role == "admin"){ ?>

<a href="admin/rooms.php"
class="card bg-green-500 p-6 rounded-xl text-center">

<h2 class="text-2xl font-bold mb-2">🏢 Manage Rooms</h2>
<p>Add / edit meeting rooms</p>

</a>

<a href="admin/bookings.php"
class="card bg-blue-500 p-6 rounded-xl text-center">

<h2 class="text-2xl font-bold mb-2">📊 Manage Bookings</h2>
<p>Approve or reject bookings</p>

</a>

<a href="admin/dashboard.php"
class="card bg-yellow-500 p-6 rounded-xl text-center">

<h2 class="text-2xl font-bold mb-2">📋 Admin Dashboard</h2>
<p>Check system overview</p>

</a>

<?php } ?>

<a href="logout.php"
class="card bg-red-500 p-6 rounded-xl text-center">

<h2 class="text-2xl font-bold mb-2">🚪 Logout</h2>
<p>Exit the system</p>

</a>

</div>

</div>

</body>
</html>