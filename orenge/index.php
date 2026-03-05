<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Orange - Meeting Room Booking</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: linear-gradient(135deg, #ff7a18, #ffb347);
        }
        .glass {
            backdrop-filter: blur(15px);
            background: rgba(255,255,255,0.2);
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.3);
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen">

    <div class="glass p-10 w-96 text-center shadow-2xl">
        <h1 class="text-4xl font-bold text-white mb-4">🟠 Orange</h1>
        <p class="text-white mb-6">Meeting Room Booking System</p>

        <?php if(isset($_SESSION['user_id'])): ?>
            
            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="admin/dashboard.php" 
                   class="block bg-white text-orange-600 font-semibold py-2 rounded-lg mb-3 hover:bg-orange-100">
                   Go to Admin Dashboard
                </a>
            <?php else: ?>
                <a href="user/dashboard.php" 
                   class="block bg-white text-orange-600 font-semibold py-2 rounded-lg mb-3 hover:bg-orange-100">
                   Go to User Dashboard
                </a>
            <?php endif; ?>

            <a href="logout.php" 
               class="block bg-red-500 text-white py-2 rounded-lg hover:bg-red-600">
               Logout
            </a>

        <?php else: ?>

            <a href="login.php" 
               class="block bg-white text-orange-600 font-semibold py-2 rounded-lg mb-3 hover:bg-orange-100">
               Login
            </a>

            <a href="register.php" 
               class="block bg-orange-600 text-white py-2 rounded-lg hover:bg-orange-700">
               Register
            </a>

        <?php endif; ?>
    </div>

</body>
</html>