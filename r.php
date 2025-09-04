<?php
require_once "config.php";
$sql=$conn->query("SELECT fid FROM geofence1"); 
?>

<select name="geofence1">  // list box select command
<?php
while($rows=$sql->fetch_assoc()){//Array or records stored in $row
        $fid=$rows['fid'];
echo "<option value='$fid'>$fid"; 

/* Option values are added by looping through the array */ 

}?>
</select>
