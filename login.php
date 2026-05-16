<?php
include 'config.php';
session_start();

$error = '';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $sql = "SELECT * FROM users 
            WHERE email='$email' 
            AND password='$password' 
            AND role='$role'
            AND status='active'";

    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['department'] = $user['department'];

        header("Location: ".$user['role']."/dashboard.php");
        exit;
    } 
    else {
        $error = "Login failed! Check email, password or role.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Segoe UI', sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg, #667eea, #764ba2);
}

.container{
    width:100%;
    max-width:400px;
}

.card{
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    padding:40px;
    border-radius:20px;
    box-shadow:0 8px 32px rgba(0,0,0,0.3);
    color:white;
}

.card h2{
    text-align:center;
    margin-bottom:25px;
}

input, select{
    width:100%;
    padding:12px;
    margin-bottom:18px;
    border-radius:8px;
    border:none;
    outline:none;
    font-size:14px;
    background:white;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#ff7eb3;
    color:white;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#ff4f91;
}

.alert{
    background:rgba(255,255,255,0.3);
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    text-align:center;
}

.footer{
    text-align:center;
    margin-top:15px;
    font-size:13px;
}
</style>
</head>

<body>

<div class="container">
    <div class="card">
        <h2>Login</h2>

        <?php if($error){ echo "<div class='alert'>$error</div>"; } ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Enter Email" required>
            <input type="password" name="password" placeholder="Enter Password" required>

            <select name="role" required>
                <option value="">Select Role</option>
                <option value="student">Student</option>
                <option value="teacher">Teacher</option>
                <option value="organizer">Organizer</option>
                <option value="admin">Admin</option>
            </select>

            <button type="submit" name="login">Login</button>
        </form>

        <div class="footer">
            Event Management System
        </div>
    </div>
</div>

</body>
</html>