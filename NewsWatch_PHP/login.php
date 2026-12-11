
<?php
session_start();
include 'includes/db.php';

$error = "";

// LOGOUT
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

// LOGIN
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);

    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {

        $_SESSION['admin'] = $admin['username'];

        header("Location: index.php");
        exit();

    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - NewsWatch</title>
</head>
<body>

<h1>NewsWatch</h1>
<h2>Admin Login</h2>

<p><?php echo htmlspecialchars($error); ?></p>

<form method="POST" action="login.php">

    <label>Username:</label>
    <input type="text" name="username" required>
    <br><br>

    <label>Password:</label>
    <input type="password" name="password" required>
    <br><br>

    <button type="submit">Login</button>
    <p>Don't have an account? <a href="register.php">Sign Up</a></p>

</form>

<a href="index.php">Back to Home</a>

</body>
</html>
