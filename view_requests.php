<?php
include("includes/db.php");
$requests = mysqli_query($conn, "SELECT * FROM requests");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blood Requests - LifeLink</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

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

<div style="text-align:center; margin:30px 0;">
    <h2 style="color:#d32f2f; font-size:28px;">Blood Requests</h2>
    <p style="color:#777;">People who urgently need blood</p>
</div>

<div class="admin-section">
    <table>
        <tr>
            <th>#</th>
            <th>Patient Name</th>
            <th>Blood Group</th>
            <th>Urgency</th>
            <th>Hospital</th>
            <th>Contact</th>
        </tr>
        <?php
        $count = 1;
        while($row = mysqli_fetch_assoc($requests)){ ?>
        <tr>
            <td><?php echo $count++; ?></td>
            <td><?php echo $row["patient_name"]; ?></td>
            <td><span class="badge"><?php echo $row["blood_group"]; ?></span></td>
            <td>
                <?php
               $u = $row["urgency"];
if($u == "" || $u == null){
    $u = "Normal";
}
if($u == "Critical"){
                    $color = "#c62828";
                } else if($u == "Urgent"){
                    $color = "#f57c00";
                } else {
                    $color = "#2e7d32";
                }
                echo "<span style='background:$color; color:white;
                      padding:4px 12px; border-radius:20px;
                      font-size:13px; font-weight:bold;'>
                      $u</span>";
                ?>
            </td>
            <td><?php echo $row["hospital"]; ?></td>
            <td><?php echo $row["contact"]; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<div style="background:#d32f2f; color:white;
     text-align:center; padding:25px; margin-top:40px;">
    <p>🩸 LifeLink Blood Bank — Saving lives, one drop at a time.</p>
</div>

</body>
</html>