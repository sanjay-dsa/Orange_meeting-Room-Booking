<?php
session_start();
include("config/db.php");

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if($user && password_verify($password,$user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        if($user['role']=="admin"){
            header("Location: admin/dashboard.php");
            exit();
        } else {
            header("Location: user/dashboard.php");
            exit();
        }
    } else {
        $error = "Invalid credentials";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Orange</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-orange-400">

<div class="bg-white p-8 rounded-lg shadow-lg w-80">
    <h2 class="text-2xl font-bold mb-4 text-center">Login</h2>

    <?php if(isset($error)) echo "<p class='text-red-500'>$error</p>"; ?>

    <form method="POST" action="">
        <input type="email" name="email" placeholder="Email" required
            class="w-full mb-3 p-2 border rounded">

        <input type="password" name="password" placeholder="Password" required
            class="w-full mb-3 p-2 border rounded">

        <button type="submit" name="login"
            class="w-full bg-orange-500 text-white p-2 rounded">
            Login
        </button>
    </form>
</div>

</body>
</html>