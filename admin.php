<?php
session_start();

// If not logged in, send back to login page
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit();
}

include("includes/db.php");

// Handle delete donor
if (isset($_GET["delete_donor"])) {
    $id = $_GET["delete_donor"];
    mysqli_query($conn, "DELETE FROM donors WHERE id=$id");
    header("Location: admin.php");
}

// Handle delete request
if (isset($_GET["delete_request"])) {
    $id = $_GET["delete_request"];
    mysqli_query($conn, "DELETE FROM requests WHERE id=$id");
    header("Location: admin.php");
}

// Get all donors
$donors = mysqli_query($conn, "SELECT * FROM donors");

// Get all requests
$requests = mysqli_query($conn, "SELECT * FROM requests");

// Count them
$donor_count = mysqli_num_rows($donors);
$request_count = mysqli_num_rows($requests);

// Reset pointer to loop again
$donors = mysqli_query($conn, "SELECT * FROM donors");
$requests = mysqli_query($conn, "SELECT * FROM requests");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - LifeLink</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <h2>LifeLink Admin Panel</h2>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- WELCOME + STATS -->
<div style="text-align:center; margin:30px;">
    <h2>Welcome, <?php echo $_SESSION["admin"]; ?>!</h2>
</div>

<div class="stats-container">
    <div class="card">
        <p><?php echo $donor_count; ?></p>
        <h3>Total Donors</h3>
    </div>
    <div class="card">
        <p><?php echo $request_count; ?></p>
        <h3>Blood Requests</h3>
    </div>
</div>

<!-- DONORS TABLE -->
<div class="admin-section">
    <h2>All Donors</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Blood Group</th>
            <th>City</th>
            <th>Contact</th>
            <th>Action</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($donors)){ ?>
        <tr>
           <td><?php echo $row["name"]; ?></td>
           <td><?php echo $row["email"]; ?></td>
           <td><span class="badge"><?php echo $row["bloodgroup"]; ?></span></td>
           <td><?php echo isset($row["city"]) ? $row["city"] : "N/A"; ?></td>
           <td><?php echo isset($row["contact"]) ? $row["contact"] : "N/A"; ?></td>
            <td>
                <a href="admin.php?delete_donor=<?php echo $row['id']; ?>" 
                   class="delete-btn"
                   onclick="return confirm('Delete this donor?')">
                   Delete
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<!-- REQUESTS TABLE -->
<div class="admin-section">
    <h2>All Blood Requests</h2>
    <table>
        <tr>
            <th>Patient Name</th>
            <th>Blood Group</th>
            <th>Hospital</th>
            <th>Contact</th>
            <th>Action</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($requests)){ ?>
        <tr>
            <td><?php echo $row["patient_name"]; ?></td>
            <td><span class="badge"><?php echo $row["blood_group"]; ?></span></td>
            <td><?php echo $row["hospital"]; ?></td>
            <td><?php echo $row["contact"]; ?></td>
            <td>
                <a href="admin.php?delete_request=<?php echo $row['id']; ?>" 
                   class="delete-btn"
                   onclick="return confirm('Delete this request?')">
                   Delete
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>