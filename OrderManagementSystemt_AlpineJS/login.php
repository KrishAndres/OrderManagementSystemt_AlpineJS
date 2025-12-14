<?php 
session_start();
if(isset($_SESSION['username'])) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - K-Cottage POS</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Additional styles specific to login page */
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .auth-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-primary);
            border-radius: 20px;
            padding: 40px 35px;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
            width: 100%;
            max-width: 420px;
            animation: fadeIn 0.6s ease-out;
        }

        .auth-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--accent-gradient);
        }

        .auth-card h2 {
            background: var(--accent-gradient);
            color: var(--text-secondary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 28px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 10px;
        }

        .auth-card > p {
            text-align: center;
            color: var(--text-secondary);
            margin-bottom: 30px;
            font-size: 14px;
        }

        .login-footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid var(--border-primary);
        }

        .login-footer p {
            color: var(--text-secondary);
            margin-bottom: 16px;
            font-size: 14px;
        }

        .register-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 12px;
            border: 1px solid var(--border-primary);
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .register-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--border-secondary);
            transform: translateY(-1px);
        }

        .default-creds {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-primary);
            border-radius: 12px;
            padding: 16px;
            margin-top: 25px;
        }

        .default-creds p {
            color: var(--text-secondary);
            font-size: 13px;
            margin-bottom: 8px;
        }

        .default-creds .creds {
            color: var(--text-primary);
            font-size: 12px;
            font-family: 'Courier New', monospace;
            background: rgba(0, 0, 0, 0.3);
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid var(--border-primary);
        }

        /* Form group icons */
        .form-group {
            position: relative;
        }

        .form-group label::before {
            content: '';
            margin-right: 8px;
        }

        .form-group:nth-child(2) label::before {
            content: '';
        }

    
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <p><b> Admin Portal</b></p>
            
            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    <?php 
                    if($_GET['error'] == 'invalid_credentials') echo "Invalid username or password!";
                    if($_GET['error'] == 'empty_fields') echo "Please fill in all fields!";
                    ?>
                </div>
            <?php endif; ?>

            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?php 
                    if($_GET['success'] == 'registered') echo "Registration successful! Please login.";
                    if($_GET['success'] == 'logged_out') echo "You have been logged out successfully.";
                    ?>
                </div>
            <?php endif; ?>

            <form action="handleForms.php" method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>
                <button type="submit" name="loginBtn" class="btn" style="width: 100%; margin-top: 10px;">Sign In</button>
            </form>

        
</body>
</html>