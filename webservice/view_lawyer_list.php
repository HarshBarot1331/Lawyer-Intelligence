<?php
 
/*
 * Following code will list all the products
 */
 
// array for JSON response
$response = array();
 

mysql_connect('localhost','root','');
mysql_select_db('lawyer_android_db');



 
// get all products from products table
$result = mysql_query("SELECT * FROM lawyer_detail") or die(mysql_error());
 
// check for empty result
if (mysql_num_rows($result) > 0) {
    // looping through all results
    // products node
    $response["lawyer"] = array();
 
    while ($row = mysql_fetch_array($result)) {
        // temp user array
        $act = array();
        $act["LawyerId"] = $row["LawyerId"];
        $act["Name"] = $row["Name"];
		
		
 
        // push single product into final response array
        array_push($response["lawyer"], $act);
    }
    // success
    $response["success"] = 1;
 
    // echoing JSON response
    echo json_encode($response);
} else {
    // no products found
    $response["success"] = 0;
    $response["message"] = "No food found";
 
    // echo no users JSON
    echo json_encode($response);
}
?>