<?php
include("../config/db.php");

$id = $_GET['id'];

$sql = "DELETE FROM news WHERE news_id = $id";

mysqli_query($conn, $sql);

header("Location: manage_news.php");
?>