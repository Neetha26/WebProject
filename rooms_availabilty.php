<?php
require('db_config.php'); // Include database connection

$checkin = $checkout = $adults = $children = "";

// Fetch all rooms initially
$query = "SELECT * FROM available";
$params = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $adults = $_POST['adults'];
    $children = $_POST['children'];
    $min_price = $_POST['min_price'];
    $max_price = $_POST['max_price'];

    $query = "SELECT * FROM available WHERE max_adults >= ? AND max_children >= ? AND price BETWEEN ? AND ?";
    $params = [$adults, $children, $min_price, $max_price];
}

// Execute query safely
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$available_rooms = $stmt->fetchAll(PDO::FETCH_ASSOC) ?? []; // Ensure array is never null
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Availability</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #f0f8ff;
        }
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .sidebar-container {
            position: fixed;
            left: 0;
            top: 60px;
            width: 280px;
            height: 100vh;
            background:rgb(255, 255, 255);
            padding: 20px;
            border-right: 1px solid #ddd;
            overflow-y: auto;
            border-radius: 10px;
        }
        .main-content {
            margin-left: 300px;
            padding: 20px;
            flex-grow: 1;
        }
        .room-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
            background: #fff;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        .room-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .room-details {
            padding: 15px;
        }
        .room-price {
            font-size: 1.2em;
            font-weight: bold;
            color: #28a745;
        }
        .btn-group {
            display: flex;
            justify-content: space-between;
        }
        .btn-group .btn {
            flex: 1;
            margin: 5px;
            font-size: 12px;
            padding: 6px;
        }
    </style>
</head>
<body>

<!-- navbar section-->
<nav class="navbar navbar-expand-lg navbar-light bg-white px-lg-3 py-lg-2 shadow-sm sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand me-5 fw-bold fs-3 h-font" href="index.php"><b>SHINE</b></a>
    <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav" me-auto mb-2 mb-lg-0>
        <li class="nav-item">
          <a class="nav-link active me-2" aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link me-2" href="rooms_availabilty.php">Rooms</a>
        </li>
        <li class="nav-item">
          <a class="nav-link me-2" href="facilities.php">Facilities</a>
        </li>
        <li class="nav-item">
          <a class="nav-link me-2" href="contact.php">Contact Us</a>
        </li>
        <li class="nav-item">
          <a class="nav-link me-2" href="about.php">About Us</a>
        </li>
        <li class="nav-item">
          <a class="nav-link me-2" href="testimonicals .php">Testimonicals</a>
        </li>
        <li class="nav-item">
          <a class="nav-link me-2" href="profile.php">Profile</a>
      </li>
      <li class="nav-item">
          <a class="nav-link me-2" href="login.php">login</a>
      </li>
      </u>
 
</nav>


<!-- Sidebar Form -->
<div class="sidebar-container">
    <h5>Check Room Availability</h5>
    <form method="POST">
        <label for="checkin">Check-in Date:</label>
        <input type="date" class="form-control mb-2" id="checkin" name="checkin" required value="<?php echo $checkin; ?>">
        
        <label for="checkout">Check-out Date:</label>
        <input type="date" class="form-control mb-2" id="checkout" name="checkout" required value="<?php echo $checkout; ?>">
        
        <label for="adults">Adults:</label>
        <input type="number" class="form-control mb-2" name="adults" required min="1" value="<?php echo $adults; ?>">
        
        <label for="children">Children:</label>
        <input type="number" class="form-control mb-2" name="children" required min="0" value="<?php echo $children; ?>">
        
        <label for="min_price">Min Price:</label>
        <input type="number" class="form-control mb-2" name="min_price" required min="1000" value="1000">
        
        <label for="max_price">Max Price:</label>
        <input type="number" class="form-control mb-3" name="max_price" required max="90000" value="90000">
        
        <button type="submit" class="btn btn-primary w-100">Search</button>
    </form>
</div>

<script>
    const today = new Date().toISOString().split('T')[0];

    const checkin = document.getElementById('checkin');
    const checkout = document.getElementById('checkout');

    checkin.min = today;
    checkout.min = today;

    checkin.addEventListener('change', () => {
        checkout.min = checkin.value;
        if (checkout.value < checkin.value) {
            checkout.value = checkin.value;
        }
    });
</script>


<!-- Main Content for Available Rooms -->
<div class="main-content">
    <h3 class="text-center">Available Rooms</h3>
    <div class="row mt-4">
        <?php if (!empty($available_rooms)) : ?>
            <?php foreach ($available_rooms as $room) : ?>
                <div class="col-md-6">
                    <div class="card room-card">
                        <?php
                        $imagePath = "images/rooms/" . ($room['image'] ?? 'default.jpg');
                        ?>
                        <img src="<?php echo $imagePath; ?>" alt="Room Image">
                        <div class="room-details">
                            <h5><?php echo ucfirst($room['room_name'] ?? 'Unknown Room'); ?></h5>
                            <p>Adults: <?php echo $room['max_adults'] ?? 0; ?> | Children: <?php echo $room['max_children'] ?? 0; ?></p>
                            <p class="room-price">₹<?php echo isset($room['price']) ? number_format($room['price'], 2) : 'N/A'; ?> / night</p>
                           
                            
                            <div class="btn-group">
                                <button class="btn btn-primary" onclick="window.location.href='room_details.php?id=<?php echo $room['id']; ?>'">
                                    More Details
                                </button>
                                
                                <button class="btn btn-success" onclick="window.location.href='payment.php?id=<?php echo $room['id']; ?>&price=<?php echo $room['price']; ?>'">
                                    Book Now
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <p class="text-center text-danger mt-3">No rooms available for the selected criteria.</p>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
