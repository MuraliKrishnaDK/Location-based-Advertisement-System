<?php 
include "config.php";
session_start();
//write the query to get data from users table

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
</head>
<body>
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
               // $sl=$_SESSION["id"];
				while ($row = $result->fetch_assoc()) {
                    if( $row['customerid']==$_SESSION["id"])
		?>
                   
					<tr>
					<td><?php echo $row['fence_id']; ?></td>
					<td><?php echo $row['latitude']; ?></td>
					<td><?php echo $row['longitude']; ?></td>
					<td><?php echo $row['radius']; ?></td>
					<td><?php echo $row['state']; ?></td>
					<td><a class="btn btn-info" href="update.php?fence_id=<?php$_SESSION["fid"]='fence_id'; echo $row['fence_id']; ?>">Edit</a>&nbsp;<a class="btn btn-danger" href="delete.php?fence_id=<?php echo $row['fence_id']; ?>">Delete</a></td>
					</tr>	
					
		<?php		}
			}
		?>
	        	
	</tbody>
</table>
	</div>

</body>
</html>