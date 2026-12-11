
<?php
session_start();
include 'includes/db.php';

$stmt = $pdo->query("SELECT * FROM news ORDER BY created_at DESC");
$news = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>NewsWatch</title>
</head>

<body>

    <h1>NewsWatch</h1>

    <a href="index.php">Home</a> |

    <a href="search.php">Search</a> |

    <?php if (isset($_SESSION['admin'])) { ?>
        <a href="add_news.php">Add News</a> |
        <a href="admin_articles.php">Manage Articles</a> |
        <a href="login.php?logout=1">Logout</a>
    <?php } else { ?>
        <a href="login.php">Admin Login</a>
    <?php } ?>

    <hr>

    <p>Welcome to NewsWatch.</p>

    <h2>Latest News</h2>

    <?php foreach ($news as $row) { ?>

        <h3><?php echo htmlspecialchars($row['title']); ?></h3>

        <p><?php echo htmlspecialchars($row['category']); ?></p>

        <p><?php echo htmlspecialchars($row['content']); ?></p>

        <a href="article.php?id=<?php echo $row['id']; ?>">Read More</a>

        <hr>

    <?php } ?>

</body>
</html>
