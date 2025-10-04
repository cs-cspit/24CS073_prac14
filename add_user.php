<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])) header("Location: login.php");

$conn = new mysqli("localhost","root","","prac 14");
$error = "";
if(isset($_POST['add'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO users (username,email,password,role) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss",$username,$email,$password,$role);
    if($stmt->execute()){
        header("Location: admin.php");
        exit();
    } else $error = "User already exists or error!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add User</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<form method="post">
<h2>Add New User</h2>
<?php if($error) echo "<p class='error'>$error</p>"; ?>
<input type="text" name="username" placeholder="Username" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<select name="role">
<option value="user">User</option>
<option value="admin">Admin</option>
</select>
<button type="submit" name="add">Add User</button>
</form>
</main>
</body>
</html>
