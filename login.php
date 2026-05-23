<?php

$username = "Sudesh Gupta";
$password = "@12345";

if(isset($_POST['login']))
{
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if($user == $username && $pass == $password)
    {
        header("Location:index.php");
    }
    else
    {
        echo "Wrong Username or Password";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Login</title>

<style>

body{
    font-family:Arial;
    background:#f2f2f2;
    text-align:center;
    padding-top:100px;
}

.box{
    background:white;
    width:300px;
    margin:auto;
    padding:30px;
    border-radius:10px;
}

input{
    width:90%;
    padding:10px;
    margin:10px;
}

button{
    padding:10px 20px;
    background:blue;
    color:white;
    border:none;
}

</style>

</head>

<body>

<div class="box">

<h1>Admin Login</h1>

<form method="POST">

<input type="text"
name="username"
placeholder="Username">

<input type="password"
name="password"
placeholder="Password">

<button type="submit" name="login">
Login
</button>

</form>

</div>

</body>
</html>