<?php
session_start();

	include("connection.php");
	include("functions.php");

	if($_SERVER['REQUEST_METHOD'] == "POST")
	{
		//something was posted
		$userRank = (int) $_POST['userRank'];
		$userName = $_POST['userName'];
		$userEmail = $_POST['userEmail'];
		$userPassword = $_POST['userPassword'];
		$userPassword2 = $_POST['userPassword2'];

		$Error_ea = "";
		$Error_un = "";
		$Error_rank = "";

		if(!preg_match("/^[1-2]+$/", $userRank)) {
			$Error_rank = "Please enter a valid user rank.";
			echo $Error_rank;
		}
		else if(!preg_match("/^[\w\-\.]+@+[\w\-\.]+[\w\-\.]+$/", $userEmail)) {
			$Error_ea = "Please enter a valid email address.";
			echo $Error_ea;
		}

		else if(!preg_match("/^[a-zA-Z]+$/", $userName)) {
			$Error_un = "Please enter a valid username.";
			echo $Error_un;
		}

		else{

			$userRank = SanitiseInput($userRank);
			$userName = SanitiseInput($userName);
			$userEmail = SanitiseInput($userEmail);
			$userPassword = SanitiseInput($userPassword);
			$userPassword2 = SanitiseInput($userPassword2);

			if (!empty($userRank) && !empty($userName) && !empty($userEmail) && !empty($userPassword) && !is_numeric($userName) && $userPassword === $userPassword2)
			{

				//save to database
				if (InsertNewUser($con, $userRank, $userName, $userEmail, $userPassword))
				{
					header("Location: login.php");
					die;

				}
				else
				{
					echo "Query unsuccessful!";
					die();
				}
			}else
			{
				echo "Please ensure your passwords match and that all entered information is valid.";
			}
		}
			}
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


<h1>Welcome to the Sign Up page</h1>

<div class="card_signup">

		<form method="post">
			<p>Please enter your user rank.</p>
			<input id="text" type="text" name="userRank" required><br><br>
			<p>Please enter your username.</p>
			<input id="text" type="text" name="userName" required><br><br> 
			<p>Please enter your email address.</p>
			<input id="text" type="text" name="userEmail" required><br><br>
			<p>Please enter your password.</p>
			<input id="text" type="password" name="userPassword" required><br><br>
			<p>Please repeat your password.</p>
			<input id="text" type="password" name="userPassword2" required><br><br>
			<input id="button" type="submit" value="Signup"><br><br>

				<a href ="login.php">Back to Login</a><br><br>
		</form>
	</div>

</body>
</html>