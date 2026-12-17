<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.html");
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin Panel</title>

</head>

<body>



    <div class="dashboard">
        <h1>Welcome Admin</h1>

        <div class="card-container">

            <div class="card">
                <a href="admin/admin_dashboard.php">
                    <h2>Admin Dashboard</h2>
                    <p>Manage Lost & Found Items</p>
                </a>
            </div>

            <div class="card">
                <a href="admin/admin_tickets.php">
                    <h2>Helpdesk Tickets</h2>
                    <p>View User Tickets</p>
                </a>
            </div>

            <div class="card">
                <a href="admin/admin_handed_items.php" style="color: #28a745;">
                    <h2>📋 Handed Items</h2>
                    <p>View Items Handed Over</p>
                </a>
            </div>

            <div class="card logout">
                <a href="php/logout.php">
                    <h2>Logout</h2>
                </a>
            </div>

        </div>
    </div>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            height: 70vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(-45deg, #0cf714, #6607a5, #0cf714, #00b3ff, #380b6c);
            background-size: 400% 400%;
            animation: gradientBG 10s ease infinite;
        }

        /* Background moving animation */
        @keyframes gradientBG {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }


        .dashboard {
            text-align: center;
            padding-top: 50px;
        }

        .card-container {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 40px;
        }

        .card {
            background: white;
            padding: 30px;
            width: 250px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card a {
            text-decoration: none;
            color: #007bff;
        }

        .logout a {
            color: red;
        }
    </style>

</body>

</html>