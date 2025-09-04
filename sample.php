<?php
      if(!isset($_POST["submit123"]))
      {
         
         $res=mysqli_query($link,"SELECT * FROM orders");
          $res1=mysqli_query($link,"SELECT * FROM orders");
          $num= mysqli_num_rows($res1);
          $count=1;
        
  
         while($row=mysqli_fetch_array($res))
         {
            if($count<=$num)
            {
              

           
         ?>
         
        <div class="col-sm-4 mt-5">
          <div class="card" >
          <img  src="<?php  echo $row["lan"]?>" height="350px"  class="card-img-top"/>
          <div class="card-body">
          <h4 class="card-title" style="text-align: center"><?php  echo $row["lon"]  ?></h4>
          <p class="card-text" style="text-align: center">Rs <?php   echo $row["rad"];?></p>
         
        </div>
         <a href="Product_details.php?fid=<?php echo $row["fid"]; ?> & CATEGORY_NAME=<?php echo $row["CATEGORY_NAME"];?>" class="btn">View Description</a>
         </div>
        

  
        </div>
        

<?php
         }
         $count=$count+1;
        }
      }
      else{
        $found=0;
         $str=$_POST["search"];
          $res=mysqli_query($link,"SELECT * FROM orders WHERE lon='$str' OR CATEGORY_NAME='$str'");
          while($row=mysqli_fetch_array($res))
           { 
             $found++;
            
             
            ?>
            
             
              <div class="col-sm-4 mt-5">
          <div class="card">
            
          <img  src="<?php  echo $row["lan"]?>" height="350px"  class="card-img-top" />
          <div class="card-body">
          <h4 class="card-title" style="text-align: center"><?php  echo $row["lon"]  ?></h4>
          <p class="card-text" style="text-align: center">Rs <?php   echo $row["rad"];?></p>
         
        </div>
         <a href="Product_details.php?fid=<?php echo $row["fid"]; ?> & CATEGORY_NAME=<?php echo $row["CATEGORY_NAME"];?>" class="btn">View Description</a>

         </div>
        

  
        </div>
           
        <?php

           }
           if($found==0)
           {
              echo "<script> alert('No orders/Category found');window.location='orders.php'</script>";
           }
          

      }
     

?>
