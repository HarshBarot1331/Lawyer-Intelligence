<?php

  include("conn.php");

 
  if(isset($_REQUEST["idapp"]))
  {
     $id = $_REQUEST["idapp"];
  
     $strup = "update lawyer_detail set status='approve' where LawyerId='$id'  ";
  
      mysql_query( $strup);
  
  }
  
   if(isset($_REQUEST["idrej"]))
  {
     $id = $_REQUEST["idrej"];
  
     $strup = "update lawyer_detail set status='reject' where LawyerId='$id'  ";
  
      mysql_query( $strup);
  
  }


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

<br /><br />

 <table border="1">
 
  <tr>
    <td colspan="7"><div>Select Category Type: 
        
		
		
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
	      <td> Status </td>
	 <td> Detail </td>
	 <td> Approve </td>
	 <td> Reject </td>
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
	   
	    <td> <?php echo $row["status"] ?> </td>
	 
	   
	   <td> 
	      <a href="Admin_Home.php?view=Admin_ViewLawyerDetail.php&id=<?php echo $row["LawyerId"] ?>" >Detail </a>
	   </td>
	   
	    <td> 
	      <a href="Admin_Home.php?view=Admin_DisplayLawyer.php&idapp=<?php echo $row["LawyerId"] ?>" >Approve </a>
	   </td>
	   
	    <td> 
	      <a href="Admin_Home.php?view=Admin_DisplayLawyer.php&idrej=<?php echo $row["LawyerId"] ?>" >Reject </a>
	   </td>
	   
	</tr>
	<?php
	}
	?>
	
	
	
	
	
 </table>




</form>



</body>
</html>
