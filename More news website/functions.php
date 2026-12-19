<?php

function InsertNewUser($con, $userRank, $userName, $userEmail, $userPassword) { 

// prepare and bind
$sqlQuery = $con->prepare("insert into Users (userRank, userName, userEmail, userPassword)
values(?, ?, ?, ?)");
$sqlQuery->bind_param("isss", $userRank, $userName, $userEmail, $userPassword);

$querySuccessful = true;
if (!$sqlQuery->execute()) {
	$querySuccessful = false;
}
$sqlQuery->close();

return $querySuccessful;
}

function SanitiseInput($input) {

	$input = trim($input);
	$input = addslashes($input);

	return $input;
}

function DisplayAllUsers($con)
{

$sql = "SELECT userID, userName FROM Users";
	$results = $con->query($sql);

	if ($results->num_rows > 0) {
		echo "<br>" . "We have results!" . "<br>";
		// output data of each row
		while($row = $results->fetch_assoc()) {
			echo "<br> User ID: ". $row["userID"]." - User Name: ". $row["userName"]."<br>";
		}
	}
	else {
		echo "0 results" . "<br>";
	}
}

function CheckLogin($con)
{

	if (isset($_SESSION['userID']))
	{

		$userID = $_SESSION['userID'];
		$query = "select * from Users where userID = '$userID' limit 1";

		$result = mysqli_query($con,$query);
		if($result && mysqli_num_rows($result) > 0)
		{

			$user_data = mysqli_fetch_assoc($result);
			return $user_data;
		}
	}

	//redirect to login
	header("Location: login.php");
	die;

}


function CheckRankAccess($requiredRank, $user_data)
{
	$userRank = $user_data['userRank'];
	if ($userRank <= $requiredRank)
	{
		return true;
	}
	else{
		return false;
	}
}

?>