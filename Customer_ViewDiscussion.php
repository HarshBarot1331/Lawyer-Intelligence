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
  
  
    $CustomerId = $_SESSION["CustomerId"];
  
   $str1 = "select Customer.CustomerId,QuestionId,UserName,QuestionName from discussion_question,customer where discussion_question.CustomerId = customer.CustomerId and Customer.CustomerId='$CustomerId'  ";

  $result =  mysql_query( $str1 );
  //object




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
	   <td> UserName </td>
	   <td> Question </td>
	   <td> Select Question </td>
	</tr>
	
	
	
	
	
	<?php
	  while($row = mysql_fetch_array($result)  )
	  {
	   $_SESSION["CustomerId"] = $row["CustomerId"];
	?>
	<tr>
	   <td> <?php echo $row["UserName"] ?> </td>
	   <td> <?php echo $row["QuestionName"] ?> </td>
	  
	   	   
	   <td> 
	      <a href="Customer_Home.php?view=Customer_ViewReply.php&QuestionId=<?php echo $row["QuestionId"] ?>" >Select </a>
	   </td>
	   
	   
	   
	</tr>
	<?php
	}
	?>
	
	
	
	
	
 </table>




</form>



</body>
</html>
