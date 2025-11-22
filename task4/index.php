<?php
session_start();

$page = isset($_GET['page']) ? $_GET['page'] : 'register';

if($page == 'handle' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $phone = trim($_POST['phone']);

    $errors = [];

    if(empty($name) || strlen($name) < 3) {
        $errors[] = "Name must be at least 3 characters";
    }

    if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address";
    }

    if(empty($password) || strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }

    if(empty($phone) || !preg_match('/^[0-9]{10,15}$/', $phone)) {
        $errors[] = "Invalid phone number (must be 10-15 digits)";
    }

    if(!empty($errors)) {
        $_SESSION['error'] = implode('<br>', $errors);
        header('Location: ?page=register');
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $_SESSION['user'] = [
        'name' => $name,
        'email' => $email,
        'password' => $hashed_password,
        'phone' => $phone,
        'registered_at' => date('Y-m-d H:i:s')
    ];

    header('Location: ?page=profile');
    exit();
}

if($page == 'logout') {
    session_unset();
    session_destroy();
    header('Location: ?page=register');
    exit();
}

if($page == 'profile' && !isset($_SESSION['user'])) {
    header('Location: ?page=register');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page == 'profile' ? 'User Profile' : 'User Registration'; ?></title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .container {
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        width: 100%;
        max-width: 450px;
    }

    .profile-container {
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        width: 100%;
        max-width: 500px;
    }

    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 30px;
        font-size: 28px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        color: #555;
        font-weight: 600;
        font-size: 14px;
    }

    input {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 15px;
        transition: all 0.3s;
    }

    input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .btn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.2s;
        margin-top: 10px;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
    }

    .error {
        background: #fee;
        color: #c33;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        border-left: 4px solid #c33;
    }

    .profile-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .profile-icon {
        font-size: 60px;
        margin-bottom: 15px;
    }

    .welcome {
        color: #667eea;
        font-size: 18px;
        font-weight: 600;
    }

    .info-card {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .info-row {
        display: flex;
        padding: 12px 0;
        border-bottom: 1px solid #e0e0e0;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        font-weight: 600;
        color: #555;
        min-width: 150px;
    }

    .info-value {
        color: #333;
        flex: 1;
    }

    .btn-logout {
        width: 100%;
        padding: 14px;
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: block;
        text-align: center;
    }

    .btn-logout:hover {
        background: #c82333;
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(220, 53, 69, 0.4);
    }
    </style>
</head>

<body>

    <?php if($page == 'register'): ?>
    <div class="container">
        <h2>📝 User Registration</h2>

        <?php
        if(isset($_SESSION['error'])) {
            echo '<div class="error">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        ?>

        <form action="?page=handle" method="POST">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" required>
            </div>

            <button type="submit" class="btn">Register</button>
        </form>
    </div>

    <?php elseif($page == 'profile'): ?>
    <?php $user = $_SESSION['user']; ?>
    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-icon">👤</div>
            <h2>User Profile</h2>
            <p class="welcome">Welcome, <?php echo htmlspecialchars($user['name']); ?>!</p>
        </div>

        <div class="info-card">
            <div class="info-row">
                <span class="info-label">Name:</span>
                <span class="info-value"><?php echo htmlspecialchars($user['name']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Email:</span>
                <span class="info-value"><?php echo htmlspecialchars($user['email']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Phone:</span>
                <span class="info-value"><?php echo htmlspecialchars($user['phone']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Registration Date:</span>
                <span class="info-value"><?php echo $user['registered_at']; ?></span>
            </div>
        </div>

        <a href="?page=logout" class="btn-logout">🚪 Logout</a>
    </div>
    <?php endif; ?>

</body>

</html>