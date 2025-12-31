<?php
 
/*
 * Following code will list all the products
 */
 
// array for JSON response
$response = array();
 

mysql_connect('localhost','root','');
mysql_select_db('lawyer_android_db');

if( isset($_REQUEST["ActId"]))
{
$ActId = $_REQUEST['ActId'];

// get all products from products table
$result = mysql_query("SELECT * FROM act_detail where ActId='$ActId' ") or die(mysql_error());
 

}

 
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</head>
<body background="../d.jpg">

<div class="container">
  <h2>Act Details:</h2>
  <ul class="list-group">
  
  <?php
  while( $row = mysql_fetch_array( $result) )
  {
  ?>
    
	<p> ActNumber : <?php echo $row["ActNumber"] ?> </p>
	<p> Applied Year : <?php echo $row["AppliedYear"] ?> </p>
	<p> Description : <?php echo $row["Description"] ?> </p>
	 
	
	
  <?php
  }
  ?>   
   
	
	
  </ul>
</div>

</body>
</html>




