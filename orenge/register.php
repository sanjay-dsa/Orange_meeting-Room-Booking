<?php
include("config/db.php");

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users(name,email,password) VALUES (?,?,?)");
    $stmt->bind_param("sss",$name,$email,$password);
    
    if($stmt->execute()){
        $success = "Registered Successfully. You can login now.";
    } else {
        $error = "Email already exists!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Orange</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-orange-400">

<div class="bg-white p-8 rounded-lg shadow-lg w-80">
    <h2 class="text-2xl font-bold mb-4 text-center">Register</h2>

    <?php 
        if(isset($success)) echo "<p class='text-green-500'>$success</p>";
        if(isset($error)) echo "<p class='text-red-500'>$error</p>";
    ?>

    <form method="POST" action="">
        <input type="text" name="name" placeholder="Name" required
            class="w-full mb-3 p-2 border rounded">

        <input type="email" name="email" placeholder="Email" required
            class="w-full mb-3 p-2 border rounded">

        <input type="password" name="password" placeholder="Password" required
            class="w-full mb-3 p-2 border rounded">

        <button type="submit" name="register"
            class="w-full bg-orange-500 text-white p-2 rounded">
            Register
        </button>
    </form>
</div>

</body>
</html>