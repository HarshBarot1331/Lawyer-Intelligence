<?php
@session_start();

include("conn.php");


if(isset($_REQUEST["btnsubmit"]))
{
  header("location:chat2.php");
}


$str = "select distinct username1 from chat";

$result = mysql_query( $str);
//object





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

<h2>Chat Messages</h2>



<?php 
  while($row = mysql_fetch_array($result))
  {
?>

<?php if($row["username1"]!= "" ) 
{
?>
<div class="container1">
  <img src="a1.png" alt="Avatar" style="width:100%;">
  <p> <?php echo $row["username1"]   ?>  </p>
  
  <span class="time-right"> 
     <a href="admin.php?username=<?php echo $row["username1"] ?>" >select</a>
  </span>
  
</div>

<?php
 } 
?>



<?php
}
?>


</div>




</div>

</form>
</div>
</body>
</html>
