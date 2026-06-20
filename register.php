<?php
include("includes/db.php");

$success = "";

if(isset($_POST['register'])){

    $name      = $_POST['name'];
    $email     = $_POST['email'];
    $bloodgroup = $_POST['bloodgroup'];
    $city      = $_POST['city'];
    $contact   = $_POST['contact'];

    $query = "INSERT INTO donors(name, email, bloodgroup, city, contact)
              VALUES('$name','$email','$bloodgroup','$city','$contact')";

    mysqli_query($conn, $query);

    $success = "Registration Successful! Thank you for registering as a donor.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Donor - LifeLink</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <h2>LifeLink Blood Bank</h2>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="register.php">Register</a>
        <a href="donors.php">Donors</a>
        <a href="search.php">Search</a>
        <a href="request.php">Request</a>
        <a href="view_requests.php">Requests</a>
    </div>
</div>

<!-- FORM -->
<div class="form-box">

    <h2>Donor Registration</h2>
    <p style="color:#777; margin-bottom:20px;">
        Fill the form below to register as a blood donor
    </p>

    <?php if($success != ""){ ?>
        <p class="success-msg"><?php echo $success; ?></p>
    <?php } ?>

    <form method="POST">

        <label>Full Name</label>
        <input type="text" name="name" placeholder="Enter your full name" required>

        <label>Email Address</label>
        <input type="email" name="email" placeholder="Enter your email" required>

        <label>Blood Group</label>
        <select name="bloodgroup" required>
            <option value="">-- Select Blood Group --</option>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
            <option value="O+">O+</option>
            <option value="O-">O-</option>
        </select>

        <label>City</label>
        <input type="text" name="city" placeholder="Enter your city" required>

        <label>Contact Number</label>
        <input type="text" name="contact" placeholder="Enter your phone number" required>

        <button type="submit" name="register">Register as Donor</button>

    </form>
</div>

</body>
</html>
<a href="login.php" style="background:white; 
   color:#d32f2f; padding:6px 14px; border-radius:5px;">
   Admin
</a>