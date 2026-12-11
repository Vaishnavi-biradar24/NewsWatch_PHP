
<?php
session_start();
include 'includes/db.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);

$row = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>News Article</title>
</head>

<body>

    <h1>NewsWatch</h1>

    <?php if ($row) { ?>

        <h2><?php echo htmlspecialchars($row['title']); ?></h2>

        <p>Category: <?php echo htmlspecialchars($row['category']); ?></p>

        <p><?php echo htmlspecialchars($row['content']); ?></p>

    <?php } else { ?>

        <p>Article not found.</p>

    <?php } ?>

    <a href="index.php">Back to Home</a>

</body>
</html>
