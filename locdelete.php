<?php 
include "config.php";
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true)
{
    header("location: login.php");
}
// if the 'id' variable is set in the URL, we know that we need to edit a record
if (isset($_GET['locid'])) {
	$locid = $_GET['locid'];


    
	// write delete query
	$sql = "DELETE FROM `location` WHERE `locid`='$locid'";

	// Execute the query

    $result = $conn->query($sql);
   
	if ($result == TRUE ) {
        echo "Record deleted successfully.";
        header("location: location.php");
	}else{
		echo "Error:" . $sql . "<br>" . $conn->error;
	}
}

?>