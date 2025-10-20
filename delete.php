<?php 
include "config.php";
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true)
{
    header("location: login.php");
}
// if the 'id' variable is set in the URL, we know that we need to edit a record
if (isset($_GET['fid'])) {
	$fenceid = $_GET['fid'];



	// write delete query
	$sql = "DELETE FROM `geofence1` WHERE `fid`='$fenceid'";

	// Execute the query
	$result = $conn->query($sql);



	if ($result == TRUE ) {
        echo "Record deleted successfully.";
        header("location: welcome.php");
	}else{
		echo "Error:" . $sql . "<br>" . $conn->error;
	}
}

?>