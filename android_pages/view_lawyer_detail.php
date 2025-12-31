<?php

  include("conn.php");

  $id = $_REQUEST["id"]; 
  //$CustomerId = $_REQUEST["CustomerId"];
  
  
  $str = "select * from lawyer_detail where LawyerId='$id' ";
  
  $result = mysql_query( $str );
  
  $row = mysql_fetch_array( $result );
  
  
   
  
?>


<!DOCTYPE html>
<html>
<head>
<title>Law a Society & People Category Flat Bootstrap responsive Website Template | Home :: w3layouts</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<link href="../css/bootstrap.css" rel='stylesheet' type='text/css' />
<link href="../css/style.css" rel='stylesheet' type='text/css' />
<link href='//fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,400,300,600,700|Six+Caps' rel='stylesheet' type='text/css' />


<link rel="stylesheet" href="../css/flexslider.css" type="text/css" media="screen" />
<script src="../js/jquery.min.js"></script>
<script type="../text/javascript" src="js/bootstrap.js"></script>
</head>
<body>
<div class="header-top">
		<div class="container">
<table width="300" border="0">
  <tr>
    <td> Name </td>
    <td> <?php echo $row["Name"] ?>   </td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>Address</td>
    <td><?php echo $row["Address"] ?></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>Mobile </td>
    <td><?php echo $row["Mobile"] ?></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>Designation </td>
    <td><?php echo $row["Designation"] ?></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>Image</td>
    <td><img src="../lawyer_pic/<?php echo $row["ImageName"] ?>" /></td>
    <td>&nbsp;</td>
  </tr>
 
</table>

</div></div>



</body>
</html>
