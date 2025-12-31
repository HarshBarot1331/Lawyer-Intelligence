<?php
$response = array();
 mysql_connect("localhost","root","");
 $db= mysql_select_db("lawyer_android_db"); 
 
  $username=$_REQUEST["UserName"];
  $password=$_REQUEST["Password"]; 

  if (!empty($_REQUEST))
   { if (empty($_REQUEST['UserName']) || empty($_REQUEST['Password'])) {
  $response["success"] = 0;
   $response["message"] = "One or both of the fields are empty ."; 
   
  die(json_encode($response));
      }
  $query = " SELECT CustomerId FROM Customer WHERE UserName = '$username' ";
      
     $sql1=mysql_query($query);
  $row = mysql_fetch_array($sql1);
  if (!empty($row)) {
       $response["success"] = $row["CustomerId"];
          $response["message"] = "You have been sucessfully login";
         die(json_encode($response));
  }
  else{
   
  $response["success"] = 0;
          $response["message"] = "invalid username or password ";
  die(json_encode($response));
  }
      
   
   
  }
  else{
   
  $response["success"] = 0;
          $response["message"] = " One or both of the fields are empty ";
 die(json_encode($response));
  }
   
  mysql_close();
  ?>


