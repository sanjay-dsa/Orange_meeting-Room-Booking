<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Logout - Orange</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: linear-gradient(135deg, #ff7a18, #ffb347);
        }
        .glass {
            backdrop-filter: blur(20px);
            background: rgba(255,255,255,0.2);
            border-radius: 25px;
            border: 1px solid rgba(255,255,255,0.3);
            animation: fadeIn 0.8s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <meta http-equiv="refresh" content="3;url=login.php">
</head>

<body class="flex items-center justify-center min-h-screen">

<div class="glass p-10 text-center text-white shadow-2xl w-96">

    <h1 class="text-3xl font-bold mb-4">🟠 Orange</h1>

    <p class="text-xl mb-4">You have been logged out successfully!</p>

    <div class="w-full bg-white rounded-full h-2 mb-4">
        <div class="bg-orange-600 h-2 rounded-full animate-pulse"></div>
    </div>

    <p class="text-sm">Redirecting to login page...</p>

    <a href="login.php"
       class="inline-block mt-5 bg-white text-orange-600 px-6 py-2 rounded-full font-semibold hover:bg-orange-100 transition">
       Go to Login Now
    </a>

</div>

</body>
</html>