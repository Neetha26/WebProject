<!DOCTYPE html>
<lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHINE Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Merienda:wght@300..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="common.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  .row {
            --bs-gutter-x: 0; /* Removes horizontal spacing */
        }
        .image-container img {x
            width: 180px;  /* Increased size */
            height: 180px; /* Increased size */
            object-fit: cover;
        }

  /* Firefox */
  input[type=number] {
  -moz-appearance: textfield;
  }

  @media screen and(max-width: 575px){
    .availabity-form{
    margin-top: 25px;
    padding: 0 35px;
  }
  }

  .swiper-slide {
    position: relative;
  }

  .banner {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(0, 0, 0, 0.7);
    color: #fff;
    padding: 20px 40px;
    font-size: 50px;
    font-weight: bold;
    border-radius: 10px;
    text-transform: uppercase;
    white-space: nowrap;
    overflow: hidden;
  }

  .banner span {
    display: inline-block;
    overflow: hidden;
    white-space: nowrap;
    border-right: 3px solid rgba(255, 255, 255, 0.75);
    animation: typing 2s steps(20, end) forwards, blink 0.8s infinite;
  }

  @keyframes typing {
    from { width: 0; }
    to { width: 100%; }
  }

  @keyframes blink {
    50% { border-color: transparent; }
  }

  .availability-form {
        background: #f9f9f9; /* Light background color */
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        max-width: 100%;
        margin: 0 auto;
  }

  .availability-form h5 {
        font-weight: bold;
        color: #333;
        text-align: center;
        margin-bottom: 15px;
  }

  .availability-form .form-label {
        font-weight: 500;
        color: #555;
  }

  .availability-form .form-control {
        border-radius: 8px;
        border: 1px solid #ccc;
        transition: all 0.3s ease-in-out;
        height: 40px; /* Ensures consistent height */
  }

  .availability-form .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.2);
  }

  .availability-form .btn-primary {
        background: #007bff;
        border: none;
        height: 40px; /* Same height as inputs */
        padding: 5px 20px;
        border-radius: 8px;
        font-weight: bold;
        transition: 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
  }

  .availability-form .btn-primary:hover {
        background: #0056b3;
        transform: translateY(-2px);
  }

    /* Flex adjustments */
  .availability-form .form-container {
        display: flex;
        flex-wrap: nowrap; /* Ensures everything stays in one line */
        gap: 15px;
        align-items: center;
  }

  .availability-form .form-group {
        flex: 1;
        min-width: 120px;
  }

    /* Button same width as inputs */
  .availability-form .btn-container {
        flex: 1;
        display: flex;
        justify-content: flex-end;
  }

    /* Responsive Adjustments */
  @media (max-width: 1200px) {
        .availability-form .form-container {
            flex-wrap: wrap; /* Wrap only when screen size is small */
        }
  }

  .testimonial-card {
            max-width: 600px;
            margin: auto;
            text-align: center;
  }
  .testimonial-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
  }
       
  .star {
        color: #ffc107;
        font-size: 1.2rem;
  }

  .room-img {
        height: 220px;
        width: 100%;
        object-fit: cover;
  }

</style>
</head>
</body class="bg-light">
<!--navbar section -->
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
          <a class="nav-link me-2" href="profile.php">profile</a>
        </li>
        <li class="nav-item">
          <a class="nav-link me-2" href="login.php">login</a>
        </li>
     </ul>
    </div>
  </div>
</nav>
<!-- hero banner section -->
<div class="container-fluid px-lg-4 mt-4">
  <div class="swiper swiper-container">
    <div class="swiper-wrapper">
      <div class="swiper-slide">
        <img src="images/hero/hero1.jpg" class="w-100 d-block" style="max-height: 400px; width: auto;">
        
      </div>
      <div class="swiper-slide">
        <img src="images/hero/hero2.jpg" class="w-100 d-block" style="max-height: 400px; width: auto;">
      
      </div>
      <div class="swiper-slide">
        <img src="images/hero/hero3.jpg" class="w-100 d-block" style="max-height: 400px; width: auto;">
 
      </div>
      <div class="swiper-slide">
        <img src="images/hero/hero4.jpg" class="w-100 d-block" style="max-height: 400px; width: auto;">
       
      </div>
      <div class="swiper-slide">
        <img src="images/hero/hero5.webp" class="w-100 d-block" style="max-height: 400px; width: auto;">
       
      </div>
    </div>
  </div>
