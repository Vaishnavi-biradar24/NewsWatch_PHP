
<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $content = trim($_POST['content']);

    if ($title == "" || $category == "" || strlen($content) < 10) {
        $message = "Please enter valid article details.";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO news (title, category, content)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([$title, $category, $content]);

        header("Location: admin_articles.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add News - NewsWatch</title>
</head>
<body>

<h1>Add News</h1>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>Title:</label>
    <input type="text" name="title" required>

    <br><br>

    <label>Category:</label>
    <input type="text" name="category" placeholder="Enter category" required>

    <br><br>

    <label>Content:</label>
    <textarea name="content" required minlength="10"></textarea>

    <br><br>

    <button type="submit">Add News</button>

</form>

<a href="admin_articles.php">Back</a>

</body>
</html>
