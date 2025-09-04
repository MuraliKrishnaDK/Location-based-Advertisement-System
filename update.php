<?php 
include "config.php";

session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true)
{
    header("location: login.php");
}
// if the form's update button is clicked, we need to process the form
	if (isset($_POST['update'])) {
		$latitude = $_POST['latitude'];
		$fenceid = $_POST['fenceid'];
		$longitude = $_POST['longitude'];
		$radius = $_POST['radius'];
		$adid=$_POST['adid'];
		

		// write the update query
		$sql = "UPDATE `geofence1` SET `latitude`='$latitude',`longitude`='$longitude',`radius`='$radius' WHERE `fid`='$fenceid'";

		// execute the query
		$result = $conn->query($sql);

		if ($result == TRUE) {
            header("location: welcome.php");
			//echo "Record updated successfully.";
		}else{
			echo "Error:" . $sql . "<br>" . $conn->error;
		}
	}


// if the 'fid' variable is set in the URL, we know that we need to edit a record
if (isset($_GET['fid'])) {
	$fenceid = $_GET['fid'];

	// write SQL to get user data
	$sql = "SELECT * FROM `geofence1` WHERE `fid`='$fenceid'";

	//Execute the sql
	$result = $conn->query($sql);

	if ($result->num_rows > 0) {
		
		while ($row = $result->fetch_assoc()) {
            if($row['customerid']==$_SESSION["id"]){
			$latitude = $row['latitude'];
			$longitude = $row['longitude'];
			$radius = $row['radius'];
			
			$fid = $row['fid'];
		}}

	?>
		<h2>Update</h2>
		<form action="" method="post">
		  <fieldset>
		    <legend>Edit:</legend>
		    Latitude:<br>
		    <input type="number" name="latitude" id="latitude" max="180"  step="any" value="<?php echo $latitude; ?>">
		    <input type="hidden" name="fenceid" id="fenceid"  value="<?php echo $fid; ?>">
			<input type="hidden" name="adid" id="adid"  value="<?php echo $adid; ?>">
		    <br>
		    Longitude:<br>
		    <input type="number" name="longitude" id="longitude" max="180"  step="any" value="<?php echo $longitude; ?>">
		    <br>
		    Radius:<br>
		    <input type="number" name="radius" id="radius" max="180"  step="any" value="<?php echo $radius; ?>">
		    <br>
		   				    
		    <input type="submit" value="Update" name="update">
		  </fieldset>
		</form>

		</body>
		</html>




	<?php
	} else{
        // If the 'id' value is not valid, redirect the user back to view.php page
      
		header('Location: welcome.php');
	}

}
?>