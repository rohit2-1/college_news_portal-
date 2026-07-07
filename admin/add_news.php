<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
}

$message = "";

if(isset($_POST['publish'])){

    $title = $_POST['title'];
    $category = $_POST['category'];
    $date = $_POST['publish_date'];
    $content = $_POST['content'];
    $posted_by = $_SESSION['admin'];

    // Image Upload
    $image = "";

if(!empty($_FILES['image']['name'])){

    $image = $_FILES['image']['name'];
    $temp_name = $_FILES['image']['tmp_name'];

    move_uploaded_file($temp_name, "../uploads/".$image);
}

    $sql = "INSERT INTO news 
(title, content, publish_date, image, category_id, posted_by)
VALUES
('$title','$content','$date','$image','$category','$posted_by')";

    if(mysqli_query($conn, $sql)){
        $message = "News Published Successfully";
    }
    else{
        $message = "Failed to Publish News";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Add News</title>

    <link rel="stylesheet"
          href="../css/style.css">

</head>
<body>

<div class="news-container">

    <div class="news-box">  <a href="../index.php" aria-label="Close">&times;</a>
      

        <h2 class="newstitle">📰 Publish News</h2>
        <!-- <p class="subtitle">Fill details to publish announcement</p> -->

        <form method="POST" enctype="multipart/form-data">

            <div class="form-row">

                <!-- Headline -->
                <div class="input-group full">
                    <label>Headline</label>
                    <input type="text" name="title"
                        placeholder="Enter News Headline" required>
                </div>

                <!-- Category -->
                <div class="input-group half">
                    <label>Category</label>
                    <select name="category" required>
                        <option value="">Select Category</option>

                        <?php
                        $cat = mysqli_query($conn,"SELECT * FROM category");
                        while($row = mysqli_fetch_assoc($cat)){
                        ?>
                        <option value="<?php echo $row['category_id']; ?>">
                            <?php echo $row['category_name']; ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>

                <!-- Date -->
                <div class="input-group half">
                    <label>Publish Date</label>
                    <input type="date" name="publish_date" required>
                </div>

                <!-- Image -->
                <div class="input-group full">
                    <label>Upload Image (Optional)</label>
                    <input type="file" name="image">
                </div>

                <!-- Content -->
                <div class="input-group full">
                    <label>Content</label>
                    <textarea name="content" rows="6"
                        placeholder="Write full news content here..."
                        required></textarea>
                </div>

            </div>

            <button type="submit" name="publish">
                🚀 Publish News
            </button>

            <?php if($message != ""){ ?>
                <p class="success"><?php echo $message; ?></p>
            <?php } ?>

        </form>

    </div>

</div>

</body>
</html>