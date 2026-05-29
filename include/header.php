<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once("connection.php");

// login check
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>       
    <style>
        /* --- GLOBAL RESET & FONTS --- */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4fff9; /* Very light mint bg */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* --- MAIN CONTAINER (The rounded box) --- */
        .main-wrapper {
            width: 90%;
            max-width: 1200px;
            background: #fff;
            border-radius: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            border: 4px solid #a8e6cf; /* Light green border glow */
            min-height: 80vh;
            display: flex;
            flex-direction: column;
        }

        /* --- HEADER SECTION --- */
        .app-header {
            background: linear-gradient(90deg, #84fab0 0%, #8fd3f4 100%); /* Green/Blue gradient */
            background-color: #88e0c2; /* Fallback */
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #7bc4aa;
            position: relative;
            z-index: 10000; /* Ensures header stays at the very top */
        }

        .header-title h1 {
            color: #2f4f4f;
            font-size: 24px;
            margin-bottom: 5px;
        }
        .header-title h1 span.green { color: #2e8b57; }
        
        .header-title p {
            color: #444;
            font-size: 14px;
            opacity: 0.8;
        }

        .header-controls {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap; 
            justify-content: flex-end;
        }

        /* Style for all buttons */
        .btn-pill {
            background: rgba(255, 255, 255, 0.3);
            border: 1px solid rgba(0,0,0,0.1);
            padding: 10px 20px;
            border-radius: 20px; 
            text-decoration: none;
            color: #003366;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 14px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-pill:hover {
            background: rgba(255, 255, 255, 0.6);
            transform: translateY(-2px);
            cursor: pointer;
        }
        
        .btn-disabled {
            cursor: not-allowed;
            pointer-events: none;
        }

        .btn-menu {
            display: none;
        }

        /* --- LAYOUT BODY (Sidebar + Content) --- */
        .app-body {
            display: flex;
            flex: 1; 
            position: relative; /* Crucial for absolute positioning the dropdown */
        }

        /* Hide overlay on desktop */
        .menu-overlay {
            display: none; 
        }

        /* --- SIDEBAR (Desktop Default) --- */
        .sidebar {
            width: 260px;
            background-color: #f0f0f0; 
            border-right: 2px solid #e0e0e0;
            padding-top: 10px;
        }

        .sidebar ul { list-style: none; }
        
        .sidebar li a {
            display: block;
            padding: 15px 25px;
            color: #444;
            text-decoration: none;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px; 
            border-bottom: 1px solid #ddd;
            background: linear-gradient(to bottom, #f9f9f9, #ececec);
            font-size: 14px;
            transition: background 0.2s;
        }

        .sidebar li a:hover {
            background: #e0e0e0;
            color: #000;
        }

        /* --- RIGHT CONTENT AREA --- */
        .content-area {
            flex: 1;
            padding: 40px;
            background: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* =========================================
           RESPONSIVE MEDIA QUERIES
           ========================================= */

        /* --- Tablet View (max-width: 992px) --- */
        @media screen and (max-width: 992px) {
            
            .btn-menu {
                display: inline-block;
            }

            /* --- BACKGROUND BLUR OVERLAY --- */
            .menu-overlay {
                display: block;
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%; 
                background: rgba(244, 255, 249, 0.4); /* Slight tint to match body */
                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px); /* For iOS support */
                z-index: 9998; /* Sits right underneath the menu */
                
                /* Animation properties */
                visibility: hidden;
                opacity: 0;
                transition: all 0.3s ease;
            }

            .menu-overlay.active {
                visibility: visible;
                opacity: 1;
            }

            /* --- SLIDING DROPDOWN MENU --- */
            .sidebar {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: auto; /* Hugs the content size */
                background-color: #f4fff9; 
                border-right: none;
                border-bottom: 2px solid #7bc4aa;
                box-shadow: 0 15px 25px rgba(0,0,0,0.15); /* Slightly softer, larger shadow */
                z-index: 9999; 
                padding-top: 5px;
                padding-bottom: 10px;
                
                /* Animation properties */
                visibility: hidden;
                opacity: 0;
                transform: translateY(-15px); /* Starts slightly moved up */
                transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1); /* Smooth snap-down effect */
            }

            .sidebar.active {
                visibility: visible;
                opacity: 1;
                transform: translateY(0); /* Drops into place smoothly */
            }

            .sidebar li a {
                text-align: center;
                padding: 18px 20px;
                font-size: 15px;
            }
        }

        /* --- Mobile View (max-width: 768px) --- */
        @media screen and (max-width: 768px) {
            .main-wrapper {
                width: 100%;
                border: none;
                border-radius: 0;
            }
            .app-header {
                flex-direction: column;
                align-items: center; 
                text-align: center;
                padding: 20px 15px;
                gap: 15px;
            }
            .header-title h1 {
                font-size: 22px;
            }
            .header-controls {
                width: 100%;
                justify-content: center; 
                gap: 8px; 
            }
            .btn-pill {
                padding: 8px 12px;
                font-size: 12px;
            }
            .content-area {
                padding: 20px;
            }
        }
    </style>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BBM Bill Management System</title>       
    <link rel="stylesheet" type="text/css" href="rcss//header.css">
    
    <script>
        function toggleDropdownMenu(e) {
            if(e) e.preventDefault(); 
            var sidebar = document.querySelector('.sidebar');
            var menuBtn = document.querySelector('.btn-menu');
            var overlay = document.querySelector('.menu-overlay');
            
            if(sidebar) {
                // Toggle active classes on both the sidebar and the blur overlay
                sidebar.classList.toggle('active');
                if(overlay) overlay.classList.toggle('active');
                
                if(sidebar.classList.contains('active')) {
                    menuBtn.innerHTML = "MENU &uarr;"; 
                } else {
                    menuBtn.innerHTML = "MENU &darr;"; 
                }
            }
        }
    </script>
</head>

<body>
<div class="main-wrapper">
    <div class="app-header">
        <div class="header-title">
            <h1>Burhani <span class="green">Building Material</span> Billing System </h1>
            <p>Manage Smarter. Sell Faster. Grow Better.</p>
        </div>
        
        <div class="header-controls">
            <a href="#" class="btn-pill btn-menu" onclick="toggleDropdownMenu(event)">MENU &darr;</a>
            
            <?php
                if(isset($_SESSION['username'])){
                    $display_name = strtoupper($_SESSION['username']);
                    echo "<a href='#' class='btn-pill btn-disabled'>$display_name</a>";
                    echo "<a href='logout.php' class='btn-pill'>LOGOUT</a>";
                } else {
                    echo "<a href='login.php' class='btn-pill'>LOGIN</a>";
                }
            ?>
        </div>
    </div>
    
    <div class="app-body">
        <div class="menu-overlay" onclick="toggleDropdownMenu()"></div>