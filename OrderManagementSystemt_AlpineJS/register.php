<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'superadmin') {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register New User - K-Cottage</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Additional styles specific to register page */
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
            max-width: 450px;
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

        .back-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid var(--border-primary);
        }

        .back-link a {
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

        .back-link a:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--border-secondary);
            transform: translateY(-1px);
        }


        /* Select styling */
        .form-control {
            width: 100%;
            padding: 14px 16px;
            background: var(--bg-input);
            border: 2px solid var(--border-primary);
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            color: var(--text-primary);
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent-primary);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        /* Role badge preview */
        .role-preview {
            display: flex;
            gap: 10px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .role-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid;
        }

        .badge-admin {
            background: rgba(59, 130, 246, 0.2);
            color: #93c5fd;
            border-color: rgba(59, 130, 246, 0.3);
        }

        .badge-superadmin {
            background: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            border-color: rgba(239, 68, 68, 0.3);
        }

   
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <p><b>Create a new admin account</b></p>
            
            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    <?php 
                    if($_GET['error'] == 'unauthorized') echo "Unauthorized access!";
                    if($_GET['error'] == 'empty_fields') echo "Please fill in all fields!";
                    if($_GET['error'] == 'user_exists') echo "Username already exists!";
                    ?>
                </div>
            <?php endif; ?>

            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    User registered successfully!
                </div>
            <?php endif; ?>

            <form action="handleForms.php" method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Enter username" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
                </div>
                
                <div class="form-group">
                    <label for="role">Role</label>
                    <select id="role" name="role" class="form-control" required onchange="updateRolePreview()">
                        <option value="admin">Admin</option>
                        <option value="superadmin">Super Admin</option>
                    </select>
                    
                    <!-- Role preview -->
                    <div class="role-preview">
                        <div class="role-badge badge-admin">Admin - POS Access & Product Management</div>
                        <div class="role-badge badge-superadmin" style="display: none;"> Super Admin - Full System Access</div>
                    </div>
                </div>
                
                <button type="submit" name="regBtn" class="btn" style="width: 100%; margin-top: 10px;">
                     Register User
                </button>
            </form>
            
            <div class="back-link">
                <a href="manage_users.php">
                    ← Back to User Management
                </a>
            </div>
        </div>
    </div>

    <script>
        // Update role preview based on selection
        function updateRolePreview() {
            const role = document.getElementById('role').value;
            const adminBadge = document.querySelector('.badge-admin');
            const superadminBadge = document.querySelector('.badge-superadmin');
            
            if (role === 'admin') {
                adminBadge.style.display = 'flex';
                superadminBadge.style.display = 'none';
            } else {
                adminBadge.style.display = 'none';
                superadminBadge.style.display = 'flex';
            }
        }

        // Initialize role preview
        document.addEventListener('DOMContentLoaded', function() {
            updateRolePreview();
            
            // Add interactive effects to inputs
            const inputs = document.querySelectorAll('.form-control');
            
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'scale(1.02)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'scale(1)';
                });
            });

            // Add password strength indicator (basic)
            const passwordInput = document.getElementById('password');
            passwordInput.addEventListener('input', function() {
                const strength = this.value.length;
                if (strength > 0) {
                    this.style.borderColor = strength >= 8 ? 'var(--success)' : 'var(--warning)';
                } else {
                    this.style.borderColor = 'var(--border-primary)';
                }
            });
        });
    </script>
</body>
</html>