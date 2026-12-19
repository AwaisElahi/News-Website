<?php
session_start();

	include ("connection.php");
	include ("functions.php");

	if ($_SERVER['REQUEST_METHOD'] == "POST")
	{
		//something was posted
		$userName = $_POST['userName'];
		$userPassword = $_POST['userPassword'];

		if (!empty($userName) && !empty($userPassword) && !is_numeric($userName))
		{
			//read from database
			$query = "select * from Users where userName = '$userName' limit 1"; 
			$result = mysqli_query($con, $query);


			if ($result && mysqli_num_rows($result) > 0)
			{
				$user_data =  mysqli_fetch_assoc($result);

				if($user_data['userPassword'] === $userPassword)
				{
					$_SESSION['userID'] = $user_data['userID']; 
					header ("Location: index.php");
					die;
				}
			}

			echo "wrong username or password!";
		}else
		{
			echo "wrong username or password!";
		}
	}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Login Page</title>
</head>

<body>

<h1>This is the Login page</h1>

</body>
</html>

<body>
	<div id="box">
		<form method="post">
			<div style="font-size: 20px;margin: 10px; color: black;">Login</div> 
			<input id="textBoxUserName" type="text" name="userName"><br><br>
			<input id="textBoxPassword" type="password" name="userPassword"><br><br> 
		</form>

		<form action="index.php" onsubmit="myFunction()">
			<input type="submit" value="Login">
		</form>
	</div>






<script>
function myFunction() {
	alert("You have been logged in.")
}
</script>


	<br><h4>Don't Have An Account?</h4>
	<a href = "signup.php">Click to signup</a><br><br>



</body>
</html>