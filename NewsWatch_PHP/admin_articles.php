
<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Delete article
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $stmt = $pdo->prepare("DELETE FROM news WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: admin_articles.php");
    exit();
}

// Fetch articles
$stmt = $pdo->query("SELECT * FROM news ORDER BY created_at DESC");
$news = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Articles - NewsWatch</title>
</head>
<body>

<h1>Admin Article List</h1>

<a href="index.php">Home</a> |
<a href="add_news.php">Add News</a> |
<a href="login.php?logout=1">Logout</a>

<hr>

<?php foreach ($news as $row) { ?>

    <h3><?php echo htmlspecialchars($row['title']); ?></h3>

    <p><?php echo htmlspecialchars($row['category']); ?></p>

    <a href="article.php?id=<?php echo $row['id']; ?>">View</a> |
    <a href="edit_news.php?id=<?php echo $row['id']; ?>">Edit</a> |
    <a href="admin_articles.php?delete=<?php echo $row['id']; ?>"
       onclick="return confirm('Are you sure you want to delete this article?');">
       Delete
    </a>

    <hr>

<?php } ?>

<?php if (empty($news)) { ?>
    <p>No articles available.</p>
<?php } ?>

</body>
</html>
