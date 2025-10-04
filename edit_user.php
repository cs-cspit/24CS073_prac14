<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])) header("Location: login.php");

$conn = new mysqli("localhost","root","","prac 14");
$error = "";
$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM users WHERE id=$id");
if($result->num_rows!=1) die("User not found");
$user = $result->fetch_assoc();

if(isset($_POST['update'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET username=?, email=?, role=? WHERE id=?");
    $stmt->bind_param("sssi",$username,$email,$role,$id);
    if($stmt->execute()){
        header("Location: admin.php");
        exit();
    } else $error="Error updating user!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit User</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<form method="post">
<h2>Edit User</h2>
<?php if($error) echo "<p class='error'>$error</p>"; ?>
<input type="text" name="username" value="<?= $user['username'] ?>" required>
<input type="email" name="email" value="<?= $user['email'] ?>" required>
<select name="role">
<option value="user" <?= $user['role']=='user'?'selected':'' ?>>User</option>
<option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
</select>
<button type="submit" name="update">Update User</button>
</form>
</main>
</body>
</html>
