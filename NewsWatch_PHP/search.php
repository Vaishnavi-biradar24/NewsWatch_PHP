
<?php
session_start();
include 'includes/db.php';

$keyword = $_GET['keyword'] ?? '';

$stmt = $pdo->prepare(
    "SELECT * FROM news
     WHERE title LIKE ? OR content LIKE ?
     ORDER BY created_at DESC"
);

$stmt->execute(["%$keyword%", "%$keyword%"]);
$news = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search - NewsWatch</title>
</head>
<body>

    <h1>NewsWatch</h1>

    <a href="index.php">Home</a>

    <hr>

    <h2>Search News</h2>

    <form method="GET" action="search.php">
        <input type="text" name="keyword"
               placeholder="Search news..."
               value="<?php echo htmlspecialchars($keyword); ?>">
        <button type="submit">Search</button>
    </form>

    <hr>

    <?php foreach ($news as $row) { ?>

        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
        <p><?php echo htmlspecialchars($row['category']); ?></p>
        <p><?php echo htmlspecialchars($row['content']); ?></p>

        <a href="article.php?id=<?php echo $row['id']; ?>">Read More</a>

        <hr>

    <?php } ?>

    <?php if (empty($news)) { ?>
        <p>No news found.</p>
    <?php } ?>

</body>
</html>
