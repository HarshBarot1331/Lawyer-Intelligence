<?php
session_start();
  include("conn.php");

   
  
   if (isset($_REQUEST['btnSubmit']))
   {
      
      $UserName = $_SESSION["UserName"];
	  
      $QuesionId =  $_SESSION["QuestionId"]; 
	  $CustomerId = $_SESSION["CustomerId"];
	  $LawyerId = $_SESSION["LawyerId"];
	  
	  $reply = $_REQUEST["txtReply"];
	 
	  $str = "insert into discussion_reply(QuestionId,CustomerId,LawyerId,Reply,WhoIs,UserName)values('$QuesionId','$CustomerId','$LawyerId','$reply','T','$UserName')";
	  
	 // echo $str;
	  
	  mysql_query( $str );
	  
  }
  
  
   $QuestionId = $_REQUEST["QuestionId"];
   $_SESSION["QuestionId"] =  $QuestionId;
  
   $str1 = "select Customer.UserName,Reply,lawyer_detail.name,ReplyId,Reply,ImageName,WhoIs from customer,lawyer_detail,discussion_reply where discussion_reply.CustomerId = customer.CustomerId and discussion_reply.LawyerId = lawyer_detail.LawyerId and QuestionId='$QuestionId'  ";
   
  // echo $str1;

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


<?php
	  while($row = mysql_fetch_array($result)  )
	  {
	?>
<table width="200" border="0">
  <tr>
    <td rowspan="3">
	 <?php
	   if($row["WhoIs"] == "T")
	   {
	     echo "Lawyer";
	   }
	   else
	   {
	     echo "User";
	   }
	 ?>
	 <br />
    
	 <?php
	   if($row["WhoIs"] == "T")
	   {
	   ?>
      <img height="100" width="100" src=lawyer_pic/<?php echo $row["ImageName"] ?> />
       <?php
	   }
	   ?>
	    <?php
	   if($row["WhoIs"] == "U")
	   {
	   ?>
     <img height="100" width="100" src="lawyer_pic/user1.png" />
       <?php
	   }
	   ?>

	

	</td>
    <td>UserName:</td>
    <td><?php echo $row["UserName"] ?></td>
  </tr>
  <tr>
    <td>Message:</td>
    <td><?php echo $row["Reply"] ?></td>
  </tr>
  
</table>
<?php
	}
	?>
	


 
 <br />
 
 <table border=1>
     <tr>
	    <td>
		  Enter Reply:
		</td>
		<td>
		  <input required class="form-control" type="text" name="txtReply" />
		</td>
	 </tr>
	 
	  
	 
	  
	 
	 
	 <tr>
	   <td></td>
	   <td>
	     <input type="submit" class="btn btn-primary" name="btnSubmit" value="Submit" />
       </td>
	 </tr>
	 
  </table>



</form>



</body>
</html>
