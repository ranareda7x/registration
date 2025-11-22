<?php
session_start();

if (isset($_SESSION['user_email'])) {
    header('Location: profile.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Email and password are required';
    } else {
        $file = 'data/users.txt';
        
        if (!file_exists($file)) {
            $error = 'No users registered';
        } else {
            $users = file($file, FILE_IGNORE_NEW_LINES);
            $login_success = false;
            
            foreach ($users as $user) {
                $user_data = explode('|', $user);
                
                if (count($user_data) >= 3) {
                    $stored_name = $user_data[0];
                    $stored_email = $user_data[1];
                    $stored_password = $user_data[2];
                    
                    if ($stored_email === $email && password_verify($password, $stored_password)) {
                        $_SESSION['user_email'] = $email;
                        $_SESSION['user_name'] = $stored_name;
                        $_SESSION['login_time'] = time();
                        
                        $login_success = true;
                        header('Location: profile.php');
                        exit();
                    }
                }
            }
            
            if (!$login_success) {
                $error = 'Invalid email or password';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>
    <h1>Login</h1>

    <?php if ($error): ?>
    <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <div>
            <label>Email:</label>
            <input type="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
        </div>

        <div>
            <label>Password:</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit">Login</button>
    </form>

    <p>Don't have an account? <a href="register.php">Register</a></p>
</body>

</html>