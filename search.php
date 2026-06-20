<?php
include("includes/db.php");

$results = [];
$searched = false;

if(isset($_POST['search'])){
    $searched = true;
    $bloodgroup = $_POST['bloodgroup'];
    
    $query = mysqli_query($conn, 
        "SELECT * FROM donors WHERE bloodgroup='$bloodgroup'"
    );
    
    while($row = mysqli_fetch_assoc($query)){
        $results[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Donors - LifeLink</title>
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

<!-- TITLE -->
<div style="text-align:center; margin:30px 0;">
    <h2 style="color:#d32f2f; font-size:28px;">Search Blood Donors</h2>
    <p style="color:#777;">Find donors by blood group</p>
</div>

<!-- SEARCH FORM -->
<div class="form-box" style="margin-bottom:30px;">
    <form method="POST">
        <label>Select Blood Group</label>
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
        <button type="submit" name="search">Search Donors</button>
    </form>
</div>

<!-- RESULTS -->
<?php if($searched){ ?>
<div class="admin-section">
    <h2>
        Search Results 
        <span style="font-size:16px; color:#777;">
            (<?php echo count($results); ?> found)
        </span>
    </h2>

    <?php if(count($results) == 0){ ?>
        <div style="text-align:center; padding:30px; color:#777;">
            <h3>No donors found for this blood group.</h3>
            <p>Please try a different blood group or 
               <a href="register.php" style="color:#d32f2f;">register as a donor</a>.
            </p>
        </div>
    <?php } else { ?>
        <table>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Blood Group</th>
                <th>City</th>
                <th>Contact</th>
            </tr>
            <?php $count = 1; foreach($results as $row){ ?>
            <tr>
                <td><?php echo $count++; ?></td>
                <td><?php echo $row["name"]; ?></td>
                <td><span class="badge"><?php echo $row["bloodgroup"]; ?></span></td>
                <td><?php echo $row["city"] ?? "N/A"; ?></td>
                <td><?php echo $row["contact"] ?? "N/A"; ?></td>
            </tr>
            <?php } ?>
        </table>
    <?php } ?>
</div>
<?php } ?>

</body>
</html>
<a href="login.php" style="background:white; 
   color:#d32f2f; padding:6px 14px; border-radius:5px;">
   Admin
</a>