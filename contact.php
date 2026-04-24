<?php
// Step 1: Connect to the database
$servername = "localhost"; // Your database server (localhost for local development)
$username = "root"; // Your database username (default is "root" for localhost)
$password = ""; // Your database password (default is empty for localhost)
$dbname = "reservation"; // Database name has been updated to "reservation"

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Step 2: Process the form data if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form values
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Check if all fields are filled
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error_message = "All fields are required!";
    } else {
        // Step 3: Insert the data into the database
        $sql = "INSERT INTO contact_messages (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";

        if ($conn->query($sql) === TRUE) {
            $success_message = "Your message has been sent successfully!";
        } else {
            $error_message = "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}

// Step 4: Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHINE Hotel contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Merienda:wght@300..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
     <link rel="stylesheet" href="common.css">
</head>
<body class="bg-light">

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
    <h2 class="fw-bold h-font text-center">Contact Us </h2>
    <div class="h-line bg-dark "></div>
    <p class="text-center mt-3">Have questions or need assistance with your booking at Hotel Shine?<br> We're here to help! Reach out to us anytime <br>our team is ready to provide the support you need for a comfortable and memorable stay.</p>
</div>
<div class="container">
    <div class="row">
        <div class="col-lg-6 col-md-6 mb-5 px-4">
            <div class="bg-white rounded shadow p-4 ">
            <iframe class="w-100 rounded mb-4" height="320px" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31104.910614396995!2d77.73653270000001!3d12.9645675!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae11f35d0dfc83%3A0x30cfa512d80115f9!2sWhitefield%2C%20Bengaluru%2C%20Karnataka!5e0!3m2!1sen!2sin!4v1739726360629!5m2!1sen!2sin" loading="lazy"></iframe>
            <h4>Address</h4>
            <a href="https://maps.app.goo.gl/iw6AP4tPjQwrtsHW7" class="d-inline-block text-decoration-none text-dark mb-2">
                <i class="bi bi-geo-alt-fill"></i>Shine hotel Whitefield</a>
                <h5>call us</h5>
                <a href="tel:+987666666666" class="d-inline-block mb-2 text-decoration-none text-dark">
                    <i class="bi bi-telephone"></i>+987666666666
                </a>
                <h5 class="mt-4">Email</h5> 
                <a href="shinehotel@gmail.com" class="d-inline-block mb-2 text-decoration-none text-dark"><i class="bi bi-envelope-fill"></i>shinehotel@gmail.com</a>  
                <h5 class="mt-4">follow us</h5>
        <a href="#" class="d-inline-block text-dark fs-5 me-2">
          <i class="bi bi-twitter me-1"></i>
        </a>
        <a href="#" class="d-inline-block text-dark fs-5 me-2">
        <i class="bi bi-facebook me-1"></i>
        </a>
        <a href="#" class="d-inline-block text-dark fs-5 me-2">
         <i class="bi bi-instagram me-1"></i>
        </a>
     </div>

        </div>
        <div class="col-lg-6 col-md-6 mb-5 px-4">
            <div class="bg-white rounded shadow p-4">
                <form action="contact.php" method="POST">
                    <h5>Send Message</h5>
                    
                    <?php if (!empty($success_message)): ?>
                        <div class="alert alert-success mt-3">
                            <?php echo $success_message; ?>
                        </div>
                    <?php elseif (!empty($error_message)): ?>
                        <div class="alert alert-danger mt-3">
                            <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="mt-3">
                      <label class="form-label" style="font-weight: 500;">Name</label>
                       <input type="text" class="form-control shadow-none" name="name" required>      
                    </div>
                    <div class="mt-3">
                      <label class="form-label" style="font-weight: 500;">Email</label>
                       <input type="email" class="form-control shadow-none" name="email" required>      
                    </div>
                    <div class="mt-3">
                      <label class="form-label" style="font-weight: 500;">Subject</label>
                       <input type="text" class="form-control shadow-none" name="subject" required>      
                    </div>
                    <div class="mt-3">
                      <label class="form-label" style="font-weight: 500;">Message</label>
                      <textarea class="form-control shadow-none" rows="5" style="resize: none" name="message" required></textarea>
                    </div>
                    <button type="submit" class="btn text-white shadow-none custom-bg mt-4">Send</button>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- Footer -->
<?php require('footer.php'); ?>

</body>
</html>