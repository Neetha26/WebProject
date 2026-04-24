<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Management | Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: #f1f3f6;
            display: flex;
        }

        .sidebar {
            width: 250px;
            background-color: #1f2937;
            color: #fff;
            height: 100vh;
            position: sticky;
            top: 0;
            display: flex;
            flex-direction: column;
            padding-top: 20px;
        }

        .sidebar .admin-info {
            text-align: center;
            padding: 20px 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar .admin-info img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            margin-bottom: 10px;
        }

        .sidebar .admin-info h3 {
            font-size: 18px;
            margin: 0;
            font-weight: 600;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            color: #cbd5e1;
            text-decoration: none;
            transition: 0.3s ease;
            font-size: 15px;
        }

        .nav-link:hover {
            background-color: #374151;
            color: #fff;
        }

        .nav-link.logout {
            margin-top: auto;
            background-color: #dc3545;
            color: white;
        }

        .nav-link.logout:hover {
            background-color: #b02a37;
        }

        .nav-link i {
            margin-right: 12px;
            font-size: 18px;
        }

        .main-content {
            flex-grow: 1;
            padding: 40px;
        }

        .main-content h2 {
            font-size: 28px;
            margin-bottom: 10px;
            color: #1f2937;
        }

        .main-content p {
            font-size: 16px;
            color: #6b7280;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                padding: 20px;
            }
        }
    </style>
    <!-- Font Awesome for icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>

<div class="sidebar">
    <div class="admin-info">
        <img src="https://i.ibb.co/LdWkF7q/admin-avatar.png" alt="Admin Avatar">
        <h3>Admin Panel</h3>
    </div>
    <a class="nav-link" href="add_room.php"><i class="fas fa-bed"></i> Add Rooms</a>
    <a class="nav-link" href="check_bookings.php"><i class="fas fa-calendar-check"></i> Check Bookings</a>
    <a class="nav-link" href="check_messages.php"><i class="fas fa-envelope"></i> Check Messages</a>
    <a class="nav-link" href="admin_testimonicals.php"><i class="fas fa-comment-dots"></i> Testimonials</a>
    <a class="nav-link" href="admin_facilities.php"><i class="fas fa-cogs"></i> Facilities</a>
    <a class="nav-link" href="manage_users.php"><i class="fas fa-users-cog"></i> Manage Users</a>
    <a class="nav-link logout" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main-content">
    <h2>Welcome, Admin</h2>
    <p>Use the sidebar to manage rooms, bookings, user accounts, and more. This panel gives you full control over the system’s functionality.</p>
</div>

</body>
</html>
