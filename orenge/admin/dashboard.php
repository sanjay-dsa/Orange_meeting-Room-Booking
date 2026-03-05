<?php
session_start();
include("../config/db.php");


/* Dashboard Stats */
$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$totalRooms = $conn->query("SELECT COUNT(*) as total FROM rooms")->fetch_assoc()['total'];
$totalBookings = $conn->query("SELECT COUNT(*) as total FROM bookings")->fetch_assoc()['total'];

/* Recent Users */
$users = $conn->query("SELECT id,name,email,role FROM users ORDER BY id DESC LIMIT 5");

/* Recent Bookings */
$bookings = $conn->query("
SELECT b.id,u.name,r.room_name,b.booking_date,b.start_time,b.end_time,b.status
FROM bookings b
JOIN users u ON b.user_id=u.id
JOIN rooms r ON b.room_id=r.id
ORDER BY b.id DESC LIMIT 5
");
?>

<!DOCTYPE html>
<html>
<head>

<title>OrangeMeet Admin Dashboard</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
background:#f4f6f9;
font-family:Arial;
}

/* Sidebar */

.sidebar{
background:#1f2937;
min-height:100vh;
}

/* Cards */

.card{
transition:0.3s;
}

.card:hover{
transform:translateY(-5px);
box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

/* Status Badge */

.status-pending{
background:#facc15;
padding:4px 10px;
border-radius:8px;
}

.status-approved{
background:#22c55e;
color:white;
padding:4px 10px;
border-radius:8px;
}

.status-rejected{
background:#ef4444;
color:white;
padding:4px 10px;
border-radius:8px;
}

</style>

</head>

<body class="flex">

<!-- SIDEBAR -->

<div class="sidebar w-64 text-white p-6">

<h2 class="text-2xl font-bold mb-10">🟠 OrangeMeet</h2>

<ul class="space-y-4">

<li>
<a href="dashboard.php" class="block hover:text-orange-400">Dashboard</a>
</li>

<li>
<a href="rooms.php" class="block hover:text-orange-400">Manage Rooms</a>
</li>

<li>
<a href="bookings.php" class="block hover:text-orange-400">Bookings</a>
</li>

<li>
<a href="../export/export_excel.php" class="block hover:text-orange-400">Export Data</a>
</li>

<li>
<a href="../logout.php" class="block text-red-400">Logout</a>
</li>

</ul>

</div>

<!-- MAIN CONTENT -->

<div class="flex-1 p-8">

<h1 class="text-3xl font-bold mb-8">Admin Dashboard</h1>

<!-- STATS -->

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

<div class="card bg-white p-6 rounded-xl text-center shadow">

<h2 class="text-gray-500">Total Users</h2>
<p class="text-3xl font-bold text-blue-600"><?php echo $totalUsers; ?></p>

</div>

<div class="card bg-white p-6 rounded-xl text-center shadow">

<h2 class="text-gray-500">Total Rooms</h2>
<p class="text-3xl font-bold text-green-600"><?php echo $totalRooms; ?></p>

</div>

<div class="card bg-white p-6 rounded-xl text-center shadow">

<h2 class="text-gray-500">Total Bookings</h2>
<p class="text-3xl font-bold text-orange-500"><?php echo $totalBookings; ?></p>

</div>

</div>


<!-- ANALYTICS CHART -->

<div class="bg-white p-6 rounded-xl shadow mb-10">

<h2 class="text-xl font-bold mb-4">System Analytics</h2>

<canvas id="chart"></canvas>

</div>


<!-- RECENT USERS -->

<div class="bg-white p-6 rounded-xl shadow mb-10">

<h2 class="text-xl font-bold mb-4">Recent Users</h2>

<table class="w-full">

<tr class="border-b">

<th class="p-3">ID</th>
<th class="p-3">Name</th>
<th class="p-3">Email</th>
<th class="p-3">Role</th>

</tr>

<?php while($u=$users->fetch_assoc()){ ?>

<tr class="text-center border-b">

<td class="p-3"><?php echo $u['id']; ?></td>
<td class="p-3"><?php echo $u['name']; ?></td>
<td class="p-3"><?php echo $u['email']; ?></td>
<td class="p-3"><?php echo $u['role']; ?></td>

</tr>

<?php } ?>

</table>

</div>


<!-- RECENT BOOKINGS -->

<div class="bg-white p-6 rounded-xl shadow">

<h2 class="text-xl font-bold mb-4">Recent Bookings</h2>

<table class="w-full">

<tr class="border-b">

<th class="p-3">User</th>
<th class="p-3">Room</th>
<th class="p-3">Date</th>
<th class="p-3">Time</th>
<th class="p-3">Status</th>

</tr>

<?php while($b=$bookings->fetch_assoc()){ ?>

<tr class="text-center border-b">

<td class="p-3"><?php echo $b['name']; ?></td>
<td class="p-3"><?php echo $b['room_name']; ?></td>
<td class="p-3"><?php echo $b['booking_date']; ?></td>
<td class="p-3"><?php echo $b['start_time']." - ".$b['end_time']; ?></td>

<td class="p-3">

<?php
if($b['status']=="pending"){
echo "<span class='status-pending'>Pending</span>";
}
elseif($b['status']=="approved"){
echo "<span class='status-approved'>Approved</span>";
}
else{
echo "<span class='status-rejected'>Rejected</span>";
}
?>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>


<script>

const ctx = document.getElementById('chart');

new Chart(ctx,{

type:'bar',

data:{
labels:['Users','Rooms','Bookings'],

datasets:[{
label:'Analytics',
data:[
<?php echo $totalUsers ?>,
<?php echo $totalRooms ?>,
<?php echo $totalBookings ?>
],

backgroundColor:[
'#3b82f6',
'#22c55e',
'#f97316'
]

}]
}

});

</script>

</body>
</html>