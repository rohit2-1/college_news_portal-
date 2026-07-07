<?php
include("config/db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College News Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="public-container">

    <div class="page-layout">

        <!-- ── LEFT SIDEBAR ── -->
        <aside class="sidebar">

            <!-- Search -->
            <form method="GET" action="">
                <div class="sidebar-search">
                    <input
                        type="text"
                        name="search"
                        placeholder="Search 🔍"
                        value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <?php
                    /* keep category filter when searching */
                    if(isset($_GET['category']) && $_GET['category'] != ""){
                        echo '<input type="hidden" name="category" value="'.htmlspecialchars($_GET['category']).'">';
                    }
                    ?>
                </div>
            </form>

            <!-- Categories -->
            <h3>News Categories</h3>
            <ul class="category-list">
                <li>
                    <a href="index.php"
                       class="<?php echo (!isset($_GET['category']) || $_GET['category'] == '') ? 'active' : ''; ?>">
                        All News
                    </a>
                </li>
                <?php
                $cat = mysqli_query($conn, "SELECT * FROM category ORDER BY category_name ASC");
                while($c = mysqli_fetch_assoc($cat)){
                    $active = (isset($_GET['category']) && $_GET['category'] == $c['category_id']) ? 'active' : '';
                ?>
                <li>
                    <a href="index.php?category=<?php echo $c['category_id']; ?><?php echo (isset($_GET['search']) && $_GET['search'] != '') ? '&search='.urlencode($_GET['search']) : ''; ?>"
                       class="<?php echo $active; ?>">
                        <?php echo htmlspecialchars($c['category_name']); ?>
                    </a>
                </li>
                <?php } ?>
            </ul>

        </aside>

        <!-- ── MAIN CONTENT ── -->
        <main class="main-content">

            <h2 class="section-title">Latest News Feed</h2>

            <div class="news-grid">

            <?php
                // ── Pagination settings ──
                $per_page    = 6;
                $current_page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
                $offset      = ($current_page - 1) * $per_page;

                // ── Filters ──
                $where = [];

                if(isset($_GET['search']) && $_GET['search'] != ""){
                    $search = mysqli_real_escape_string($conn, $_GET['search']);
                    $where[] = "(title LIKE '%$search%' OR content LIKE '%$search%')";
                }

                if(isset($_GET['category']) && $_GET['category'] != ""){
                    $category = (int)$_GET['category'];
                    $where[] = "news.category_id = $category";
                }

                $where_sql = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

                // ── Total count for pagination ──
                $count_sql  = "SELECT COUNT(*) as total FROM news JOIN category ON news.category_id = category.category_id $where_sql";
                $count_res  = mysqli_query($conn, $count_sql);
                $total_rows = mysqli_fetch_assoc($count_res)['total'];
                $total_pages = ceil($total_rows / $per_page);

                // ── Fetch current page rows ──
                $sql = "SELECT news.*, category.category_name
                        FROM news
                        JOIN category ON news.category_id = category.category_id
                        $where_sql
                        ORDER BY publish_date DESC
                        LIMIT $per_page OFFSET $offset";

                $result = mysqli_query($conn, $sql);

                if($total_rows == 0){
                    echo '<p style="color:#7a95aa; grid-column:1/-1; padding:20px 0;">No news articles found.</p>';
                }

                // ── Build base URL (preserve search & category) ──
                $query_params = [];
                if(isset($_GET['search'])   && $_GET['search']   != '') $query_params['search']   = $_GET['search'];
                if(isset($_GET['category']) && $_GET['category'] != '') $query_params['category'] = $_GET['category'];
                $base_url = 'index.php?' . http_build_query($query_params);
                $base_url .= $query_params ? '&' : '';

                while($row = mysqli_fetch_assoc($result)){
            ?>

                <div class="news-card">

                    <?php if($row['image'] != ""){ ?>
                        <img
                            class="card-img"
                            src="uploads/<?php echo htmlspecialchars($row['image']); ?>"
                            alt="<?php echo htmlspecialchars($row['title']); ?>">
                    <?php } else { ?>
                        <div class="card-img-placeholder">400 × 200</div>
                    <?php } ?>

                    <div class="card-body">

                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>

                        <p><?php echo htmlspecialchars(substr($row['content'], 0, 110)) . "..."; ?></p>

                        <div class="card-footer">
                            <span class="card-date">
                                <span class="cal-icon">📅</span>
                                <?php echo date("M d, Y", strtotime($row['publish_date'])); ?>
                            </span>
                            <a href="news_details.php?id=<?php echo $row['news_id']; ?>" class="read-more">
                                Read More
                            </a>
                        </div>

                    </div>
                </div>

            <?php } ?>

            </div><!-- /news-grid -->

            <!-- ── PAGINATION ── -->
            <?php if($total_pages > 1){ ?>
            <div class="pagination">

                <!-- Previous -->
                <?php if($current_page > 1){ ?>
                    <a href="<?php echo $base_url; ?>page=<?php echo $current_page - 1; ?>" class="page-btn">&#8592;</a>
                <?php } else { ?>
                    <span class="page-btn disabled">&#8592;</span>
                <?php } ?>

                <!-- Page numbers -->
                <?php
                $range = 2;
                $start = max(1, $current_page - $range);
                $end   = min($total_pages, $current_page + $range);

                if($start > 1){
                    echo '<a href="'.$base_url.'page=1" class="page-btn">1</a>';
                    if($start > 2) echo '<span class="page-dots">...</span>';
                }

                for($i = $start; $i <= $end; $i++){
                    $active = ($i == $current_page) ? ' active' : '';
                    echo '<a href="'.$base_url.'page='.$i.'" class="page-btn'.$active.'">'.$i.'</a>';
                }

                if($end < $total_pages){
                    if($end < $total_pages - 1) echo '<span class="page-dots">...</span>';
                    echo '<a href="'.$base_url.'page='.$total_pages.'" class="page-btn">'.$total_pages.'</a>';
                }
                ?>

                <!-- Next -->
                <?php if($current_page < $total_pages){ ?>
                    <a href="<?php echo $base_url; ?>page=<?php echo $current_page + 1; ?>" class="page-btn">&#8594;</a>
                <?php } else { ?>
                    <span class="page-btn disabled">&#8594;</span>
                <?php } ?>

            </div>
            <p class="pagination-info">
                Page <?php echo $current_page; ?> of <?php echo $total_pages; ?>
                &nbsp;&middot;&nbsp; <?php echo $total_rows; ?> articles
            </p>
            <?php } ?>

        </main>

        <!-- ── RIGHT SIDEBAR ── -->
        <aside class="right-sidebar">

            <!-- Admin Quick Links -->
            <div class="right-sidebar-card">
                <h3 class="right-sidebar-title">Admin Page Links</h3>
                <ul class="quick-links-list">
                    <li>
                        <a href="admin/add_news.php" class="quick-link-btn">
                            <span class="quick-link-text">Publish News</span>
                        </a>
                    </li>
                    
                    <li>
                        <a href="admin/manage_news.php" class="quick-link-btn">
                            <span class="quick-link-text">Manage News</span>
                        </a>
                    </li>
                    <li>
                        <a href="admin/dashboard.php" class="quick-link-btn">
                            <span class="quick-link-text">Dashboard</span>
                        </a>
                    </li>
                </ul>
            </div>

            
        </aside>

    </div><!-- /page-layout -->

</div><!-- /public-container -->

</body>
</html>