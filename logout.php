<?php
session_start();
if(isset($_SESSION['username'])){
    session_destroy(); 
}
require_once("include/connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Supermarket Management</title>
    
    <style>
        body {
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .logout-card {
            background: #fff;
            width: 90%;
            max-width: 450px;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border: 1px solid #eaeaea;
            text-align: center;
        }

        /* Success Icon (Restored) */
        .success-icon {
            font-size: 60px;
            color: #28a745; /* Green */
            margin-bottom: 15px;
            line-height: 1;
            display: block;
        }

        /* Project Name Text (Replaced Logo) */
        .project-name {
            color: #666;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #f0f0f0; /* Subtle divider line */
        }

        h1 {
            color: #002244;
            font-size: 26px;
            font-weight: 700;
            margin: 0 0 15px 0;
            text-transform: uppercase;
        }

        p {
            color: #666;
            font-size: 16px;
            margin-bottom: 35px;
            line-height: 1.6;
        }

        .btn-primary-styled {
            background-color: #003366;
            color: #fff;
            padding: 12px 35px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            width: 100%;
            box-sizing: border-box;
        }

        .btn-primary-styled:hover {
            background-color: #002244;
            box-shadow: 0 5px 15px rgba(0, 34, 68, 0.2);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <div class="logout-card">
        
        <div class="project-name">Supermarket Management System</div>

        <div class="success-icon">✓</div>

        <h1>Logged Out</h1>
        
        <p>
            You have been securely logged out.<br>
            Thank you for using the system.
        </p>

        <a href="login.php" class="btn-primary-styled">Log In Again</a>

    </div>

</body>
</html>