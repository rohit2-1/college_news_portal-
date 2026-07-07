<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – College News Portal</title>
    
    <style>
        /* ==========================================================================
           Base Styles & Reset
           ========================================================================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #f3f4f6;
            color: #1f2937;
            line-height: 1.5;
        }

        /* ==========================================================================
           Dashboard Layout
           ========================================================================== */
        .dashboardpage {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .dashboardcard {
            background-color: #ffffff;
            width: 100%;
            max-width: 500px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            padding: 32px;
        }
        
        /* ==========================================================================
           Header Section
           ========================================================================== */
        .dashboardheader {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }

        .dashboardavatar {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            color: #ffffff;
            font-size: 24px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3);
        }

        .dashboardheader-label {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6b7280;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .dashboardheader-name {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
        }

        /* ==========================================================================
           Dividers & Titles
           ========================================================================== */
        .dashboarddivider {
            height: 1px;
            background-color: #e5e7eb;
            margin: 20px 0;
        }

        .dashboardsection-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #374151;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* ==========================================================================
           Button Group & Grid
           ========================================================================== */
        .dashboardbtngroup {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        @media (max-width: 480px) {
            .dashboardbtngroup {
                grid-template-columns: 1fr; 
            }
        }

        .dash-action-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 16px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.2s ease-in-out;
        }

        .dash-action-btn:active {
            transform: scale(0.97);
        }

        .btn-icon {
            font-size: 18px;
        }

        /* ==========================================================================
           Button Color Themes
           ========================================================================== */
        .btn-blue {
            background-color: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }
        .btn-blue:hover {
            background-color: #dbeafe;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.1);
        }

        .btn-green {
            background-color: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }
        .btn-green:hover {
            background-color: #dcfce7;
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.1);
        }

        .btn-purple {
            background-color: #faf5ff;
            color: #7e22ce;
            border: 1px solid #e9d5ff;
        }
        .btn-purple:hover {
            background-color: #f3e8ff;
            box-shadow: 0 4px 12px rgba(147, 51, 234, 0.1);
        }

        .btn-red {
            background-color: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }
        .btn-red:hover {
            background-color: #fee2e2;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.1);
        }
    </style>
</head>
<body>

<div class="dashboardpage">

    <!-- Card -->
    <div class="dashboardcard">
  <a href="../index.php" aria-label="Close" style="float:right;
 text-decoration:none;
  color: #ff4d4d;
   font-size: 35px;
    font-weight: bold;
  

    ">&times;</a>
        <!-- Header -->
        <div class="dashboardheader">
            
            <div class="dashboardavatar">
                <?php echo strtoupper(substr($_SESSION['admin'], 0, 1)); ?>
            </div>
            <div>
                <p class="dashboardheader-label">Administrator</p>
                <h1 class="dashboardheader-name">
                  You are logged in as: <?php echo htmlspecialchars($_SESSION['admin']); ?>
                </h1>
            </div>
        </div>

        <div class="dashboarddivider"></div>

        <h2 class="dashboardsection-title">⚙️ Dashboard</h2>

        <!-- Buttons -->
        <div class="dashboardbtngroup">

            <a href="add_news.php" class="dash-action-btn btn-blue">
                <span class="btn-icon">📝</span>
                <span>Add News</span>
            </a>

            <a href="manage_news.php" class="dash-action-btn btn-green">
                <span class="btn-icon">📋</span>
                <span>Manage News</span>
            </a>

            <a href="../index.php" class="dash-action-btn btn-purple">
                <span class="btn-icon">🌐</span>
                <span>View Site</span>
            </a>

            <a href="logout.php" class="dash-action-btn btn-red">
                <span class="btn-icon">🚪</span>
                <span>Logout</span>
            </a>

        </div>

    </div><!-- /dash-card -->

</div><!-- /dash-page -->

</body>
</html>