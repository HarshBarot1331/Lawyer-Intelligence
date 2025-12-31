<?php

  include("conn.php");

  if( isset($_REQUEST["btnSubmit"]) )
  {
    $ActNumber = $_REQUEST["txtActNumber"];
	 $AppliedYear = $_REQUEST["txtAppliedYear"];
	 $Description = $_REQUEST["txtDescription"];
	
	
	
  
    $str = "insert into act_detail(ActNumber,AppliedYear,Description)values('$ActNumber','$AppliedYear','$Description')";
  
     mysql_query( $str);
	 
	 echo "Act Inserted Succ.";
  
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
		  Enter Act Number:
		</td>
		<td>
		  <input required type="text" name="txtActNumber" />
		</td>
	 </tr>
	 
	  <tr>
	    <td>
		  Enter Applied Year:
		</td>
		<td>
		  <input required  type="text" name="txtAppliedYear" />
		</td>
	 </tr>
	 
	  <tr>
	    <td>
		  Enter Description:
		</td>
		<td>
		  <input required  type="text" name="txtDescription" />
		</td>
	 </tr>
	 
	 
	 <tr>
	   <td></td>
	   <td>
	     <input type="submit" name="btnSubmit" value="Submit" />
	    </td>
	 </tr>
	 
   </table>


</form>



</body>
</html>
