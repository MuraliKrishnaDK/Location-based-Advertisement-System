<?php 
require_once "config.php";
session_start();
//write the query to get data from users table
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true)
{
    header("location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<style>
ul {
  list-style-type: none;
  margin: 0;
  padding: 0;
  overflow: hidden;
  background-color: #333;
}

li {
  float: left;
}

li a {
  display: block;
  color: white;
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
}

li a:hover {
  background-color: #111;
}
</style>
</head>
<body>

<ul>
<li><a> <img src="https://img.icons8.com/metro/50/000000/user-male-circle.png"/> <?php echo "Welcome ". $_SESSION['customername']?></a></li>
  <li><a href="welcome.php">Home</a></li>
  <li><a href="campaign.php">Campaign</a></li>
  <li><a href="custlocation.php">Locations</a></li>
  <li><a href="logout.php">Logout</a></li>
  
  
</ul>

</body>
</html>