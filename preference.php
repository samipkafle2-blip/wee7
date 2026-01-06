<?php
session_start();
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$message = '';
$message_type = '';

// Handle theme selection
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $theme = $_POST['theme'] ?? 'light';
    
    if (in_array($theme, ['light', 'dark'])) {
        // Set cookie for 30 days
        setcookie('theme', $theme, time() + 86400 * 30, '/');
        $message = 'Theme preference saved successfully!';
        $message_type = 'success';
        
        // Refresh to apply theme immediately
        header('Refresh: 1; url=preference.php');
    } else {
        $message = 'Invalid theme selection!';
        $message_type = 'error';
    }
}

// Get current theme
$current_theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';

// Determine theme colors
if ($current_theme === 'dark') {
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
    <title>Theme Preferences - Student Grade Portal</title>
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
            max-width: 800px;
            margin: 0 auto;
        }
        .card {
            background-color: <?php echo $card_bg; ?>;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border: 1px solid <?php echo $border_color; ?>;
        }
        h1 {
            margin-bottom: 1.5rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }
        .radio-group {
            display: flex;
            gap: 2rem;
            margin-top: 0.5rem;
        }
        .radio-option {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        input[type="radio"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
        button {
            padding: 0.75rem 2rem;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            margin-right: 1rem;
        }
        button:hover {
            background: #5568d3;
        }
        .back-link {
            display: inline-block;
            margin-top: 1rem;
            color: #667eea;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .message {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1.5rem;
        }
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .preview {
            margin-top: 1.5rem;
            padding: 1rem;
            background: <?php echo $current_theme === 'dark' ? '#3d3d3d' : '#f8f9fa'; ?>;
            border-radius: 5px;
            border: 1px solid <?php echo $border_color; ?>;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Theme Preferences</h1>
            
            <?php if ($message): ?>
                <div class="message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Select Theme:</label>
                    <div class="radio-group">
                        <div class="radio-option">
                            <input type="radio" id="light" name="theme" value="light" 
                                   <?php echo $current_theme === 'light' ? 'checked' : ''; ?>>
                            <label for="light" style="font-weight: normal; margin: 0;">Light Mode</label>
                        </div>
                        <div class="radio-option">
                            <input type="radio" id="dark" name="theme" value="dark" 
                                   <?php echo $current_theme === 'dark' ? 'checked' : ''; ?>>
                            <label for="dark" style="font-weight: normal; margin: 0;">Dark Mode</label>
                        </div>
                    </div>
                </div>
                
                <button type="submit">Save Preference</button>
            </form>
            
            <div class="preview">
                <h3>Current Theme Preview</h3>
                <p>This page is currently displayed in <strong><?php echo ucfirst($current_theme); ?> Mode</strong>.</p>
                <p>The theme preference is stored in a cookie and will persist for 30 days.</p>
            </div>
            
            <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
        </div>
    </div>
</body>
</html>

