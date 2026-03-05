<?php
session_start();
include("../config/db.php");

// // Admin Protection
// if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
//     header("Location: ../login.php");
//     exit();
// }

$message="";

// ADD ROOM
if(isset($_POST['add_room'])){

$room_name=$_POST['room_name'];
$capacity=$_POST['capacity'];

$stmt=$conn->prepare("INSERT INTO rooms(room_name,capacity) VALUES(?,?)");
$stmt->bind_param("si",$room_name,$capacity);
$stmt->execute();

$message="Room Added Successfully!";
}

// DELETE ROOM
if(isset($_GET['delete'])){

$id=$_GET['delete'];
$conn->query("DELETE FROM rooms WHERE id=$id");

header("Location: rooms.php");
}

// FETCH ROOMS
$rooms=$conn->query("SELECT * FROM rooms ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Rooms</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>

body{
background:linear-gradient(135deg,#ff7a18,#ffb347);
font-family:Arial;
}

.glass{
backdrop-filter:blur(20px);
background:rgba(255,255,255,0.15);
border-radius:20px;
border:1px solid rgba(255,255,255,0.3);
}

.card:hover{
transform:scale(1.05);
transition:0.3s;
}

</style>

</head>

<body class="min-h-screen p-10">

<div class="flex justify-between text-white mb-10">

<h1 class="text-3xl font-bold">🟠 Manage Meeting Rooms</h1>

<a href="dashboard.php" class="bg-white text-orange-600 px-4 py-2 rounded">Dashboard</a>

</div>


<!-- ADD ROOM FORM -->

<div class="glass p-6 mb-10 max-w-md">

<h2 class="text-white text-xl mb-4">Add New Room</h2>

<?php if($message!=""){ ?>

<p class="text-green-300"><?php echo $message; ?></p>

<?php } ?>

<form method="POST">

<input type="text" name="room_name" placeholder="Room Name"
class="w-full p-2 mb-3 rounded text-black" required>

<input type="number" name="capacity" placeholder="Capacity"
class="w-full p-2 mb-3 rounded text-black" required>

<button type="submit" name="add_room"
class="bg-white text-orange-600 px-5 py-2 rounded w-full">

Add Room

</button>

</form>

</div>


<!-- ROOM LIST -->

<div class="glass p-6">

<h2 class="text-white text-xl mb-4">All Meeting Rooms</h2>

<table class="w-full text-white text-center">

<tr class="border-b">

<th class="p-3">ID</th>
<th class="p-3">Room Name</th>
<th class="p-3">Capacity</th>
<th class="p-3">Created</th>
<th class="p-3">Action</th>

</tr>

<?php while($row=$rooms->fetch_assoc()){ ?>

<tr class="border-b">

<td class="p-2"><?php echo $row['id']; ?></td>

<td class="p-2"><?php echo $row['room_name']; ?></td>

<td class="p-2"><?php echo $row['capacity']; ?></td>

<td class="p-2"><?php echo $row['created_at']; ?></td>

<td>

<a href="rooms.php?delete=<?php echo $row['id']; ?>"
class="bg-red-500 px-3 py-1 rounded">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>