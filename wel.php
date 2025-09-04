<?php
require_once "config.php";
session_start();

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true)
{
    header("location: login.php");
}
//echo $_SESSION["id"];



?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

    <title>Location based Advertisement System</title>
  </head>
  <body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="#">LBAS</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNavDropdown">
    <ul class="navbar-nav">
      <li class="nav-item active">
        <a class="nav-link" href="#">Home <span class="sr-only">(current)</span></a>
      </li>

     
      <li class="nav-item">
        <a class="nav-link" href="campaign.php">Campaign</a>
      </li>

      
      <li class="nav-item">
        <a class="nav-link" href="logout.php">Logout</a>
      </li>
     
  </div>
     </ul>
    


  <div class="navbar-collapse collapse">
  <ul class="navbar-nav ml-auto">
  <li class="nav-item active">
        <a class="nav-link" href="#"> <img src="https://img.icons8.com/metro/50/000000/user-male-circle.png"/> <?php echo "Welcome ". $_SESSION['customername']?></a>
      </li>
  </ul>
  </div>

  </div>
  
</nav>

<div class="container my-4">
    <table class="table" id="myTable">
      <thead>
        <tr>
          <th scope="col">Sl. No.</th>
          <th scope="col">Fence Id</th>
          <th scope="col">Latitude</th>
          <th scope="col">Longitude</th>
          <th scope="col">Radius</th>
          
        <th scope="col">Status</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php 
       
          $sql = "SELECT * FROM `geofence1`";
          $result = mysqli_query($conn, $sql);
          $sno=0;
          while($row = mysqli_fetch_assoc($result)){
            $sn0=$sno+1;
            echo "<tr>
            <th scope='row'>". $sno . "</th>
            <td>". $row['fence_id'] . "</td>
            <td>". $row['latitude'] . "</td>
            <td>". $row['longitude'] . "</td>
            <td>". $row['radius'] . "</td>
            
            <td>". $row['state'] . "</td>
            <td>  <button class='delete btn btn-sm btn-primary' id=d".$row['sno'].">Delete</button>  </td>
          </tr>";
        } 
          ?>
</tbody>
</table>
  </div>
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>



<?php 
include "config.php";
include "navbar.php";
session_start();
//write the query to get data from users table
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true)
{
    header("location: login.php");
}
$sql = "SELECT * FROM geofence1";

//execute the query

$result = $conn->query($sql);


?>

<!DOCTYPE html>
<html>
<head>
	<title>View Page</title>
	 <!-- to make it looking good im using bootstrap -->
	 <!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="#">LBAS</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNavDropdown">
    <ul class="navbar-nav">
      <li class="nav-item active">
        <a class="nav-link" href="#">Home <span class="sr-only">(current)</span></a>
      </li>

     
      <li class="nav-item">
        <a class="nav-link" href="campaign.php">Campaign</a>
      </li>

      
      <li class="nav-item">
        <a class="nav-link" href="logout.php">Logout</a>
      </li>
     
  </div>
     </ul>
    


  <div class="navbar-collapse collapse">
  <ul class="navbar-nav ml-auto">
  <li class="nav-item active">
        <a class="nav-link" href="#"> <img src="https://img.icons8.com/metro/50/000000/user-male-circle.png"/> <?php echo "Welcome ". $_SESSION['customername']?></a>
      </li>
  </ul>
  </div>

  </div>
  
</nav>











	<div class="container">
		<h2>users</h2>
<table class="table">
	<thead>
		<tr>
		<th>Fence ID</th>
	
		<th>Latitude</th>
		<th>Longitude</th>
		<th>Radius</th>
    
		<th>Action</th>
	</tr>
	</thead>
	<tbody>	
		<?php
			if ($result->num_rows > 0) {
                //output data of each row
               //echo $_SESSION["id"];
				while ($row = $result->fetch_assoc()) {
                    if( $row['customerid']==$_SESSION["id"]){
		?>
                   
					<tr>
					<td><?php echo $row['id']; ?></td>
					<td><?php echo $row['latitude']; ?></td>
					<td><?php echo $row['longitude']; ?></td>
					<td><?php echo $row['radius']; ?></td>
				
					<td><a class="btn btn-info" href="update.php?id=<?php echo $row['id']; ?>">Alter Fence</a>&nbsp;<a class="btn btn-danger" href="delete.php?id=<?php echo $row['id']; ?>">Bring Down</a></td>
					</tr>	
					
		<?php		}}
			}
		?>
	        	
	</tbody>
</table>
	</div>

</body>
</html>