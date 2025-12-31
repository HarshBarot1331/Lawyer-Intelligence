<?php
include("conn.php");

if( isset($_REQUEST['btnSubmit'] ))
{

  move_uploaded_file($_FILES['file1']['tmp_name'], "LawyerImages/" . $_FILES["file1"]["name"] );
 

 $casetypeid = $_REQUEST["drpCategory"]; 
 $UserName = $_REQUEST['txtUserName'];
 $Password = $_REQUEST['txtPassword'];
 $Name =$_REQUEST['txtName'];
 $Address = $_REQUEST['txtAddress']; 
 $City = $_REQUEST['txtCity'];
 $Email    = $_REQUEST['txtEmail']; 
 $Mobile    = $_REQUEST['txtPhone'];
 $Designation = $_REQUEST['txtDesignation'];
 $FileName = $_FILES["file1"]["name"]; 
	 

 $str = "Insert into lawyer_detail(case_type_id,UserName,Password,Name,Address,City,Email,Mobile,Designation,ImageName)values('$casetypeid','$UserName','$Password','$Name','$Address','$City','$Email','$Mobile','$Designation','$FileName')";

 //echo $str;

 mysql_query( $str );

 echo "Record inserted succ.";

}


 $str = "select * from case_type";
  
  $result = mysql_query( $str );

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<link href="css/form.css" rel='stylesheet' type='text/css' />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
  <div class="header-top">
		<div class="container">

    <form action="/action_page.php" style="max-width:500px;margin:auto">
  <h2>Register Form</h2>
  <div class="input-container">
    <i class="fa fa-user icon"></i>
    <input class="input-field" type="text" placeholder="Username" name="usrnm">
  </div>

  <div class="input-container">
    <i class="fa fa-envelope icon"></i>
    <input class="input-field" type="text" placeholder="Email" name="email">
  </div>
  
  <div class="input-container">
    <i class="fa fa-key icon"></i>
    <input class="input-field" type="password" placeholder="Password" name="psw">
  </div>


  <button type="submit" class="btn">Register</button>
</form>




    </div>
  </div>
<a href="Customer_Register.php">If you are customer Click here</a>

<form id="form1" method="post" enctype="multipart/form-data" >

  <table width="200" border="1">
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
	
	<tr>
    <td>Select Category </td>
    <td>
	
	
	
	  <select name="drpCategory">
	   <?php
	     while($row = mysql_fetch_array($result))
		 {
	   ?>
	   
	    <option value="<?php echo $row["CaseTypeId"] ?>"> <?php echo $row["CaseType"] ?> </option>
		
		<?php
		}
		?>
		
	  </select>
	
	
	
	
	
	</td>
    <td>&nbsp;</td>
  </tr>
	
    <tr>
      <td>Enter UserName: </td>
      <td> <input required pattern="[a-zA-Z]+" type="text" name="txtUserName" />  </td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>Enter Password </td>
      <td><input type="password" name="txtPassword"/></td>
      <td>&nbsp;</td>
    </tr>
	
	<tr>
      <td>Enter Name </td>
      <td><input type="text" name="txtName"/></td>
      <td>&nbsp;</td>
    </tr>
	
	<tr>
      <td>Enter Address </td>
      <td><input type="text" name="txtAddress"/></td>
      <td>&nbsp;</td>
    </tr>
	
	<tr>
      <td>Enter City </td>
      <td><input type="text" name="txtCity"/></td>
      <td>&nbsp;</td>
    </tr>
	
	<tr>
      <td>Enter Email </td>
      <td><input type="text" name="txtEmail"/></td>
      <td>&nbsp;</td>
    </tr>
	
	
	
	
	
    <tr>
      <td>Enter Phone: </td>
      <td><input  pattern="\d{10}" title="enter numeric phone." type="text" name="txtPhone" /></td>
      <td>&nbsp;</td>
    </tr>
	
	<tr>
      <td>Enter Designation </td>
      <td><input type="text" name="txtDesignation"/></td>
      <td>&nbsp;</td>
    </tr>
	
	<tr>
    <td>Select Image </td>
    <td> <input type="file" name="file1" id="file1"/>  </td>
    <td>&nbsp;</td>
  </tr>
	
	
    
    <tr>
      <td>&nbsp;</td>
      <td><input type="submit" name="btnSubmit" value="Submit" /></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
  </table>



</form>





</body>
</html>
