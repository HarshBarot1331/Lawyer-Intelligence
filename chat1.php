<?php
@session_start();

include("conn.php");


 //$_SESSION["username"]="bhavin";
 $username =  $_SESSION["UserName"];


if(isset($_REQUEST["btnsubmit"]))
{


  $message = $_REQUEST["txtmessage"];

  
      date_default_timezone_set('Asia/Calcutta');
	  
	  $Date = date("Y/m/d");
	  
	 
      $Time=date("h:i a");
  
  $str ="insert into chat(username1,username2,message,chat_time,chat_date,usertype)values('$username','Admin','$message','$Time','$Date','u1')";
  
  mysql_query( $str);
}




$str = "select * from chat where username1='$username' and username2='Admin' ";
//echo $str;

$result = mysql_query( $str);
//object

$temp = mysql_fetch_array($result);



?>



<!DOCTYPE html>
<html>
<head>
<meta http-equiv="refresh" content="10" >

 <meta name="viewport" content="width=device-width, initial-scale=1.0">


<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
 


<style>
body {
    margin: 0 auto;
    max-width: 800px;
    padding: 0 20px;
}

.container1 {
    border: 2px solid #dedede;
    background-color: #f1f1f1;
    border-radius: 5px;
    padding: 10px;
    margin: 10px 0;
}

.darker {
    border-color: #ccc;
    background-color: #ddd;
}

.container1::after {
    content: "";
    clear: both;
    display: table;
}

.container1 img {
    float: left;
    max-width: 60px;
    width: 100%;
    margin-right: 20px;
    border-radius: 50%;
}

.container1 img.right {
    float: right;
    margin-left: 20px;
    margin-right:0;
}

.time-right {
    float: right;
    color: #aaa;
}

.time-left {
    float: left;
    color: #999;
}
</style>
</head>
<body>
<div class="wll well-sm" style="background-color:#FFFF99">

<h2>Chat Messages: <?php echo $temp["username1"] ?></h2>



<?php 
  while($row = mysql_fetch_array($result))
  {
?>

<?php
  if($row["usertype"] == "u1")
  {
?>
<div class="container1">
  <img src="a1.png" alt="Avatar" style="width:100%;">
  <p> <?php echo $row["message"]   ?>  </p>
  <span class="time-right"> <?php echo $row["chat_date"]   ?> : <?php echo $row["chat_time"]   ?>     </span>
</div>
 <?php
  }
  ?>


<?php
  if($row["usertype"] == "u2")
  {
?>
<div class="container1 darker">
  <img src="a2.png" alt="Avatar" class="right" style="width:100%;">
  <p> <?php echo $row["message"]   ?>   </p>
  <span class="time-left"> <?php echo $row["chat_date"]   ?> : <?php echo $row["chat_time"]   ?>  </span>
</div>
 <?php
  }
  ?>



<?php
}
?>


</div>


<div class="well well-sm" style="background-color:#FF9966">


<form class="form-horizontal" method="post" >

<div class="form-group">

<div class="col-sm-10">
<input type="text" name="txtmessage" class="form-control" />
</div>

<div class="col-sm-2">
<input type="submit" name="btnsubmit" value="send" class="btn btn-primary" />
</div>

</div>

</form>
</div>
</body>
</html>
