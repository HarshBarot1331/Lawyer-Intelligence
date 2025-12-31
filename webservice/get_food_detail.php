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
if (isset($_GET['food_id'])) 
{
    $food_id = $_GET['food_id'];
 
    // get a product from products table
    $result = mysql_query("SELECT * FROM food_details WHERE food_id = '$food_id'");
 
    if (!empty($result))
	{
        // check for empty result
        if (mysql_num_rows($result) > 0) {
 
            $result = mysql_fetch_array($result);
 
            $product = array();
            $product["food_id"] = $result["food_id"];
            $product["food_name"] = $result["food_name"];
            $product["price"] = $result["price"];
            $product["food_description"] = $result["food_description"];
		


            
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
} else {
    // required field is missing
    $response["success"] = 0;
    $response["message"] = "Required field(s) is missing";
 
    // echoing JSON response
    echo json_encode($response);
}
?>