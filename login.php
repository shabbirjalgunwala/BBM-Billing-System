<?php
session_start();
require_once("include/connection.php");

if (isset($_POST['username'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);   // same as database

    $sql = "SELECT * FROM login WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

        // ===== SESSION SETUP =====
        $_SESSION['username']    = $row['username'];
        $_SESSION['user_id']     = $row['id'];
        $_SESSION['emp_id']      = $row['id'];
        $_SESSION['admin']       = (int)$row['admin']; 
        $_SESSION['transaction'] = 0;

        header("Location: index.php");
        exit;

    } else {
        $error = "Incorrect Username or Password";
    }
}
?>

<style>
    /* Reset and Base Styles */
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #ffffff;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Main Layout Wrapper */
    .main-wrapper {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #fff; /* Or a very light gray if preferred */
    }

    /* The Card Container */
    .login-card {
        width: 900px;
        height: 550px;
        background: white;
        border-radius: 40px; /* Large rounded corners */
        display: flex;
        border: 2px solid #a7f3d0; /* Light green border around whole card */
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        position: relative;
    }

    /* --- Right Panel Styles --- */
    .right-panel {
        width: 75%;
        background-color: #f0f4f8; /* Light grayish/blue background */
        padding: 50px 60px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        border-top-left-radius: 40px; /* Curve inside */
        border-bottom-left-radius: 40px;
        position: relative;
    }

    /* The "Login" Badge at top left of form area */
    .badge-container {
        margin-bottom: 40px;
    }

    .login-badge {
        background-color: #69f0ae; /* Mint green */
        color: #004d40;
        padding: 8px 25px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 16px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    /* Form Styles */
    .form-container {
        width: 100%;
    }

    .input-group {
        margin-bottom: 25px;
    }

    .input-group label {
        display: block;
        font-size: 14px;
        color: #666;
        margin-bottom: 8px;
        font-weight: 500;
    }

    /* Text Inputs */
    input[type="text"],
    input[type="password"] {
        width: 100%;
        padding: 15px 20px;
        background-color: #dfe4ea; /* Darker gray for input bg */
        border: none;
        border-radius: 12px;
        font-size: 14px;
        color: #333;
        outline: none;
        transition: background 0.3s;
    }

    input[type="text"]:focus,
    input[type="password"]:focus {
        background-color: #d1d8e0;
    }

    /* Password with Toggle Button */
    .password-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .password-wrapper input {
        padding-right: 70px; /* Space for the button */
    }

    #toggleBtn {
        position: absolute;
        right: 10px;
        background: #ffffff;
        border: none;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 12px;
        cursor: pointer;
        font-weight: 600;
        color: #333;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    #toggleBtn:hover {
        background-color: #f7f7f7;
    }

    /* Submit Button */
    .action-container {
        margin-top: 20px;
    }

    .submit-btn {
        background-color: #69f0ae; /* Mint Green */
        color: #004d40; /* Dark Green Text */
        border: none;
        padding: 12px 40px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 12px;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(105, 240, 174, 0.4);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(105, 240, 174, 0.6);
    }

    /* Messages */
    .error-msg {
        color: #e74c3c;
        background: #fadbd8;
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        text-align: center;
    }

    .success-msg {
        color: #27ae60;
        font-weight: bold;
        text-align: center;
        margin-bottom: 20px;
    }
    .left-panel{
        padding: 30px;
        display:block;
    }
    .hero-image{
        display: flex;
        justify-content: center;
    }
    .hero-image img{
        margin-top: 25px;
        width: 95%;
        height: auto;
    }
    .green-text{
        color: #27ae60;
    }
    .orange-text{
        color: orangered;
    }
    .black-text{
        color: black;
    }
</style>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BBM Bill Management System</title>
    <link rel="stylesheet" type="text/css" href="rcss//login.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
        function togglePassword() {
            var x = document.getElementById("passwordInput");
            var btn = document.getElementById("toggleBtn");
            if (x.type === "password") {
                x.type = "text";
                btn.innerHTML = "Hide";
            } else {
                x.type = "password";
                btn.innerHTML = "Show";
            }
        }
    </script>
</head>

<body>

<div class="main-wrapper">
    <div class="login-card">
        
        <div class="left-panel">
            <div class="brand-text">
                <h1 style="color:navy;">BURHANI <span class="green-text">BUILDING</span> MATERIAL</h1>
                <h2 class="orange-text">BILL <span class="black-text">MANAGEMENT</span> SYSTEM</h2>
                <p class="slogan">Manage Smarter. Sell Faster. Grow Better.</p>
            </div>
            <div class="hero-image">
                <img src="images//logo.png" alt="Supermarket Cart" />
            </div>
        </div>

        <div class="right-panel">
            
            <div class="badge-container">
                <span class="login-badge">Login</span>
            </div>

            <div class="form-container">
                <?php
                if (isset($_SESSION['username'])) {
                    echo "<div class='success-msg'>You are logged in. <a href='index.php'>Go to Dashboard</a></div>";
                } else {
                    if (isset($error)) echo "<div class='error-msg'>$error</div>";
                ?>
                
                <form method="post" action="login.php">
                    
                    <div class="input-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" placeholder="Enter username" required>
                    </div>

                    <div class="input-group">
                        <label for="password">Password</label>
                        <div class="password-wrapper">
                            <input type="password" id="passwordInput" name="password" placeholder="Enter password" required>
                            <button type="button" id="toggleBtn" onclick="togglePassword()">Show</button>
                        </div>
                    </div>

                    <div class="action-container">
                        <button type="submit" class="submit-btn">Login</button>
                    </div>

                </form>
                <?php } ?>
            </div>
        </div>
        
    </div>
</div>

</body>
</html>
