<?php
include("conn.php");
session_start();
   
    if( isset($_REQUEST['id'] ))
  {
      $id = $_REQUEST["id"];
	  
	  
	  $_SESSION["id"] = $id;
  }
   
   
   if( isset($_REQUEST['btnSubmit'] ))
  {

       if($_POST["start"] == "")
	   {
	      echo "enter start date and time.";
	   }
	   else
	   {
    

        $LawyerId =  $_SESSION["id"];

        $start = date('Y-m-d H:i:s',strtotime($_POST["start"]));
		$end =   date('Y-m-d H:i:s',strtotime($_POST["end"]));
		$title =$_POST["title"];
   
    $str = "Insert into appointment(LawyerId,start,end,title)values('$LawyerId','$start','$end','$title')";

// echo $str;

      mysql_query( $str );
       }
   
   }
	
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

<form id="form1" method="post">
  <table width="200" border="0">
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>Enter start: </td>
      <td> <input required  type="text" name="start" /> ex.2017-01-22 07:00:00 </td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>Enter end </td>
      <td><input required type="text" name="end"/> 2017-01-22 07:30:00</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>Enter title: </td>
      <td><input  required  type="text" name="title" /></td>
      <td>&nbsp;</td>
    </tr>
   
    <tr>
      <td>&nbsp;</td>
      <td><input type="submit" name="btnSubmit" value="Submit" /></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
  </table>
  
  
  
  
</form>


</div></div>






</body>
</html>
