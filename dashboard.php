<?php
session_start();
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Check cookie for theme preference
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';

// Determine theme colors
if ($theme === 'dark') {
    $bg_color = '#1a1a1a';
    $text_color = '#ffffff';
    $card_bg = '#2d2d2d';
    $border_color = '#444';
} else {
    $bg_color = '#f5f5f5';
    $text_color = '#333333';
    $card_bg = '#ffffff';
    $border_color = '#ddd';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Grade Portal</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: <?php echo $bg_color; ?>;
            color: <?php echo $text_color; ?>;
            min-height: 100vh;
            padding: 2rem;
            transition: background-color 0.3s, color 0.3s;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        header {
            background-color: <?php echo $card_bg; ?>;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border: 1px solid <?php echo $border_color; ?>;
        }
        h1 {
            margin-bottom: 0.5rem;
        }
        .welcome {
            color: #667eea;
            margin-bottom: 1rem;
        }
        .nav {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-top: 1rem;
        }
        .nav a {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .nav a:hover {
            background: #5568d3;
        }
        .logout-btn {
            background: #dc3545 !important;
            margin-left: auto;
        }
        .logout-btn:hover {
            background: #c82333 !important;
        }
        .content {
            background-color: <?php echo $card_bg; ?>;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border: 1px solid <?php echo $border_color; ?>;
        }
        .info-box {
            background: <?php echo $theme === 'dark' ? '#3d3d3d' : '#f8f9fa'; ?>;
            padding: 1.5rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            border-left: 4px solid #667eea;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Student Grade Portal</h1>
            <div class="welcome">
                Welcome, <?php echo htmlspecialchars($_SESSION['name'] ?? 'Student'); ?>!
                (ID: <?php echo htmlspecialchars($_SESSION['student_id'] ?? ''); ?>)
            </div>
            <div class="nav">
                <a href="dashboard.php">Dashboard</a>
                <a href="preference.php">Theme Preferences</a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </header>
        
        <div class="content">
            <div class="info-box">
                <h2>Dashboard Overview</h2>
                <p>This is your student dashboard. Use the navigation links above to access different sections of the portal.</p>
            </div>
            
            <div class="info-box">
                <h3>Current Theme: <?php echo ucfirst($theme); ?> Mode</h3>
                <p>You can change your theme preference by clicking on "Theme Preferences" in the navigation menu.</p>
            </div>
        </div>
    </div>
</body>
</html>

