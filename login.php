<?php include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
<h2>Login</h2>

<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>

<?php
if(isset($_POST['login'])){
    $email=$_POST['email'];
    $pass=$_POST['password'];

    $q=mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND password='$pass'");
    $row=mysqli_fetch_assoc($q);

    if($row){
        $_SESSION['user_id']=$row['id'];
        $_SESSION['role']=$row['role'];

        if($row['role']=="admin"){
            header("Location: admin/dashboard.php");
        }else{
            header("Location: employee/dashboard.php");
        }
    }else{
        echo "Invalid Login";
    }
}
?>
</div>

</body>
</html>