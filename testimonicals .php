<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "reservation";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST["name"]);
    $review = $conn->real_escape_string($_POST["review"]);
    $rating = (int) $_POST["rating"];

    if ($rating >= 1 && $rating <= 5) {
        $conn->query("INSERT INTO reviews (name, review, rating) VALUES ('$name', '$review', $rating)");
        $success = "Thank you for your feedback!";
    } else {
        $error = "Invalid rating value.";
    }
}

$all_reviews = $conn->query("SELECT * FROM reviews ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Customer Reviews - SHINE</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }
        .star {
            color: #ffc107;
            font-size: 1.2rem;
        }
        .card-review {
            border-left: 5px solid #0d6efd;
            background-color: #ffffff;
        }
        .form-section {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 30px;
        }
        .heading-line {
            width: 60px;
            height: 4px;
            background-color: #0d6efd;
            margin: 10px auto 30px auto;
        }
    </style>
</head>
<body class="bg-light">

<!-- Navbar -->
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

<!-- Testimonial Section -->
<div class="container my-5">
    <h2 class="text-center fw-bold">Customer Testimonials</h2>
    <div class="heading-line"></div>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <?php if (isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
            <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
            <div class="form-section shadow-sm">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Your Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Your Review</label>
                        <textarea name="review" class="form-control" rows="3" placeholder="Share your experience..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rating</label>
                        <select name="rating" class="form-select" required>
                            <option value="">-- Select Stars --</option>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <option value="<?= $i ?>"><?= $i ?> Star<?= $i > 1 ? 's' : '' ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Submit Review</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Display Reviews -->
    <div class="row mt-5">
        <?php while ($row = $all_reviews->fetch_assoc()): ?>
            <div class="col-md-6 mb-4">
                <div class="card card-review shadow-sm p-3">
                    <h5 class="mb-1"><?= htmlspecialchars($row["name"]) ?></h5>
                    <p class="text-muted"><?= htmlspecialchars($row["review"]) ?></p>
                    <div>
                        <?php for ($i = 0; $i < $row["rating"]; $i++) echo '<span class="star">&#9733;</span>'; ?>
                        <?php for ($i = $row["rating"]; $i < 5; $i++) echo '<span class="star text-secondary">&#9733;</span>'; ?>
                    </div>
                    <small class="text-muted"><?= date("F j, Y", strtotime($row["created_at"])) ?></small>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
