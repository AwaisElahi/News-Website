<?php
session_start();

	include("connection.php");
	include("functions.php");


	$user_data = CheckLogin($con);
	$requiredRank = 1;


// Add item to database     
if($_SERVER['REQUEST_METHOD'] == "POST")
{
    $commentText = $_POST['commentText'];
	$postID = (int) $_POST['commentSubmit'];
	$userID = (int) $_SESSION['userID'];
echo $userID . " " . $postID . " " .  $commentText;

  // Prepare SQL statement to prevent SQL injection
                $stmt = $con->prepare("INSERT INTO Comments (commentText, userID, postID) VALUES (?, ?, ?)");
                $stmt->bind_param("sii", $commentText, $userID, $postID);

//Comment uploading to database not currently working. userID, postID and comment text are successfully echoed with no error message, but not recorded on database for some reason.
                if($stmt->execute()) {
                    echo "Item Added Successfully.";
                } else {
                    echo "Error: " . $stmt->error;
                }
                $stmt->close();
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


<h1>Welcome to the home page <?php echo $user_data['userName']; ?> </h1>

<a href = "logout.php">Logout</a><br>

<?php 

if(CheckRankAccess($requiredRank,$user_data)){

?>	
	<br><a href="additem.php">Create post</a><br>
	<br><a href="profile.php">Update profile</a><br>


<!-- Slideshow container -->
<div class="slideshow-container">

  <!-- Full-width images with number and caption text -->
  <div class="mySlides fade">
    <div class="numbertext">1 / 3</div>
    <img src="uploads/img1.jpg" style="width:100%">
    <div class="text">Carousel Image 1</div>
  </div>

  <div class="mySlides fade">
    <div class="numbertext">2 / 3</div>
    <img src="uploads/img2.jpg" style="width:100%">
    <div class="text">Carousel Image 2</div>
  </div>

  <div class="mySlides fade">
    <div class="numbertext">3 / 3</div>
    <img src="uploads/img3.jpg" style="width:100%">
    <div class="text">Carousel Image 3</div>
  </div>

  <!-- Next and previous buttons -->
  <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
  <a class="next" onclick="plusSlides(1)">&#10095;</a>
</div>
<br>

<!-- The dots/circles -->
<div style="text-align:center">
  <span class="dot" onclick="currentSlide(1)"></span>
  <span class="dot" onclick="currentSlide(2)"></span>
  <span class="dot" onclick="currentSlide(3)"></span>
</div>


<script>
let slideIndex = 1;
showSlides(slideIndex);

// Next/previous controls
function plusSlides(n) {
  showSlides(slideIndex += n);
}

// Thumbnail image controls
function currentSlide(n) {
  showSlides(slideIndex = n);
}

function showSlides(n) {
  let i;
  let slides = document.getElementsByClassName("mySlides");
  let dots = document.getElementsByClassName("dot");
  if (n > slides.length) {slideIndex = 1}
  if (n < 1) {slideIndex = slides.length}
  for (i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";
  }
  for (i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace(" active", "");
  }
  slides[slideIndex-1].style.display = "block";
  dots[slideIndex-1].className += " active";
}
</script>


<?php 	
	DisplayAllUsers($con);
}
else{
	echo "<br>" . "Nothing to see here. Move along" . "<br><br>";
}
?>	

<h2>Search For Users</h2>
<!-- Search form -->
<form action="viewprofile.php" method="get">
    <input type="text" name="searchTerm" placeholder="Search for a user...">
    <input type="submit" value="Search">
	<br><br>
</form>
<?php 	
// display items for sale
$sql = "SELECT * FROM Items";
$result = $con->query($sql);    
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<br>". $row["itemName"]."<br><br>";
        echo "<img src='" . $row['itemImage']. "' alt='Item Image'>";
?>
<div class="card_posts">
<?php 
		echo "<h2><br><br> Post : </h2><h3>". $row["itemPost2"]."</h3><br><br>
<hr>
";

$sql2 = "SELECT * FROM Comments
	WHERE itemID = " . $row["itemID"];

$result2 = $con->query($sql2);    
if ($result2->num_rows > 0) {
    while($comment = $result2->fetch_assoc()) {
        echo "<br>User ID: ". $comment["userID"]."<br><br>";
        echo "<p>". $comment['commentText']. "</p>";
		echo "<hr>";
	}
}
?>
</div>

    <div id="vote-system">
        <button id="upvote-button">&#x25B2;</button>
        <button id="downvote-button">&#x25BC;</button><br><br>
    </div>

    <script>
        document.getElementById('upvote-button').addEventListener('click', function() {
            this.classList.add('voted');
            document.getElementById('downvote-button').classList.remove('voted');
        });

        document.getElementById('downvote-button').addEventListener('click', function() {
            this.classList.add('voted');
            document.getElementById('upvote-button').classList.remove('voted');
        });
    </script>


<?php
echo "
    <form method='post' enctype='multipart/form-data'>

		<p>Comment</p>
        <input id='text' type='text' name='commentText'>
		<br><br>


        <input id='button' type='submit' name='commentSubmit' value='Post Comment'>
		<br><br>

    </form>";

?>

 <?php      
        // old button 
		//<button type="button" onclick="alert('You clicked on <?php echo addslashes($row['itemName']);')">Add to Basket!</button>
		
		// new button 
        echo "<a href='viewitem.php?itemID=" . urlencode($row['itemID']) . "' class='button'>View Post</a><br><br><br>";        
    }
} 
else {
    echo "0 item results" . "<br>";
}

?>


</body>
</html>