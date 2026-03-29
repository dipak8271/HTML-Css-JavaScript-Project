<?php

session_start();
if(!isset($_SESSION['email'])) {
    header("Location: Index.php");
    exit();
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="user_adminStyle.css">
    <title>Admin Page</title>
</head>
<body style="background: #fff">
    <div class="box">
        <h1>Welcome, <span><?= $_SESSION['name']; ?></span></h1>
        <p>This is an <span>admin</span> page</p>
        <button class="pagebutton" onclick="window.location.href='logout.php'">Logout</button>
    </div>
</body>
</html>