</div>
<!-- check availability section  -->
<div class="container mt-4">
    <div class="availability-form">
        <h5>Check Room Availability</h5>
        <form action="rooms_availabilty.php" method="POST" class="form-container">
            <div class="form-group">
                <label for="checkin" class="form-label">Check-in</label>
                <input type="date" class="form-control" id="checkin" name="checkin" required>
            </div>

            <div class="form-group">
                <label for="checkout" class="form-label">Check-out</label>
                <input type="date" class="form-control" id="checkout" name="checkout" required>
            </div>

            <div class="form-group">
                <label for="adults" class="form-label">Adults</label>
                <input type="number" class="form-control" name="adults" required min="1">
            </div>

            <div class="form-group">
                <label for="children" class="form-label">Children</label>
                <input type="number" class="form-control" name="children" required min="0">
            </div>

            <div class="form-group">
                <label for="min_price" class="form-label">Min Price</label>
                <input type="number" class="form-control" name="min_price" required min="1000" value="1000">
            </div>

            <div class="form-group">
                <label for="max_price" class="form-label">Max Price</label>
                <input type="number" class="form-control" name="max_price" required max="90000" value="90000">
            </div>

            <div class="btn-container">
                <button type="submit" class="btn btn-primary">Search</button>
            </div>
        </form>
    </div>
</div>
<script>
    // Get today's date in YYYY-MM-DD format
    const today = new Date().toISOString().split('T')[0];

    const checkin = document.getElementById('checkin');
    const checkout = document.getElementById('checkout');

    checkin.min = today;
    checkout.min = today;

    // Ensure checkout is always >= checkin
    checkin.addEventListener('change', () => {
        checkout.min = checkin.value;
    });
</script>
<!-- Our Rooms Section -->
<!-- Our Rooms Section -->
<div class="container mt-5 mb-5">
  <h2 class="text-center mb-4 fw-bold h-font">OUR ROOMS</h2>
  <div class="row justify-content-center">
    <div class="col-md-3 col-sm-6 text-center mb-4">
      <img src="images/home/deluxe.jpeg" class="img-fluid rounded room-img" alt="Deluxe Room">
      <h5 class="mt-3">Deluxe Room</h5>
    </div>
    <div class="col-md-3 col-sm-6 text-center mb-4">
      <img src="images/home/suite.webp" class="img-fluid rounded room-img" alt="Suite Room">
      <h5 class="mt-3">Suite Room</h5>
    </div>
    <div class="col-md-3 col-sm-6 text-center mb-4">
      <img src="images/home/executeve.jpeg" class="img-fluid rounded room-img" alt="Executive Room">
      <h5 class="mt-3">Executive Room</h5>
    </div>
    <div class="col-md-3 col-sm-6 text-center mb-4">
      <img src="images/home/presidential.jpeg" class="img-fluid rounded room-img" alt="Presidential Suite">
      <h5 class="mt-3">Presidential Suite</h5>
    </div>

    <!-- Button to see more rooms -->
    <div class="col-12 text-center mt-4">
      <a href="rooms_availabilty.php" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">More Rooms >>></a>
    </div>
  </div>
</div>
 
<!-- our facilities start -->
<h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font"> OUR FACILITIES </h2>
<div class="container">
  <div class="row justify-content-evenly px-lg-0 px-5">
      <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
        <img src="images/features/1.png" width="80px">
        <h5 class="mt-3">Wifi</h5>
      </div>
      <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
        <img src="images/features/2.png" width="80px">
        <h5 class="mt-3">Telivision</h5>
      </div>
      <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
        <img src="images/features/3.png" width="80px">
        <h5 class="mt-3">AC</h5>
      </div>
      <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
        <img src="images/features/4.png" width="80px">
        <h5 class="mt-3">laundry</h5>
      </div>
      <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
        <img src="images/features/5.png" width="80px">
        <h5 class="mt-3">Restuarants</h5>
      </div>
      <div class="col-lg-12 text-center mt-5">
        <a href="facilities.php" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">More Facilities >>></a>
      </div>
    </div>
