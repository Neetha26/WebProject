<?php
require('db_config.php'); // Include database connection

$room_id = $_GET['id'] ?? 0;
// Fetch room details
$query = "SELECT * FROM available WHERE id = ?";
$stmt = $pdo->prepare($query);
$stmt->execute([$room_id]);
$room = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch room images (Limit to 6)
$imageQuery = "SELECT image_url FROM room_images WHERE room_id = ? LIMIT 6";
$imageStmt = $pdo->prepare($imageQuery);
$imageStmt->execute([$room_id]);
$images = $imageStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $room['room_name']; ?> - Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container-fluid {
            padding: 40px;
        }
        .info-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        .carousel img {
            height: 400px;
            object-fit: cover;
            border-radius: 10px;
        }
        .terms {
            background-color: #eee;
            padding: 15px;
            border-radius: 8px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <!-- Image and Description -->
    <div class="row mb-4">
        <!-- Image Container -->
        <div class="col-md-6">
            <div id="roomImageCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php foreach ($images as $index => $img) : ?>
                        <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                            <img src="<?php echo $img['image_url']; ?>" class="d-block w-100" alt="Room Image">
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#roomImageCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#roomImageCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>

        <!-- Description Container -->
        <div class="col-md-6">
            <div class="info-container">
                <h2><?php echo $room['room_name']; ?></h2>
                <p><strong>Price:</strong> ₹<?php echo number_format($room['price'], 2); ?> per night</p>
                <h4>Description</h4>
                <p><?php echo $room['description']; ?></p>
            </div>
        </div>
    </div>

    <!-- Features & Facilities Row -->
    <div class="row mb-4">
        <!-- Features Section -->
        <div class="col-md-6">
            <div class="info-container">
                <h4>Features</h4>
                <ul>
                    <?php 
                    $features = explode(',', $room['features']); 
                    foreach ($features as $feature) {
                        echo "<li>" . trim($feature) . "</li>";
                    }
                    ?>
                </ul>
            </div>
        </div>

        <!-- Facilities Section -->
        <div class="col-md-6">
            <div class="info-container">
                <h4>Facilities</h4>
                <ul>
                    <?php 
                    $facilities = explode(',', $room['facilities']); 
                    foreach ($facilities as $facility) {
                        echo "<li>" . trim($facility) . "</li>";
                    }
                    ?>
                </ul>
            </div>
        </div>
    </div>

    <!-- Terms & Conditions -->
    <div class="row">
        <div class="col-md-12">
            <div class="info-container terms">
                <h4>Booking Guidelines</h4>
                <ul>
                    <li>Check-in time: 12:00 PM, Check-out time: 11:00 AM</li>
                    <li>Pets are not allowed.</li>
                    <li>Free cancellation up to 24 hours before check-in.</li>
                    <li>Smoking is prohibited in all rooms.</li>
                    <li>Guests must present a valid government-issued ID at check-in.</li>
                    <li>No-show bookings will be charged as per hotel policy.</li>
                    <li>Room rates may be subject to additional taxes and service charges.</li>
                    <li>Special requests (early check-in, late check-out) are subject to availability.</li>
                    <li>Guests are responsible for any damages caused to hotel property.</li>
                    <li>Maximum room occupancy limits must be followed; extra charges may apply.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Buttons -->
    <div class="d-flex justify-content-between mt-4">
        <a href="payment.php?id=<?php echo $room['id']; ?>" class="btn btn-success">Book Now</a>
        <a href="rooms_availabilty.php" class="btn btn-secondary">Back</a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
