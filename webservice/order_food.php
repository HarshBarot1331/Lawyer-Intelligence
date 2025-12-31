<?php
 
/*
 * Following code will update a product information
 * A product is identified by product id (pid)
 */
 
// array for JSON response
$response = array();
 

    $customer_name = $_POST['CustomerName'];
   
 
 mysql_connect('localhost','root','');
mysql_select_db('pizza_inn');

    // mysql update row with matched pid
	
	$str ="update  cart  set status='complete' where CustomerName='$customer_name' ";
	
    $result = mysql_query($str);
 
    // check if row inserted or not
    if ($result)
	 {
        // successfully updated
        $response["success"] = 1;
        $response["message"] = "Food successfully updated.";
 
        // echoing JSON response
        echo json_encode($response);
    } 
	

?>