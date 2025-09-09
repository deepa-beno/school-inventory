<?php
session_start();
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $query = "SELECT * FROM user WHERE username='$user' AND password='$pass'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['username'] = $user;
        header("Location: home.php");
    } else {
        echo "Invalid credentials!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="wrapper"> 
    <div class="form-wrapper sign-in">
        <form action=" "  method="POST">
                    <h2>Login</h2>
<div class="input-group">
            <input type="text" name="username"  required>
            <label for="">Username</label>
</div>
<div class="input-group">
            <input type="password" name="password"  required>
             <label for="">Password</label>

</div>

<div class="remember">
    <label for=""><input type="checkbox" >Remember Me</label>
</div>

            <button type="submit" class="btn">Login</button>
        
        </form>
    </div>
    </div>
</body>
</html>
