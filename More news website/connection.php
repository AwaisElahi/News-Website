<?php

//Connecting to database using approproate details, with error message if needed
$dbhost = "lochnagar.abertay.ac.uk";
$dbuser = "sql2406891";
$dbpass = "hash-daniel-taxi-turned";
$dbname = "sql2406891";

if (!$con = mysqli_connect($dbhost,$dbuser,$dbpass,$dbname)) 
{
   
	die("Failed to connect!");

}
?>