<?php
session_start();

	include("connection.php");
	include("functions.php");


	$user_data = CheckLogin($con);
	$requiredRank = 1;
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="SMStyle1.css"
</head>

<body>

<div class="header" id="myHeader">
  <h2>wais' Social Media</h2>
</div>


<h1>Welcome to the home page <?php echo $user_data['userName']; ?> </h1>

<a href = "logout.php">Logout</a><br>

<?php 

if(CheckRankAccess($requiredRank,$user_data)){
	DisplayAllUsers($con);
}
else{
	echo "<br>" . "Nothing to see here. Move along." . "<br>";
}

?>

</body>
</html>