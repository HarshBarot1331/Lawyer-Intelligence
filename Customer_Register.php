<?php
include("conn.php");

if( isset($_REQUEST['btnSubmit'] ))
{

  //move_uploaded_file($_FILES['file1']['tmp_name'], "LawyerImages/" . $_FILES["file1"]["name"] );
 

 //$casetypeid = $_REQUEST["drpCategory"]; 
 $UserName = $_REQUEST['txtUserName'];
 $Password = $_REQUEST['txtPassword'];
 $Name =$_REQUEST['txtName'];
 $Address = $_REQUEST['txtAddress']; 
 $City = $_REQUEST['txtCity'];
 $Email    = $_REQUEST['txtEmail']; 
 $Phone    = $_REQUEST['txtPhone'];
 //$Designation = $_REQUEST['txtDesignation'];
 //$FileName = $_FILES["file1"]["name"]; 
	 

 $str = "Insert into customer(UserName,Password,Name,Address,City,Email,Phone)values('$UserName','$Password','$Name','$Address','$City','$Email','$Phone')";

 //echo $str;

 mysql_query( $str );

 echo "Record inserted succ.";

}


 $str = "select * from case_type";
  
  $result = mysql_query( $str );

?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Law Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<link href="css/bootstrap.css" rel='stylesheet' type='text/css' />
<link href="css/style.css" rel='stylesheet' type='text/css' />
<link href='//fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,400,300,600,700|Six+Caps' rel='stylesheet' type='text/css' />
<link rel="stylesheet" href="css/flexslider.css" type="text/css" media="screen" />
<script src="js/jquery.min.js"></script>
<script type="text/javascript" src="js/bootstrap.js"></script>
</head>
<body>
	<!--header-top-starts-->
	<div class="header-top">
		<div class="container">
			<div class="head-main">
				<h1><a href="index.html"><h2>Lawyer Solution </h2></a></h1>
			</div>
			
			
			<div class="navigation">
				 <nav class="navbar navbar-default" role="navigation">
				<div class="navbar-header">
					<button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
						<span class="sr-only">Toggle navigation</span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					</button>
				</div>
				<!--/.navbar-header-->
				<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
					<ul class="nav navbar-nav">
					 <li class="active"><a href="MainHome.php">Home</a></li>
						<!--<li><a href="practice.html">Practice</a></li> -->
						<!--<li><a href="clients.html">Clients</a></li> -->
						<li><a href="OuterHomeDesign.php?view=Lawyer_Register.php">Register</a></li>
						<li><a href="OuterHomeDesign.php?View=Login.php">Login</a></li>
						<li><a href="contact.php">Contact</a></li>
					</ul>
				</div>
				<!--/.navbar-collapse-->
			</nav>
			</div>
			<div class="clearfix"></div>
		</div>
	</div>
	<!--header-top-end-->
	<!--start-header-->
	<div class="header">
		<div class="container">
			<div class="head">
				<div class="soc">
					<ul>
						<li><a href="#"><span class="fb"> </span></a></li>
						<li><a href="#"><span class="twit"> </span></a></li>
						<li><a href="#"><span class="pin"> </span></a></li>
						<li><a href="#"><span class="rss"> </span></a></li>
						<li><a href="#"><span class="drbl"> </span></a></li>
						<div class="clearfix"></div>
					</ul>
				</div>
				
				
					<div class="clearfix"></div>
			</div>
		</div>
	</div>	
	</br>
<form id="form1" method="post" enctype="multipart/form-data" >

  <table width="200" border="1">
    <!--tr>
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
  </tr-->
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


<!--tr>
      <td>Enter Designation </td>
      <td><input type="text" name="txtDesignation"/></td>
      <td>&nbsp;</td>
    </tr>
	
	<tr>
    <td>Select Image </td>
    <td> <input type="file" name="file1" id="file1"/>  </td>
    <td>&nbsp;</td>
  </tr-->
	
	
    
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
