<?php
require_once "config.php";
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true)
{
    header("location: login.php");
}
$customername = $password = $confirm_password = $email= $brandname= "";
$customername_err = $password_err = $confirm_password_err = $emailErr = $brandname_err = "";

if ($_SERVER['REQUEST_METHOD'] == "POST"){

    // Check if customername is empty

    if(empty(trim($_POST["customername"]))){
        $customername_err = "customername cannot be blank";
        
    }
    else{
        $sql = "SELECT id FROM logins WHERE customername = ?";
        $stmt = mysqli_prepare($conn, $sql);
        
        if($stmt)
        {
            mysqli_stmt_bind_param($stmt, "s", $param_customername);

            // Set the value of param customername
            $param_customername = trim($_POST['customername']);

            // Try to execute this statement
            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_store_result($stmt);
                if(mysqli_stmt_num_rows($stmt) == 1)
                {
                    $customername_err = "This customername is already taken"; 
                    //die("error:This customername is already taken");
                    echo '<script>alert("Username already taken")</script>'; 
                }
                else{
                  $customername = test_input($_POST["customername"]);
                  if($customername==="Invalid"){$customername_err = "Special customername"; 
                   // $customername = trim($_POST['customername']);
                   echo '<script>alert("No special characters in username")</script>'; }
                }
            }
            else{
                echo "Something went wrong";
            }
        }
    }

    mysqli_stmt_close($stmt);
    
   if(empty(trim($_POST['brandname']))){
      $brandname_err = "Password cannot be blank";
  }else {
    
      $sql = "SELECT id FROM logins WHERE brandname = ?";
      $stmt = mysqli_prepare($conn, $sql);
       
      if($stmt)
      {
          mysqli_stmt_bind_param($stmt, "s", $param_brandname);

          // Set the value of param brandname
          $param_brandname = trim($_POST['brandname']);

          // Try to execute this statement
          if(mysqli_stmt_execute($stmt)){
              mysqli_stmt_store_result($stmt);
              if(mysqli_stmt_num_rows($stmt) == 1)
              {
                  $brandname_err = "This brandname is already taken"; 
                  //die("error:This brand is already taken");
                  echo '<script>alert("Brandname already taken")</script>'; 
              }
              else{
                $brandname = test_input($_POST["brandname"]);
                  if($brandname==="Invalid"){$brandname_err = "Special brandname"; 
                  echo '<script>alert("No special characters in brandname")</script>'; }
                 // $brandname = trim($_POST['brandname']);
              }
          }
          else{
              echo "Something went wrong";
          }
      }
  }
  mysqli_stmt_close($stmt);


    if (empty(trim($_POST["email"]))) {
      $emailErr = "Email is required";
    } else {
      $email = test_input($_POST["email"]);
      
      // check if e-mail address is well-formed
      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format";
        echo '<script>alert("Invalid email format")</script>'; 
      }
    }

// Check for password
if(empty(trim($_POST['password']))){
    $password_err = "Password cannot be blank";
}
elseif(strlen(trim($_POST['password'])) < 5){
    $password_err = "Password cannot be less than 5 characters";
}
else{
    $password = trim($_POST['password']);
}

// Check for confirm password field
if(trim($_POST['password']) !=  trim($_POST['confirm_password'])){
   $password_err = "Passwords should match";
    echo '<script>alert("Passwords should match")</script>'; 
    
}



// If there were no errors, go ahead and insert into the database
if(empty($customername_err) && empty($password_err) && empty($confirm_password_err) && empty($brandname_err) && empty($emailErr))
{
    $sql = "INSERT INTO logins (customername, brandname, email, password) VALUES (?, ?, ?, ?)";
   
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt)
    {
        mysqli_stmt_bind_param($stmt, "ssss", $param_customername, $param_brandname, $param_email, $param_password);

        // Set these parameters
        $param_customername = $customername;
        $param_brandname = $brandname;
        $param_email=$email;
        $param_password = password_hash($password, PASSWORD_DEFAULT);

        // Try to execute the query
        if (mysqli_stmt_execute($stmt))
        {

            header("location: login.php");
        }
        else{
            echo "Something went wrong... cannot redirect!";
        }
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($conn);
}

function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);

  if(preg_match("/([%\$#\*]+)/", $data))
    {
      
      return "Invalid";
      
    }
    else
    {
      return $data;
    }
  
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

    <title>Location based Advertisement system!</title>
  </head>
   <body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="#">LBAS</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNavDropdown">
  <ul class="navbar-nav">
      
      <li class="nav-item">
        <a class="nav-link" href="register.php">Register</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="login.php">Login</a>
      </li>    
    </ul>
  </div>
</nav>

<div class="container mt-4">
<h3>Register</h3>
<hr>
<form action="" method="post">
  
    <div class="form-group col-md-6">
      <label for="inputname4">Username</label>
      <input type="text" class="form-control" name="customername" placeholder="Name"id="validationDefault01"  required="true">
    </div>

    <div class="form-group col-md-6">
      <label for="inputname4">Brand Name</label>
      <input type="text" class="form-control" name="brandname" id="validationDefault01"  required="true" placeholder="Brand Name">
    </div>


<div class="form-group col-md-6">
    <label for="inputAddress2">Email</label>
    <input type="text" class="form-control" name="email" id="validationDefault01"  required="true" placeholder="Email">
  </div>

    <div class="form-group col-md-6">
      <label for="inputPassword4">Password</label>
      <input type="password" class="form-control" name ="password" id="password"  required="true" placeholder="Password">
    </div>
  
  <div class="form-group col-md-6">
      <label for="inputPassword4">Confirm Password</label>
      <input type="password" class="form-control" name ="confirm_password" id="confirm_password"  required="true" placeholder="Confirm Password">
    </div>
    
  
    <div class="form-group col-md-6">
  <button type="submit" class="btn btn-primary"  onclick="myFunction()">Sign in</button>
  <error id="alert"></error></div>
</form>
</div>


    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>
