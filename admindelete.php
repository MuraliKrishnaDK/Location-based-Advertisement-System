<?php 
include "config.php";
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true)
{
    header("location: login.php");
}
// if the 'id' variable is set in the URL, we know that we need to edit a record
if (isset($_GET['id'])) {
	$fenceid = $_GET['id'];
   
	// write delete query
	//$sql = "DELETE FROM `orders` WHERE `id`='$fenceid'";
	$sql = "DELETE FROM `orders` WHERE `orders`.`id` = '$fenceid'";
	//"DELETE FROM `orders` WHERE `orders`.`Sl. No.` = 69"
	// Execute the query
	//"DELETE FROM `orders` WHERE `orders`.`r` = 1"
    $result = $conn->query($sql);
   
	$a="approved";

$ql="UPDATE `geofence1` SET `state` = '$a' WHERE `fid` = '$fenceid'";

    $result1 = $conn->query($ql);


	if ($result == TRUE) {
      //exit();
        header("location: adminwelcome.php"); 
	}else{
		echo "Error:" . $sql . "<br>" . $conn->error;
	}
}

?>