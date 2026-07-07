<?php
include("config/db.php");

$id = (int)$_GET['id'];

$sql = "SELECT news.*, category.category_name
        FROM news
        JOIN category ON news.category_id = category.category_id
        WHERE news_id = $id";

$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if(!$row){ header("Location: index.php"); exit; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($row['title']); ?> – College News</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="detail-container">

    <h2><?php echo htmlspecialchars($row['title']); ?></h2>

    <div class="detail-meta">
        <span><?php echo htmlspecialchars($row['category_name']); ?></span>
        <span class="sep">|</span>
        <span>📅 <?php echo date("M d, Y", strtotime($row['publish_date'])); ?></span>
        <span class="sep">|</span>
        <span class="badge <?php echo $row['posted_by']; ?>">
            <?php echo ucfirst(htmlspecialchars($row['posted_by'])); ?>
        </span>
    </div>

    <?php if($row['image'] != ""){ ?>
        <img
            class="detail-img"
            src="uploads/<?php echo htmlspecialchars($row['image']); ?>"
            alt="<?php echo htmlspecialchars($row['title']); ?>">
    <?php } ?>

    <div class="detail-body">
        <?php echo nl2br(htmlspecialchars($row['content'])); ?>
    </div>

    <a href="index.php" class="back-link">← Back to News</a>

</div>

</body>
</html>