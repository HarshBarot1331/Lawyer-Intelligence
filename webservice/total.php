<?php
 
/*
 * Following code will get single product details
 * A product is identified by product id (pid)
 */
 
// array for JSON response
$response = array();
 
mysql_connect('localhost','root','');
mysql_select_db('pizza_inn');


 
// check for post data

	
	
	
    $CustomerName = $_GET['CustomerName'];
	$CartId = $_GET['CartId'];
	$Total = $_GET['Total'];
	
 
    // get a product from products table
	
	 $result = mysql_query("SELECT * FROM cart WHERE CustomerName='$CustomerName'");
 
	 $str1 = "select sum(Total) as Total from cart where CustomerName='$CustomerName' and status='complete'  ";
 
    $res = mysql_query($str1);
 
    $tot = mysql_fetch_array($res);
	
	
	
	
	
	$i="INSERT INTO completed(CartId,CustomerName,Total)VALUES('CartId','$CustomerName','$Total')";
	$r1=mysql_query($i);
	
	
	$a="delete CustomerName from cart where status='complete'";
	mysql_query($a);
	
 
    if (!empty($result))
	{
        // check for empty result
        if (mysql_num_rows($result) > 0) {
 
            $result = mysql_fetch_array($result);
 
            $product = array();
			$product["CartId"] = $result["CartId"];
            $product["CustomerName"] = $result["CustomerName"];
			$product["tot"]=$tot["Total"];
           
		


            
			  // success
            $response["success"] = 1;
 
            // user node
            $response["product"] = array();
 
            array_push($response["product"], $product);
 
            // echoing JSON response
            echo json_encode($response);
        } else {
            // no product found
            $response["success"] = 0;
            $response["message"] = "No food found";
 
            // echo no users JSON
            echo json_encode($response);
        }
    } else {
        // no product found
        $response["success"] = 0;
        $response["message"] = "No food found";
 
        // echo no users JSON
        echo json_encode($response);
    }


?>