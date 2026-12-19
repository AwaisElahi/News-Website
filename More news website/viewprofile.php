<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="SMStyle1.css"
</head>
<body>

<div class="header" id="myHeader">
  <h2>wais' Social Media</h2>
</div>

<br><br>
<a href="index.php">Home</a><br>
<a href="logout.php">Logout</a><br><br>

<?php 
session_start();
include("connection.php");
include("functions.php");

if(isset($_GET['searchTerm'])) {
    $searchTerm = trim($_GET['searchTerm']);
	$searchTerm = "%".$searchTerm."%";
    $sql = "SELECT * FROM profile WHERE profileName LIKE ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    	
    if($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo "<h1>" . $row['profileName'] . "</h1>";
        echo "<img src='" . $row['profileImage']. "' alt='Item Image'>";
        // Add more item details as needed
    } else {
        echo "Item not found.";
    }
} else {
    echo "No item specified.";
}
?>

</body>
</html>