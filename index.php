<!DOCTYPE html>
<html>
<body>
<h3>Login Form</h3>
<form method="POST">
    Email: <input type="text" name="email" style="width:300px"><br><br>
    Password: <input type="password" name="password"><br><br>
    <input type="submit" name="login" value="Login">
</form>

<hr>

<h3>File Upload</h3>
<form method="POST" enctype="multipart/form-data">
    Avatar: <input type="file" name="avatar"><br><br>
    <input type="submit" value="Upload File">
</form>

<?php
session_start();
$db = mysqli_connect("localhost", "root", "", "secure_db");
if (!$db) die("Database connection failed");

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($db, $query);
    if (mysqli_num_rows($result) == 1) {
        $_SESSION['user'] = $email;
        echo "<script>alert('Login Success! Check profile');</script>";
    } else {
        echo "<div style='color:red'>Invalid credentials</div>";
    }
}

if (isset($_SESSION['user'])) {
    $user = $_SESSION['user'];
    $profileQuery = "SELECT * FROM users WHERE email='$user'";
    $profileResult = mysqli_query($db, $profileQuery);
    $profile = mysqli_fetch_assoc($profileResult);
    echo "<hr><h2>Welcome " . $profile['fullname'] . "</h2>";
    echo "<p>Bio: " . $profile['bio'] . "</p>";
}

if (isset($_FILES['avatar'])) {
    $fileName = $_FILES['avatar']['name'];
    $tmpName = $_FILES['avatar']['tmp_name'];
    mkdir("uploads", 0777, true);
    move_uploaded_file($tmpName, "uploads/" . $fileName);
    echo "<div style='color:green'>File uploaded: uploads/$fileName</div>";
}

if (isset($_COOKIE['rememberme'])) {
    $data = unserialize($_COOKIE['rememberme']);
    $_SESSION['user'] = $data['email'];
}

if (isset($_GET['logout'])) {
    session_destroy();
    echo "<script>alert('Logged out');</script>";
}
?>
</body>
</html>