</div>
<!-- testimonials -->
<div class="container mt-5">
<h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font"> WHAT OUR CLIENT SAYS</h2> 
<?php
// Connect to the database 
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "reservation";
$conn = new mysqli($host, $user, $pass, $dbname);

// Fetch latest 5 reviews
$slider_reviews = $conn->query("SELECT * FROM reviews ORDER BY created_at DESC LIMIT 5");
?>
<div class="container my-5">
    <?php if ($slider_reviews->num_rows > 0): ?>
    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <?php $active = true; ?>
            <?php while ($review = $slider_reviews->fetch_assoc()): ?>
                <div class="carousel-item <?= $active ? 'active' : '' ?>">
                    <div class="card text-center mx-auto" style="max-width: 600px;">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($review['name']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars($review['review']) ?></p>
                            <div>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <span class="star <?= $i <= $review['rating'] ? '' : 'text-secondary' ?>">&#9733;</span>
                                <?php endfor; ?>
                            </div>
                            <small class="text-muted"><?= date("F j, Y", strtotime($review["created_at"])) ?></small>
                        </div>
                    </div>
                </div>
                <?php $active = false; ?>
            <?php endwhile; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon bg-dark rounded-circle" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon bg-dark rounded-circle" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <?php else: ?>
        <p class="text-center">No reviews yet.</p>
    <?php endif; ?>
</div>
</body>
</html>
<!-- reach us -->
<h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">Reach us</h2>
<div class="container">
  <div class="row">
    <div class="col-lg-8 col-md-8 p-4 mb-lg-0 mb-3 bg-white rounded">
       <iframe class="w-100" height="320px" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31104.910614396995!2d77.73653270000001!3d12.9645675!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae11f35d0dfc83%3A0x30cfa512d80115f9!2sWhitefield%2C%20Bengaluru%2C%20Karnataka!5e0!3m2!1sen!2sin!4v1739726360629!5m2!1sen!2sin" loading="lazy"></iframe>
    </div>
    <div class="col-lg-4 col-lg-4">
      <div class="bg-white p-4 rounded mb-4">
        <h5>call us</h5>
        <a href="tel:+987666666666" class="d-inline-block mb-2 text-decoration-none text-dark"><i class="bi bi-telephone"></i>+987666666666</a>
      </div>
      <div class="bg-white p-4 rounded mb-4">
        <h5>follow us</h5>
        <a href="#" class="d-inline-block mb-3">
        <span class="badge bg-light text-dark fs-6 p-2">
          <i class="bi bi-twitter me-1"></i>Twitter
        </span>
        </a>
        <br>
        <a href="#" class="d-inline-block mb-3">
        <span class="badge bg-light text-dark fs-6 p-2">
        <i class="bi bi-facebook me-1"></i>Facebook
        </span>
        </a>
        <br>
        <a href="#" class="d-inline-block">
        <span class="badge bg-light text-dark fs-6 p-2">
          <i class="bi bi-instagram me-1"></i>Instagram
        </span>
        </a>
        <br>
      </div>
    </div>
  </div>
</div>
<!-- footer -->
<?php require('footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    var swiper = new Swiper(".swiper-container", {
      spaceBetween: 30,
      effect: "fade",
      loop: true,
      autoplay: {
      delay: 2500,
      disableOnInteraction: false,
      }
      });

      var swiper = new Swiper(".swiper-testimonials", {
      effect: "coverflow",
      grabCursor: true,
      centeredSlides: true,
      slidesPerView: "auto",
      coverflowEffect: {
        rotate: 50,
        stretch: 0,
        depth: 100,
        modifier: 1,
        slideShadows: true,
      },
      pagination: {
        el: ".swiper-pagination",
      },
      
     
      }
     );
  </script>
</html>