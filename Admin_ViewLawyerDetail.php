<?php

  include("conn.php");

  $id = $_REQUEST["id"]; 
  
  $str = "select * from lawyer_detail where LawyerId='$id' ";
  
 // echo $str;
  
  $result = mysql_query( $str );
  
  $row = mysql_fetch_array( $result );
  
  
   
  
?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>

<table width="200" border="1">
  <tr>
    <td>Name </td>
    <td> <?php echo $row["Name"] ?>   </td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>Address</td>
    <td><?php echo $row["Address"] ?></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>City</td>
    <td><?php echo $row["City"] ?></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>Email </td>
    <td><?php echo $row["Email"] ?></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>Image</td>
    <td><img src="LawyerImages/<?php echo $row["ImageName"] ?>" /></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><a href="Admin_Home.php?view=Admin_DisplayLawyer.php" > back </a></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>





</body>
</html>
