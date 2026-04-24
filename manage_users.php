<?php
session_start();

// Admin session check (implement your own admin auth mechanism)
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "reservation";

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all users
$sql = "SELECT id, name, email, created_at FROM users ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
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
            body {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
            }

            .nav-link {
                width: 100%;
                text-align: center;
                justify-content: center;
                padding: 12px 10px;
            }

            .main-content {
                padding: 20px;
            }

            .sidebar .admin-info {
                display: none;
            }
        }
</style>
<body class="bg-light">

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

<div class="container mt-5">
    <h2 class="mb-4 text-center">Registered Users</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Registered On</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4">No users found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>

<?php
$conn->close();
?>
