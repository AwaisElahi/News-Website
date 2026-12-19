<?php

$dbhost = "lochnagar.abertay.ac.uk";
$dbuser = "sql2406891";
$dbpass = "hash-daniel-taxi-turned";
$dbname = "sql2406891";

if (!$con = mysqli_connect ($dbhost, $dbuser, $dbpass, $dbname)) {
   die("Failed to connect!");

} else {
    echo "Connected" . "<br>";

	$sql = "SELECT userID, userName FROM Users";
	$results = $con->query($sql);

	if ($results->num_rows> 0) {
		echo "<br>" . "We have results!" . "<br>";
		while($row = $results->fetch_assoc()) {
			echo"<br> User ID: ". $row["userID"]." - User Name: ". $row["userName"]."<br>";
		}
	}
	else {
		echo "0 results".  "<br>";
	}
}

?>