<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage News</title>
</head>

<body style="
    margin:0;
    font-family:Arial, sans-serif;
    background:#f4f6f9;
">
<div style="
    width:90%;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    ">

<a href="../index.php" aria-label="Close" style="float:right;
 text-decoration:none;
  color: #ff4d4d;
   font-size: 35px;
    font-weight: bold;
  

    "
   
>&times;</a>
<h2 style="
        text-align:center;
        color:#2c3e50;
        margin-bottom:30px;
        ">
        📰 Manage News
    </h2>

    <table style="
        width:100%;
        border-collapse:collapse;
    ">

        <tr style="
            background:#3498db;
            color:white;
        ">

            <th style="padding:15px;">ID</th>
            <th style="padding:15px;">Title</th>
            <th style="padding:15px;">Category</th>
            <th style="padding:15px;">Date</th>
            <th style="padding:15px;">Action</th>

        </tr>

        <?php

        $sql = "SELECT news.*, category.category_name
                FROM news
                JOIN category
                ON news.category_id = category.category_id
                ORDER BY news_id DESC";

        $result = mysqli_query($conn, $sql);

        while($row = mysqli_fetch_assoc($result)){
        ?>

        <tr style="
            text-align:center;
            border-bottom:1px solid #ddd;
        ">

            <td style="padding:15px;">
                <?php echo $row['news_id']; ?>
            </td>

            <td style="padding:15px;">
                <?php echo $row['title']; ?>
            </td>

            <td style="padding:15px;">
                <?php echo $row['category_name']; ?>
            </td>

            <td style="padding:15px;">
                <?php echo $row['publish_date']; ?>
            </td>

            <td style="padding:15px;">

                <!-- EDIT BUTTON -->
                <!-- <a href="edit_news.php?id=<?php
                    echo $row['news_id'];
                ?>"

                style="
                    text-decoration:none;
                    background:#3498db;
                    color:white;
                    padding:8px 12px;
                    border-radius:5px;
                    margin-right:8px;
                ">

                Edit

                </a> -->

                <!-- DELETE BUTTON -->
                <a href="delete_news.php?id=<?php
                    echo $row['news_id'];
                ?>"

                onclick="return confirm('Delete this news?');"

                style="
                    text-decoration:none;
                    background:#e74c3c;
                    color:white;
                    padding:8px 12px;
                    border-radius:5px;
                ">

                Delete

                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>