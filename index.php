<?php
session_start();
include("includes/db.php");

$donor_count = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM donors")
);
$request_count = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM requests")
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>LifeLink Blood Bank</title>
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
        <a href="login.php" style="background:white; 
           color:#d32f2f; padding:6px 14px; border-radius:5px;">
           Admin
        </a>
    </div>
</div>

<!-- HERO SECTION -->
<div class="hero">
    <h1>Every Drop Counts 🩸</h1>
    <p>Connect blood donors with patients who need them most.<br>
       Register as a donor or request blood in minutes.</p>
    <div class="hero-buttons">
        <a href="register.php" class="btn-white">Become a Donor</a>
        <a href="request.php" class="btn-outline">Request Blood</a>
    </div>
</div>

<!-- STATS -->
<div class="stats-container">
    <div class="card">
        <p><?php echo $donor_count; ?></p>
        <h3>Registered Donors</h3>
    </div>
    <div class="card">
        <p><?php echo $request_count; ?></p>
        <h3>Blood Requests</h3>
    </div>
    <div class="card">
        <p>8</p>
        <h3>Blood Groups</h3>
    </div>
</div>

<!-- HOW IT WORKS -->
<div style="text-align:center; margin:20px 0 10px;">
    <h2 style="color:#d32f2f;">How It Works</h2>
    <p style="color:#777;">Simple steps to save a life</p>
</div>

<div class="steps-container">
    <div class="step">
        <div class="step-icon">1</div>
        <h3>Register</h3>
        <p>Sign up as a blood donor with your blood group and contact details</p>
    </div>
    <div class="step">
        <div class="step-icon">2</div>
        <h3>Search</h3>
        <p>Patients search for available donors by blood group in their area</p>
    </div>
    <div class="step">
        <div class="step-icon">3</div>
        <h3>Connect</h3>
        <p>Patient contacts the donor directly and arranges blood donation</p>
    </div>
    <div class="step">
        <div class="step-icon">4</div>
        <h3>Save Life</h3>
        <p>A life is saved because you chose to donate blood today</p>
    </div>
</div>
<!-- FOOTER -->
<div style="background:#d32f2f; color:white; 
     text-align:center; padding:25px; margin-top:40px;">
    <p style="font-size:16px;">🩸 LifeLink Blood Bank</p>
    <p style="opacity:0.8; margin-top:5px;">
        Saving lives, one drop at a time.
    </p>
    <p style="opacity:0.6; margin-top:10px; font-size:13px;">
        © 2025 LifeLink Blood Bank. Built for Hackathon.
    </p>
</div>

</body>
</html>