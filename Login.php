<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
	<div class="header-top">
		<div class="container">
		<form method="post">
			<div class="row">
				<div class="col-md-4 contact-left">
					<div class="input-group">
						<span class="input-group-addon" id="basic-addon1">@</span>
						<input required type="text" name="txtusername" class="form-control" placeholder="Username" aria-describedby="basic-addon1">
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-4 contact-left">
					<div class="input-group">
						<span class="input-group-addon" id="basic-addon1">#</span>
						<input required type="password" name="txtpassword" class="form-control" placeholder="Password" aria-describedby="basic-addon1">
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-md-4 contact-left">
					<div class="input-group"> 
					<span class="input-group-addon" id="basic-addon1">Select User</span>
						<select name="drpuser" class="form-control">
						<option> Lawyer </option>
						<option> Admin </option>
						<option> Customer </option>
						</select>
					</div>
				</div>
			</div>
			
			<div class="row">
				<div class="col-md-4 contact-bottom " align="center">
				<input type="submit" name="btnsubmit" value="Log In" />
				</div>
			</div>

		</form>
			<!--form method="post">
			<br />
			<table width="200" border="1">
			<tr>
				<td colspan="2">User Login Form</td>
			</tr>
			<tr>
				<td width="200">Enter UserName </td>
				<td><input required type="text" name="txtusername" /> </td>
				</tr>
			<tr>
				<td>Enter PassWord</td>
				<td><input required type="password" name="txtpassword"></td>
				</tr>
			<tr>
				<td>select User</td>
				<td><select name="drpuser">
				<option> Lawyer </option>
				<option> Admin </option>
				<option> Customer </option>
				</select>	  </td>
				</tr>
			<tr > 
			<td colspan="2" align="center"> <input type="submit" name="btnsubmit" value="Log In" />  </td>
			</tr>
			</table>
			</form-->
		</div>
	</div>
<?php 
@session_start();
require("conn.php");

if(isset($_REQUEST['btnsubmit']))
{
  
  
  //echo($_REQUEST['drpuser']);
  
   if($_REQUEST['drpuser']=="Lawyer")
    {
	 $query=mysql_query("select * from lawyer_detail where UserName='$_REQUEST[txtusername]' and Password='$_REQUEST[txtpassword]'");
	
	
	$count=mysql_num_rows($query);
	
	 if($count==1)
	 {
	   //echo "Succ..."; 
	    $query1="select * from lawyer_detail where UserName='$_REQUEST[txtusername]' ";
		   echo $query1;
		   $result1 = mysql_query($query1);
		   $row = mysql_fetch_array($result1);
		   $_SESSION["LawyerId"] = $row["LawyerId"];
	   
	       $_SESSION["UserName"] = $_REQUEST['txtusername'] ; 
	   
	   
	  // header("location:lawyer_home.php");
	   echo '<script type="text/javascript">
window.location.href = "lawyer_home.php";
</script>';
	   
	 }
	 else
	 {
	 echo "login Not successfully";
	 
	 }
      }


   if($_REQUEST['drpuser']=="Admin")
     {
	 $query=mysql_query("select * from admin where UserName='$_REQUEST[txtusername]' and Password='$_REQUEST[txtpassword]'");
	
	
	$count=mysql_num_rows($query);
	
	 if($count==1)
	 {
	  // echo "Succ..."; 
	    // header("location:admin_home.php");
		
		 echo '<script type="text/javascript">
window.location.href = "admin_home.php";
</script>';
		
		
	 }
	 else
	 {
	 echo "login Not successfully";
	 
	 }
      }


//for user
if($_REQUEST['drpuser']=="Customer")
     {
	 $query=mysql_query("select * from Customer where UserName='$_REQUEST[txtusername]' and Password='$_REQUEST[txtpassword]'");
	
	
	$count=mysql_num_rows($query);
	
	 if($count==1)
	 {
	       $query1="select * from Customer where UserName='$_REQUEST[txtusername]' ";
		   
		   $result1 = mysql_query($query1);
		   $row = mysql_fetch_array($result1);
		   $_SESSION["CustomerId"] = $row["CustomerId"];
		   
		   $_SESSION["UserName"] = $_REQUEST["txtusername"];
	  
	     //  echo $_SESSION["CustomerId"];
		 //  echo $query1;
		   //echo $row["CustomerId"];
	     //header("location:customer_home.php");
		 
		 
		  echo '<script type="text/javascript">
window.location.href = "customer_home.php";
</script>';
		 
		 
	 }
	 else
	 {
	 echo "login Not successfully";
	 
	 }
      }


}






?>


</body>
</html>
