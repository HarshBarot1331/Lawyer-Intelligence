<?php
@session_start();
	include("conn.php");
//button click event
if( isset($_REQUEST["btnsubmit"]))
{
date_default_timezone_set('Asia/Calcutta');
  $cid = $_SESSION["CustomerId"];
  $lawyerid = $_REQUEST["id"];
  $appointmentDate = date("Y/m/d");
  $appointmentTime = date("h:i a");
  $subject = $_REQUEST["txtsubject"];
  $verifyStatus = "pending";
  
  $str = "insert into appointment_new(CustomerId,LawyerId,AppointmentDate,Time,Subject,VarifyStatus)
  values('$cid','$lawyerid','$appointmentDate','$appointmentTime','$subject','$verifyStatus')";
  
  echo $str;
  
  mysql_query($str);

}

?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Appointment</title>
</head>

<body>
<div class="container">
  
   <form method="post" class="form-horizontal">
   
   <div class="form-group">
     <label class="col-sm-2">Subject: </label>
	 <div class="col-sm-10">
	   <input required placeholder="Subject" type="text" name="txtsubject" class="form-control" />
	 </div>
   </div>
   
   <div class="form-group">
      <div class="col-sm-offset-2 col-sm-10">
	   <input onClick="return validate();" type="submit" name="btnsubmit" value="Register" class="btn btn-primary" /> 	  
	  </div>
   </div>
      
   </form>
  
  </div>

</body>
</html>
