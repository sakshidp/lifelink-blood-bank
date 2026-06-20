<?php
include("includes/db.php");

$donors = mysqli_query($conn, "SELECT * FROM donors");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donors - LifeLink</title>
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

<!-- PAGE TITLE -->
<div style="text-align:center; margin:30px 0;">
    <h2 style="color:#d32f2f; font-size:28px;">Our Blood Donors</h2>
    <p style="color:#777;">Heroes who save lives by donating blood</p>
</div>

<!-- DONORS TABLE -->
<div class="admin-section">
    <table>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Blood Group</th>
            <th>City</th>
            <th>Contact</th>
        </tr>
        <?php 
        $count = 1;
        while($row = mysqli_fetch_assoc($donors)){ ?>
        <tr>
            <td><?php echo $count++; ?></td>
            <td><?php echo $row["name"]; ?></td>
            <td><?php echo $row["email"]; ?></td>
            <td><span class="badge"><?php echo $row["bloodgroup"]; ?></span></td>
            <td><?php echo $row["city"] ?? "N/A"; ?></td>
            <td><?php echo $row["contact"] ?? "N/A"; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
<a href="login.php" style="background:white; 
   color:#d32f2f; padding:6px 14px; border-radius:5px;">
   Admin
</a>