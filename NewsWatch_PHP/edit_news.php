
<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);
$news = $stmt->fetch();

if (!$news) {
    die("Article not found.");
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
            "UPDATE news SET title = ?, category = ?, content = ? WHERE id = ?"
        );

        $stmt->execute([$title, $category, $content, $id]);

        header("Location: admin_articles.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit News</title>
</head>
<body>

<h1>Edit News</h1>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>Title:</label>
    <input type="text" name="title"
           value="<?php echo htmlspecialchars($news['title']); ?>" required>

    <br><br>

    <label>Category:</label>
    <input type="text" name="category"
    value="<?php echo htmlspecialchars($news['category']); ?>"
    required>

    <br><br>

    <label>Content:</label>
    <textarea name="content" required minlength="10"><?php
        echo htmlspecialchars($news['content']);
    ?></textarea>

    <br><br>

    <button type="submit">Update News</button>

</form>

<a href="admin_articles.php">Back</a>

</body>
</html>
