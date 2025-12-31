<?php
 
/*
 * Following code will list all the products
 */
 
// array for JSON response
$response = array();
 

mysql_connect('localhost','root','');
mysql_select_db('pizza_inn');


$UserName = $_REQUEST['Username'];
$newpassword= $_REQUEST['Password'];


 
// get all products from products table
//$result = mysql_query("SELECT Password FROM members WHERE UserName='$UserName'   ") or die(mysql_error());

$str ="update pizza_admin set Password='$newpassword' where Username='$UserName'";
$result = mysql_query($str);


if ($result)
	 {
        // successfully updated
        $response["success"] = 1;
        $response["message"] = "Product successfully updated.";
 
        // echoing JSON response
        echo json_encode($response);
    } 
?>