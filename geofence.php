<?php
require_once "config.php";
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true)
{
    header("location: login.php");
}
$latitude = $longitude =$radius= $customerid= "";
$latitude_err = $longitude_err = $radius_err="";

if ($_SERVER['REQUEST_METHOD'] == "POST"){
  
    // Check if latitude is empty
    if(empty(trim($_POST["latitude"]))){
      $latitude_err = "latitude cannot be blank";}
      else{$latitude = trim($_POST['latitude']);}

      if(empty(trim($_POST["longitude"]))){
        
        $longitude_err = "longitude cannot be blank";
        
    }else{$longitude = trim($_POST['longitude']);}

    if(empty(trim($_POST["radius"]))){
        
      $radius_err = "radius cannot be blank";
      
  }else{$radius = trim($_POST['radius']);}
  
  
$g=$_SESSION["id"];

    if(empty($latitude_err) && empty($longitude_err) && empty($radius_err) ) {
     $sql = "INSERT INTO geofence1 (customerid, latitude, longitude, radius) VALUES (?, ?, ?, ?)";
      //echo "Something went wrong... cannot redirect!";
      $stmt = mysqli_prepare($conn, $sql);
      if ($stmt)
      {
          mysqli_stmt_bind_param($stmt, "ssss", $param_customerid, $param_latitude, $param_longitude, $param_radius);
  
          // Set these parameters
          $param_customerid=$g;
          $param_latitude = $latitude;
          $param_longitude = $longitude;
          $param_radius=$radius;
          
          //$param_state="pending";
          // Try to execute the query
          if (mysqli_stmt_execute($stmt))
          {
              header("location: welcome.php");
          }
          else{
           
              echo "Something went wrong... cannot redirect!";
          }
      }
      mysqli_stmt_close($stmt);
  } mysqli_close($conn);

}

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
     
        
  </div>
     </ul>
  <div class="navbar-collapse collapse">
  <ul class="navbar-nav ml-auto">
  <li class="nav-item active">
        <a class="nav-link" href="#"> <img src="https://img.icons8.com/metro/50/000000/user-male-circle.png"/> <?php echo " ".$_SESSION['customername']?></a>
      </li>
  </ul>
  </div>
  </div>
</nav>


<div class="container mt-4">
<h3>Geofence Setup</h3>
<hr>
<form action="" method="post">
<h4>Location</h4>
    <div class="form-group col-md-6">
      <label for="inputname4">Latitude</label>
      <input type="number" class="form-control" name="latitude" id="inputdecimal4" max="180"  step="any">
    </div>

    <div class="form-group col-md-6">
      <label for="inputname4">Longitude</label>
      <input type="number" class="form-control" name="longitude" id="inputdecimal4" max="180"  step="any">
    </div>
   

   <div class="form-group col-md-6">
      <label for="inputnumber4">Fence Radius</label>
      <input type="number" class="form-control" name="radius" id="inputnumber4" placeholder="in meters">
    </div>
  
    
    <div class="form-group col-md-6">
  <button type="submit" class="btn btn-primary">Setup Fence</button>
</form>
</div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>
