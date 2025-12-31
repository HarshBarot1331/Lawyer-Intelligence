<?php

  include("conn.php");

 



  $str = "select * from lawyer_detail";

  $result =  mysql_query( $str );
  //object
  
  
   if (isset( $_REQUEST['btnSubmit']))
   {
   
      $CaseTypeId = $_REQUEST['drpCategory'];
	  $city =  $_REQUEST['drpCity'];
	  
	  $str = "select * from lawyer_detail where case_type_id='$CaseTypeId' and City='$city'  ";
	  
	  $result =  mysql_query( $str );
	  
}
  
  
  
  
  $str1 = "select * from case_type";
  
  $result1 = mysql_query( $str1 );






?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>

<form id="form1" method="post">

 <table border="1">
 
  <tr>
    <td colspan="8"><div>Select Category Type: 
        
		
		
		<select name="drpCategory">
	   <?php
	     while($row = mysql_fetch_array($result1))
		 {
	   ?>
	   
	    <option value="<?php echo $row["CaseTypeId"] ?>"> <?php echo $row["CaseType"] ?> </option>
		
		<?php
		}
		?>
		
	  </select>
	
	
	
	
	
	<br /><br />
	Select City: 
        <select name="drpCity">
	
	<option>baroda</option>
	<option>ahmedabad</option>
	<option>bombay</option>
	<option>pune</option>
	</select>
	
	
	
        <input type="submit" name="btnSubmit" value="Search" />
    </div>      
      <div></div></td>
  </tr>
 
 
    <tr>
	   <td> Name </td>
	   <td> Address </td>
	   <td> City </td>
	   <td> Email </td>
	   <td> Phone </td>
	   <td> Image </td>
	 <td> Detail </td>
	 <td> Appointment </td>
	</tr>
	
	
	
	
	
	<?php
	  while($row = mysql_fetch_array($result)  )
	  {
	?>
	<tr>
	   <td> <?php echo $row["Name"] ?> </td>
	   <td> <?php echo $row["Address"] ?> </td>
	    <td> <?php echo $row["City"] ?> </td>
		 <td> <?php echo $row["Email"] ?> </td>
		  <td> <?php echo $row["Mobile"] ?> </td>
	   <td> <img height="100" width="100" src="LawyerImages/<?php echo $row["ImageName"] ?>" /> </td>
	   
	   
	 
	   
	   <td> 
	      <a href="ViewLawyerDetail.php?id=<?php echo $row["LawyerId"] ?>" >Detail </a>
	   </td>
	   
	   <td> 
	      <a href="Customer_Home.php?view=Appointment.php&id=<?php echo $row["LawyerId"] ?>" >Book Appointment </a>
	   </td>
	   
	</tr>
	<?php
	}
	?>
	
	
	
	
	
 </table>




</form>



</body>
</html>
