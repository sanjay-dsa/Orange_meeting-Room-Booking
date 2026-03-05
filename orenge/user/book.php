<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user'){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// Fetch rooms
$rooms = $conn->query("SELECT * FROM rooms");

if(isset($_POST['book'])){

    $room_id = $_POST['room_id'];
    $date = $_POST['date'];
    $start = $_POST['start_time'];
    $end = $_POST['end_time'];

    // Check time conflict
    $check = $conn->prepare("SELECT * FROM bookings 
                             WHERE room_id=? 
                             AND booking_date=? 
                             AND (start_time < ? AND end_time > ?)");
    $check->bind_param("isss",$room_id,$date,$end,$start);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){

        $message = "<p class='text-red-500'>Room already booked for this time!</p>";

    } else {

        $stmt = $conn->prepare("INSERT INTO bookings(user_id,room_id,booking_date,start_time,end_time,status)
                                VALUES (?,?,?,?,?,'pending')");
        $stmt->bind_param("iisss",$user_id,$room_id,$date,$start,$end);

        if($stmt->execute()){

            // Get user info
            $userQuery = $conn->prepare("SELECT name,email FROM users WHERE id=?");
            $userQuery->bind_param("i",$user_id);
            $userQuery->execute();
            $userResult = $userQuery->get_result();
            $userData = $userResult->fetch_assoc();

            if($userData){
                $username = $userData['name'];
                $email = $userData['email'];
            }else{
                $username = "Guest";
                $email = "test@gmail.com";
            }

            // Get room info
            $roomQuery = $conn->prepare("SELECT room_name FROM rooms WHERE id=?");
            $roomQuery->bind_param("i",$room_id);
            $roomQuery->execute();
            $roomResult = $roomQuery->get_result();
            $roomData = $roomResult->fetch_assoc();

            if($roomData){
                $room_name = $roomData['room_name'];
            }else{
                $room_name = "Meeting Room";
            }

            // Include mail
            include "../mail/send_mail.php";

            // Send mail
            sendBookingMail($email,$username,$room_name,$date);

            $message = "<p class='text-green-500'>Booking request sent successfully!</p>";

        }else{

            $message = "<p class='text-red-500'>Booking Failed</p>";

        }

    }

}
?>



<!DOCTYPE html>
<html>
<head>
    <title>Book Room - Orange</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: linear-gradient(135deg,#ff7a18,#ffb347);
        }
        .glass {
            backdrop-filter: blur(20px);
            background: rgba(255,255,255,0.15);
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.3);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-5">

<div class="glass p-8 w-full max-w-md shadow-2xl text-white">

    <h2 class="text-2xl font-bold mb-4 text-center">🟠 Book Meeting Room</h2>

    <?php echo $message; ?>

    <form method="POST" class="space-y-4">

        <select name="room_id" required
            class="w-full p-2 rounded text-black">
            <option value="">Select Room</option>
            <?php while($row = $rooms->fetch_assoc()): ?>
                <option value="<?php echo $row['id']; ?>">
                    <?php echo $row['room_name']; ?> (Capacity: <?php echo $row['capacity']; ?>)
                </option>
            <?php endwhile; ?>
        </select>
        <input type="date" name="date"
              value="<?php echo isset($_GET['date']) ? $_GET['date'] : ''; ?>"
              required
              class="w-full p-2 rounded text-black">

        <input type="time" name="start_time" required
            class="w-full p-2 rounded text-black">

        <input type="time" name="end_time" required
            class="w-full p-2 rounded text-black">

        <button type="submit" name="book"
            class="w-full bg-white text-orange-600 font-bold py-2 rounded hover:bg-orange-100 transition">
            Book Now
        </button>
    </form>

    <div class="text-center mt-4">
        <a href="dashboard.php" class="text-white underline">Back to Dashboard</a>
    </div>

</div>

</body>
</html>