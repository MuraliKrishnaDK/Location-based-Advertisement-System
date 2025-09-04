<?php 
include "config.php";
session_start();
//write the query to get data from users table
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true)
{
    header("location: login.php");
}
$sql = "SELECT * FROM orders";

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
        <a class="nav-link" href="customer.php">Customers</a>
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
		<th>ID</th>
    <th>CustomerID</th>
    <th>AD ID</th>
		<th>Latitude</th>
		<th>Longitude</th>
		<th>Radius</th>
    <th>Status</th>
		<th>Action</th>
	</tr>
	</thead>
	<tbody>	
		<?php
			if ($result->num_rows > 0) {
                //output data of each row
               
				while ($row = $result->fetch_assoc()) {
                   
		?>
                   
					<tr>
					<td><?php echo $row['id']; ?></td>
          
          <td><?php echo $row['custid']; ?></td>
          <td><?php echo $row['adID']; ?></td>
					<td><?php echo $row['latitude']; ?></td>
					<td><?php echo $row['longitude']; ?></td>
					<td><?php echo $row['radius']; ?></td>
					<td><?php echo $row['Status']; ?></td>
					<td><a class="btn btn-danger" href="admindelete.php?id=<?php echo $row['id']; ?>">Approve </a></td>
					</tr>	
					
		<?php		}
			}
		?>
	        	
	</tbody>
</table>
	</div>

</body>
</html>