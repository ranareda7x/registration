<?php
session_start();

if (!isset($_SESSION['user_email'])) {
    header('Location: login.php');
    exit();
}

$login_duration = time() - $_SESSION['login_time'];
$hours = floor($login_duration / 3600);
$minutes = floor(($login_duration % 3600) / 60);
$seconds = $login_duration % 60;

$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
</head>

<body>
    <h1>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h1>

    <h2>Account Information</h2>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($user_name); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user_email); ?></p>
    <p><strong>Session Duration:</strong>
        <?php 
        if ($hours > 0) echo "$hours hours ";
        if ($minutes > 0) echo "$minutes minutes ";
        echo "$seconds seconds";
        ?>
    </p>

    <p>You are successfully logged in to the system.</p>

    <a href="logout.php">Logout</a>
</body>

</html>