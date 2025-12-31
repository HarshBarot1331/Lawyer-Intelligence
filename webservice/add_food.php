<?php
 
/*
 * Following code will update a product information
 * A product is identified by product id (pid)
 */
 
// array for JSON response
$response = array();
 

    $customer_name = $_REQUEST['CustomerName'];
    $food_id = $_REQUEST['food_id'];

        $price = $_REQUEST['price'];

	$tax=$_REQUEST['tax'];
	$total=$_REQUEST['Total'];	

 
 mysql_connect('localhost','root','');
mysql_select_db('pizza_inn');


	$tax1=($price * 30)/100;

	//$tax=$price + $tax1;

	
	
	$qty=$_REQUEST['qty'];
	
	$total1=$price * $qty;
	
	$total=$total1 + $tax1;
	



    // mysql update row with matched pid
	
	$str ="insert into cart(CustomerName,food_id,price,tax,qty,Total)values('$customer_name','$food_id','$price','$tax1','$qty','$total') ";
	
    $result = mysql_query($str);
 
    // check if row inserted or not
    if ($result)
	 {
		 
		 $str1 ="select max(CartId) from cart";
		 
		 $res1 = mysql_query( $str1);
		 
		 $row1 = mysql_fetch_array( $res1);
		 
        // successfully updated
        $response["success"] =  $row1[0];
        $response["message"] = "Food successfully added.";
 
        // echoing JSON response
        echo json_encode($response);
    } 
	

?>