
<?php
session_start();
include 'includes/db.php';

$category = $_GET['category'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM news WHERE category = ?");
$stmt->execute([$category]);

$news = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Categories - NewsWatch</title>
</head>

<body>

    <h1>NewsWatch</h1>

    <a href="index.php">Home</a> |
    <a href="add_news.php">Add News</a> |
    <a href="search.php">Search</a> |

    <?php if (isset($_SESSION['admin'])) { ?>
        <a href="logout.php">Logout</a>
    <?php } else { ?>
        <a href="login.php">Login</a>
    <?php } ?>

    <hr>

    <h2><?php echo htmlspecialchars($category); ?> News</h2>

    <?php foreach ($news as $row) { ?>

        <h3><?php echo htmlspecialchars($row['title']); ?></h3>

        <p><?php echo htmlspecialchars($row['content']); ?></p>

        <a href="article.php?id=<?php echo $row['id']; ?>">Read More</a>

        <hr>

    <?php } ?>

    <?php if (empty($news)) { ?>
        <p>No news found in this category.</p>
    <?php } ?>

</body>
</html>
