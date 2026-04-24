<div class="container-fluid bg-white mt-5 rounded shadow">
  <div class="row">
    <div class="col-lg-4 p-4">
      <h3 class="h-font fw-bold fs-3 mb-2">SHINE</h3>
      <p>Lorem ipsum dolor sit amet consectetur, 
        adipisicing elit. Illo repellendus quia quis assumenda 
        excepturi, alias sapiente accusamus quisquam enim magni 
        voluptatibus iste accusantium sit in?</p>
    </div>
    <div class="col-lg p-4">
      <h5 class="mb-3">Links</h5>
      <a href="index.php" class="d-inline-block mb-2 text-dark text-decoration-none">HOME</a><br>
      <a href="rooms1.php" class="d-inline-block mb-2 text-dark text-decoration-none">ROOMS</a><br>
      <a href="facilities.php" class="d-inline-block mb-2 text-dark text-decoration-none">Facilities</a><br>
      <a href="contact.php" class="d-inline-block mb-2 text-dark text-decoration-none">Contact us</a><br>
      <a href="about.php" class="d-inline-block mb-2 text-dark text-decoration-none">About</a><br>
    </div>
    <div class="col-lg-4 p-4">
      <h5 class="mb-3">Follow us</h5>
      <a href="#" class="d-inline-block text-dark text-decoration-none mb-2">
        <i class="bi bi-twitter me-1"></i>Twitter 
      </a><br>
      <a href="#" class="d-inline-block text-dark text-decoration-none mb-2">
        <i class="bi bi-facebook me-1"></i>Facebook
      </a><br>
      <a href="#" class="d-inline-block text-dark text-decoration-none">
        <i class="bi bi-instagram me-1"></i>Instagram
      </a>
    </div>
  </div>
</div>

<style>
  .container-fluid.bg-white {
    padding: 40px;
    border-radius: 10px;
  }

  .row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
  }

  .col-lg-4, .col-lg {
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
  }

  h3 {
    color: #333;
    text-transform: uppercase;
    letter-spacing: 2px;
  }

  p {
    color: #666;
    font-size: 15px;
    line-height: 1.6;
  }

  h5 {
    color: #444;
    font-weight: bold;
    text-transform: uppercase;
  }

  a {
    font-size: 14px;
    transition: color 0.3s ease, transform 0.2s ease;
  }

  a:hover {
    color: #007bff;
    transform: translateX(5px);
  }

  i {
    font-size: 18px;
    margin-right: 8px;
    transition: transform 0.3s ease;
  }

  a:hover i {
    transform: scale(1.2);
  }

  /* Responsive design */
  @media (max-width: 768px) {
    .row {
      flex-direction: column;
      text-align: center;
    }
    
    .col-lg-4, .col-lg {
      align-items: center;
      margin-bottom: 20px;
    }

    a:hover {
      transform: translateY(-3px);
    }
  }
</style>


<div class="room-container">
        <h2 class="text-center"><?php echo $room['room_name']; ?></h2>
        <p class="text-center"><strong>Price:</strong> ₹<?php echo number_format($room['price'], 2); ?> per night</p>
