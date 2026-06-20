<?php
include("includes/db.php");

$success = "";

if(isset($_POST['request'])){
    $patient_name = $_POST['patient_name'];
    $blood_group  = $_POST['blood_group'];
    $urgency      = $_POST['urgency'];
    $hospital     = $_POST['hospital'];
    $contact      = $_POST['contact'];

    $query = "INSERT INTO requests(patient_name, blood_group, hospital, contact, urgency) VALUES('$patient_name','$blood_group','$hospital','$contact','$urgency')";

    mysqli_query($conn, $query);

    $success = "Blood request submitted successfully! We will contact you soon.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Request Blood - LifeLink</title>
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

<!-- TITLE -->
<div style="text-align:center; margin:30px 0;">
    <h2 style="color:#d32f2f; font-size:28px;">Request Blood</h2>
    <p style="color:#777;">Fill the form and we'll find a donor for you</p>
</div>

<!-- FORM -->
<div class="form-box">

    <?php if($success != ""){ ?>
        <p class="success-msg"><?php echo $success; ?></p>
    <?php } ?>

    <form method="POST">

        <label>Patient Name</label>
        <input type="text" name="patient_name" 
               placeholder="Enter patient full name" required>

        <label>Blood Group Needed</label>
        <select name="blood_group" required>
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

        <label>Urgency Level</label>
        <select name="urgency" required>
            <option value="">-- Select Urgency --</option>
            <option value="Normal">🟢 Normal</option>
            <option value="Urgent">🟡 Urgent</option>
            <option value="Critical">🔴 Critical</option>
        </select>

        <label>Hospital Name</label>
        <input type="text" name="hospital" 
               placeholder="Enter hospital name" required>

        <label>Contact Number</label>
        <input type="text" name="contact" 
               placeholder="Enter contact number" required>

        <button type="submit" name="request">Submit Blood Request</button>

    </form>
</div>

<!-- FOOTER -->
<div style="background:#d32f2f; color:white;
     text-align:center; padding:25px; margin-top:40px;">
    <p>🩸 LifeLink Blood Bank — Saving lives, one drop at a time.</p>
</div>

</body>
</html>