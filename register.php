<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "reservation";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST["name"]);
    $email = $conn->real_escape_string($_POST["email"]);
    $raw_password = $_POST["password"];

    // Server-side password length check
    if (strlen($raw_password) < 10) {
        $error = "Password must be at least 10 characters long.";
    } else {
        $password = password_hash($raw_password, PASSWORD_DEFAULT);

        $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
        if ($check->num_rows > 0) {
            $error = "Email already exists.";
        } else {
            $conn->query("INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')");
            header("Location: login.php?registered=1");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register - Reservation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html {
            height: 100%;
            margin: 0;
        }

        body {
            background: url('images/home/register.jpeg') no-repeat center center fixed;
            background-size: cover;
        }

        .card {
            background-color: rgba(255, 255, 255, 0.95);
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-lg rounded-4">
                    <div class="card-body p-4">
                        <h3 class="mb-4 text-center">Create an Account</h3>
                        <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                        <form method="POST" onsubmit="return validatePassword();">
                            <div class="mb-3">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password" id="password" class="form-control" required minlength="10">
                                <div class="form-text">Password must be at least 10 characters long.</div>
                            </div>
                            <button class="btn btn-primary w-100" type="submit">Register</button>
                            <p class="mt-3 text-center">Already have an account? <a href="login.php">Login</a></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function validatePassword() {
            const password = document.getElementById("password").value;
            if (password.length < 10) {
                alert("Password must be at least 10 characters long.");
                return false;
            }
            return true;
        }
    </script>
</body>
</html>
