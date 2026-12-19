
<script>
						function myFunction() {
							alert('You have been logged in.');
							window.location.href = 'index.php';
						}
						
						function myFunction2() {
							alert('Please enter the correct login details.');
							window.location.href = 'login.php';
						}
</script>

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
					
					echo "<script>
						myFunction();
					</script>";
					exit(); // Stop further script execution
				}
			}

			echo "<script> 
					myFunction2();
				</script>";
		}else
		{
			echo "<script> 
					myFunction2();
				</script>";
		}
	}
?>

<!DOCTYPE html>
<html>
<head>

<!-- Latest compiled and minified CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Latest compiled JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<link rel="stylesheet" href="SMStyle1.css"

</head>

<body>

<div class="header" id="myHeader">
  <h2>wais' Social Media</h2>
</div>

<h1>Welcome to the Login page</h1>


	<div class="card_login">
		<form method="post">
			<p>Username</p>
			<input id="textBoxUserName" type="text" name="userName"><br><br>
			<p>Password</p>
			<input id="textBoxPassword" type="password" name="userPassword"><br><br> 
			<input type="submit" value="Login">
		</form>

			<br><h4>Don't Have An Account?</h4>
	<a href = "signup.php">Click to signup</a><br><br>

	</div>






</body>
</html>