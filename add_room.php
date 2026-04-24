<?php
require_once('db.php'); // Ensure the database connection is included

// Handle room deletion
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM available WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        echo "<script>alert('Room deleted successfully!'); window.location.href='add_room.php';</script>";
    } else {
        echo "Error deleting record: " . $stmt->error;
    }
    $stmt->close();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room_name = $_POST['room_name'];
    $max_adults = $_POST['max_adults'];
    $max_children = $_POST['max_children'];
    $price = $_POST['price'];
    $facilities = $_POST['facilities'];
    $features = $_POST['features'];
    $description = $_POST['description'];

    // Image Upload
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $image = $_FILES["image"]["name"];
    $image_temp = $_FILES["image"]["tmp_name"];
    $target_file = $target_dir . basename($image);

    if (move_uploaded_file($image_temp, $target_file)) {
        $stmt = $conn->prepare("INSERT INTO available (room_name, max_adults, max_children, price, image, facilities, features, description) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("siisssss", $room_name, $max_adults, $max_children, $price, $image, $facilities, $features, $description);

        if ($stmt->execute()) {
            echo "<script>alert('Room added successfully!'); window.location.href='add_room.php';</script>";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error uploading the image.";
    }
}

$rooms = $conn->query("SELECT * FROM available");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .container {
            max-width: 1100px;
            margin: 30px auto;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        .room-container {
            margin-top: 20px;
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.1);
        }
        .room-table img {
            width: 100px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }
        .room-details {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .room-card {
            flex: 1 1 calc(33.333% - 10px);
            background: #ffffff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.1);
        }
  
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
</head>
<body>

<!-- Sidebar -->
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

<div class="container">
    <h2 class="mb-4 text-center">Manage Bookings</h2>

    <div class="room-container">
        <h4>Add New Room</h4>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Room Name</label>
                <input type="text" name="room_name" class="form-control" required>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Max Adults</label>
                    <input type="number" name="max_adults" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Max Children</label>
                    <input type="number" name="max_children" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" name="price" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Facilities</label>
                <input type="text" name="facilities" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Features</label>
                <input type="text" name="features" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Room Image</label>
                <input type="file" name="image" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Room</button>
        </form>
    </div>

    <div class="room-container">
        <h4>Existing Rooms</h4>
        <div class="room-details">
            <?php while ($room = $rooms->fetch_assoc()): ?>
                <div class="room-card">
                    <img src="images/rooms/<?= $room['image'] ?>" alt="Room Image" class="img-fluid">
                    <h5><?= $room['room_name'] ?></h5>
                    <p><strong>Max Adults:</strong> <?= $room['max_adults'] ?> | <strong>Max Children:</strong> <?= $room['max_children'] ?></p>
                    <p><strong>Price:</strong> $<?= $room['price'] ?></p>
                    <p><strong>Facilities:</strong> <?= $room['facilities'] ?></p>
                    <p><strong>Features:</strong> <?= $room['features'] ?></p>
                    <p><strong>Description:</strong> <?= substr($room['description'], 0, 50) ?>...</p>
                    <a href="add_room.php?delete_id=<?= $room['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');">Delete</a>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

</body>
</html>
