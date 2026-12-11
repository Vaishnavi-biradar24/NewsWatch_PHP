
<?php
include 'includes/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($username == "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $message = "Enter valid details. Password must be at least 6 characters.";
    } else {

        $stmt = $pdo->prepare("SELECT id FROM admins WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);

        if ($stmt->fetch()) {
            $message = "Username or email already exists.";
        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO admins (username, email, password) VALUES (?, ?, ?)"
            );

            $stmt->execute([$username, $email, $hashedPassword]);

            header("Location: login.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - NewsWatch</title>
</head>
<body>

<h1>Admin Registration</h1>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <input type="text" name="username" placeholder="Username" required>
    <br><br>

    <input type="email" name="email" placeholder="Email" required>
    <br><br>

    <input type="password" name="password" placeholder="Password" minlength="6" required>
    <br><br>

    <button type="submit">Register</button>

</form>

<a href="login.php">Login</a>

</body>
</html>
