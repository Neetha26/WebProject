<!DOCTYPE html>
<lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHINE Hotel facilities</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Merienda:wght@300..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
     <link rel="stylesheet" href="common.css">
     <style>
        .pop:hover{
            border-top-color: var(--teal);
            transform: scale(1.03);
            transition: all 0.3s;
        }
     </style>

</head>
</body class="bg-light">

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



<div class="my-5">
    <h2 class="fw-bold h-font text-center">OUR FACILITIES </h2>
    <div class="h-line bg-dark "></div>
    <p class="text-center mt-3">At Hotel Shine, we go beyond just rooms enjoy a wide range of modern amenities <br>designed to make your stay relaxing, convenient, and unforgettable.<br> Discover everything we have to offer, from luxurious comforts to essential services.</p>
</div>
<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "reservation";

$conn = new mysqli($host, $user, $pass, $dbname);

$result = $conn->query("SELECT * FROM facilities");
?>

<div class="container">
    <div class="row">
        <?php while($row = $result->fetch_assoc()): ?>
        <div class="col-lg-4 col-md-6 mb-5 px-4 d-flex"> <!-- Add d-flex -->
            <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop w-100 d-flex flex-column"> <!-- Added w-100 & flex-column -->
                <div class="d-flex align-items-center mb-2">
                    <img src="<?= htmlspecialchars($row['icon']) ?>" width="80px">
                    <h5 class="m-0 ms-3"><?= htmlspecialchars($row['title']) ?></h5>
                </div>
                <p class="flex-grow-1"><?= htmlspecialchars($row['description']) ?></p>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>




<!-- footer -->

<?php require('footer.php'); ?>


</body>
</html>