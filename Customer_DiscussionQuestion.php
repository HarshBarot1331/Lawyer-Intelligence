<?php
session_start();
  include("conn.php");

  if( isset($_REQUEST["btnSubmit"]) )
  {
    $Question = $_REQUEST["txtQuestion"];
	
	$CustomerId =  $_SESSION["CustomerId"];
	
  
    $str = "insert into discussion_question(CustomerId,QuestionName)values('$CustomerId','$Question')";
  
     mysql_query( $str);
	 
	 echo "Question Inserted Succ.";
  
  }

?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>


<form id="form1" method="post">
   <table border=1>
     <tr>
	    <td>
		  Enter Question:		</td>
		<td>
		  <input required type="text" name="txtQuestion" />		</td>
	 </tr>
	 
	  
	 
	  
	 
	 
	 <tr>
	   <td></td>
	   <td>
	     <input type="submit" name="btnSubmit" value="Submit" />	    </td>
	 </tr>
	 <tr>
	   <td></td>
	   <td><a href="Customer_Home.php?view=Customer_ViewDiscussion.php">View Questins</a></td>
     </tr>
   </table>


</form>



</body>
</html>
