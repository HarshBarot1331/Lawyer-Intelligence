<?php
session_start();

  include("conn.php");

   
  
   if (isset($_REQUEST['id']))
   {
      
      $appointmentid = $_REQUEST['id'];
	 
	  $str = "update appointment_new set VarifyStatus='Varify' where appointmentid='$appointmentid'";
	  
	 // echo $str;
	  
	  mysql_query( $str );
	  
  }
  
  
  $lid = $_SESSION["LawyerId"];
  
   $str1 = "select * from appointment_new where LawyerId='$lid' ";

  $result =  mysql_query( $str1 );
  //object




?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>


<style>
table {
  border-collapse: collapse;
  width: 100%;
}

th, td {
  text-align: left;
  padding: 8px;
}

tr:nth-child(even){background-color: #f2f2f2}

th {
  background-color: #4CAF50;
  color: white;
}
</style>


</head>

<body>

<form id="form1" method="post">

 <table border="1">
 
  
 
    <tr>
	   <td> UserName </td>
	   <td> AppointmentDate </td>
	   <td> Time </td>
	   <td> Subject </td>
	   <td> VarifyStatus </td>
	   <td> Varify </td>
	</tr>
	
	
	
	
	
	<?php
	  while($row = mysql_fetch_array($result)  )
	  {
	?>
	<tr>
	   <td> <?php echo $row["UserName"] ?> </td>
	   <td> <?php echo $row["AppointmentDate"] ?> </td>
	    <td> <?php echo $row["Time"] ?> </td>
		 <td> <?php echo $row["Subject"] ?> </td>
		  <td> <?php echo $row["VarifyStatus"] ?> </td>
	   	   
	   <td> 
	      <a href="Lawyer_Home.php?view=Lawyer_ViewAppointment.php&id=<?php echo $row["appointmentid"] ?>" >Varify </a>
	   </td>
	   
	   
	   
	</tr>
	<?php
	}
	?>
	
	
	
	
	
 </table>




</form>



</body>
</html>
