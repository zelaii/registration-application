<?php
// index.php - Registration Form
session_start();

// Handle POST form submission
if ($_POST) {
    if (isset($_POST['name']) && isset($_POST['age']) && isset($_POST['email'])) {
        // Store form data in SESSION
        $_SESSION['user_name'] = htmlspecialchars($_POST['name']);
        $_SESSION['user_age'] = htmlspecialchars($_POST['age']);
        $_SESSION['user_email'] = htmlspecialchars($_POST['email']);
        $_SESSION['registration_time'] = date('Y-m-d H:i:s');
        
        // Redirect to profile page with GET parameter
        header("Location: profile.php?view=details");
        exit();
    } else {
        $error = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Registration System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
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
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        input[type="text"], input[type="email"], input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .error {
            color: red;
            margin-bottom: 15px;
            text-align: center;
        }
        .note {
            background-color: #e7f3ff;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #007bff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 Mini Registration System</h1>
        
     

        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- POST Form -->
        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" required>
            </div>

            <div class="form-group">
                <label for="age">Age:</label>
                <input type="number" id="age" name="age" min="1" max="120" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <input type="submit" value="Register & View Profile">
        </form>

        <?php if (isset($_SESSION['user_name'])): ?>
            <div style="margin-top: 20px; text-align: center;">
                <p><strong>Already registered?</strong></p>
                <a href="profile.php?view=details" style="color: #007bff; text-decoration: none;">
                    🔗 View Your Profile (GET example)
                </a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>