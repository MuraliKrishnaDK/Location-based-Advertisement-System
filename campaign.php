<?php
require_once "config.php";
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true)
{
    header("location: login.php");
}

$adname = $ad_type  = $adfeaturing  = $addescription= "";
$ad_name_err = $ad_type_err  = $ad_featuring_err  = $ad_description_err= "";

if ($_SERVER['REQUEST_METHOD'] == "POST"){
    // Check if latitude is empty
    if(empty(trim($_POST["adname"]))){
      $ad_name_err = "ad_name cannot be blank";}
      else {
      
        $adname =trim($_POST['adname']);
        $_SESSION["adname"]=$adname;
    }

      if(empty(trim($_POST["ad_type"]))){
        
        $ad_type_err = "ad_type cannot be blank";
        
    }else {
      $ad_type = trim($_POST['ad_type']);
  }

    if(empty(trim($_POST["adfeaturing"]))){
        
      $ad_featuring_err = "adfeaturing cannot be blank";
      
  }else {
    $adfeaturing  = trim($_POST['adfeaturing']);
}
  if(empty(trim($_POST["addescription"]))){
        
    $ad_description_err = "addescription cannot be blank";
    
}else {
  $addescription = trim($_POST['addescription']);
  
}

 

if(empty($ad_name_err)  && empty($ad_description_err) && empty($ad_featuring_err) && empty($ad_type_err))
{
    $sql = "INSERT INTO campaign (customer_id, adname, ad_type, adfeaturing, addescription) VALUES (?, ?, ?, ?, ?)";
   
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt)
    {
        mysqli_stmt_bind_param($stmt, "sssss", $param_customer_id, $param_adname, $param_ad_type, $param_adfeaturing, $param_addescription);

        // Set these parameters
        $param_adname = $adname;
        $param_ad_type = $ad_type;
        $param_adfeaturing=$adfeaturing;
        $param_addescription = $addescription;
        $param_customer_id = $_SESSION["id"];
        
       

        // Try to execute the query
        if (mysqli_stmt_execute($stmt))
        {
          
          
            header("location: geofence.php");
        }
        else{
            echo "Something went wrong... cannot redirect!";
        }
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($conn);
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
      <li class="nav-item active">
        <a class="nav-link" href="welcome.php">Home <span class="sr-only">(current)</span></a>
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
        <a class="nav-link" href="#"> <img src="https://img.icons8.com/metro/50/000000/user-male-circle.png"/> <?php echo " ".$_SESSION['customername']?></a>
      </li>
  </ul>
  </div>
  </div>
</nav>

<div class="container mt-4">
<h3>Ad Details</h3>
<hr>
<form action="" method="post">
  
    <div class="form-group col-md-6">
      <label for="inputname2">Ad Name</label>
      <input type="text" class="form-control" name="adname" id="adname" placeholder="Ad Name" data-validation="alphanumeric" required="true" data-validation-allowing="_">
    </div>
    
    <div class="form-group col-md-6">
      <label for="inputname2">Ad Featuring</label>
      <input type="text" class="form-control" name="adfeaturing" id="adfeaturing" placeholder="product advertised" data-validation="alphanumeric" required="true" data-validation-allowing="_">
    </div>
    <div class="form-group col-md-6">
    <label for="inputname4">Ad Type</label><br>
    <select class="form-select" name="ad_type" id="ad_type" required="true" aria-label="Default select example">
  <option selected>Static Ad(push notifications)</option>
  <option value="1">Video Ad</option>
  <option value="2">Audio Ad</option>
  
</select></div>


<div class="form-group col-md-6">
    <label for="inputname2">Ad Description</label>
    <input type="text" class="form-control" name="addescription" id="addescription" required="true" placeholder="about Ad">
  </div>
  <div class="form-group col-md-6">
  <button type="submit" class="btn btn-primary">Next</button>
  </div>
    
 
</form>
</div>


    



    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>