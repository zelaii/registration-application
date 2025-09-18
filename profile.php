<?php
// profile.php - Profile Display Page
session_start();

// Check if user data exists in SESSION
if (!isset($_SESSION['user_name'])) {
    header("Location: index.php");
    exit();
}

// Handle GET parameter
$view_mode = isset($_GET['view']) ? $_GET['view'] : 'basic';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .profile-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .profile-info {
            margin-bottom: 15px;
        }
        .profile-info strong {
            display: inline-block;
            min-width: 150px;
        }
        .concept-demo {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #28a745;
        }
        .concept-demo h3 {
            margin-top: 0;
            color: #28a745;
        }
        .buttons {
            text-align: center;
            margin-top: 30px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 5px;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        .btn-success {
            background-color: #28a745;
            color: white;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .get-demo {
            background-color: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #ffeaa7;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>👤 User Profile</h1>

        <div class="get-demo">
            <strong>GET Parameter Demo:</strong> 
            Current view mode = <code><?php echo htmlspecialchars($view_mode); ?></code>
            (from URL: <code>?view=<?php echo htmlspecialchars($view_mode); ?></code>)
        </div>

        <?php if ($view_mode === 'details'): ?>
            <div class="profile-card">
                <h2>🎉 Registration Complete!</h2>
                <div class="profile-info">
                    <strong>📛 Name:</strong> <?php echo $_SESSION['user_name']; ?>
                </div>
                <div class="profile-info">
                    <strong>🎂 Age:</strong> <?php echo $_SESSION['user_age']; ?> years old
                </div>
                <div class="profile-info">
                    <strong>📧 Email:</strong> <?php echo $_SESSION['user_email']; ?>
                </div>
                <div class="profile-info">
                    <strong>⏰ Registered:</strong> <?php echo $_SESSION['registration_time']; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="profile-card">
                <h2>Basic Profile View</h2>
                <div class="profile-info">
                    <strong>👋 Hello:</strong> <?php echo $_SESSION['user_name']; ?>
                </div>
                <p><em>Use the "Detailed View" button below to see more information!</em></p>
            </div>
        <?php endif; ?>

       

        <div class="buttons">
            <a href="profile.php?view=basic" class="btn btn-secondary">📋 Basic View (GET)</a>
            <a href="profile.php?view=details" class="btn btn-primary">📊 Detailed View (GET)</a>
            <a href="index.php" class="btn btn-success">🔄 New Registration</a>
            <a href="logout.php" class="btn" style="background-color: #dc3545; color: white;">🚪 Clear Session</a>
        </div>

        <div style="margin-top: 30px; padding: 15px; background-color: #e9ecef; border-radius: 5px; text-align: center; font-size: 14px;">
            <strong>Session Data Stored:</strong><br>
            <?php 
            echo "Variables: " . count($_SESSION) . " | ";
            echo "Session Active: " . (session_status() === PHP_SESSION_ACTIVE ? 'Yes' : 'No');
            ?>
        </div>
    </div>
</body>
</html>